<?php

namespace App\Http\Controllers;

use App\Models\Purchase;
use App\Models\PurchaseItem;
use App\Services\StockService;
use App\Services\InvoiceService;
use App\Services\ShoppingListService;
use App\Services\OCRService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PurchaseController extends Controller
{
    public function __construct(
        private StockService $stockService,
        private InvoiceService $invoiceService,
        private ShoppingListService $shoppingListService,
        private OCRService $ocrService
    ) {}

    public function store(Request $request)
    {
        $validated = $request->validate([
            'supplier_id' => 'required|exists:suppliers,id',
            'purchase_date' => 'required|date',
            'purchase_order_id' => 'nullable|exists:purchase_orders,id',
            'note_number' => 'nullable|string',
            'note_photo' => 'nullable|image|max:5120',
            'items' => 'required|array|min:1',
            'items.*.raw_material_id' => 'required|exists:raw_materials,id',
            'items.*.quantity' => 'required|numeric|min:0.01',
            'items.*.unit' => 'required|string',
            'items.*.unit_price' => 'required|numeric|min:0',
        ]);

        // Generate purchase number
        $purchaseNumber = 'PUR-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -6));

        // Handle photo upload and OCR processing
        $photoPath = null;
        $ocrData = null;
        if ($request->hasFile('note_photo')) {
            $photoPath = $request->file('note_photo')->store('purchase-notes', 'public');
            
            // Try to extract data from photo using OCR
            try {
                $ocrResult = $this->ocrService->processInvoice(
                    $request->file('note_photo'),
                    $validated['supplier_id'] ?? null
                );
                
                if ($ocrResult['success']) {
                    $ocrData = $ocrResult['data'];
                    
                    // Auto-fill note_number if extracted and not provided
                    if (empty($validated['note_number']) && !empty($ocrData['invoice_number'])) {
                        $validated['note_number'] = $ocrData['invoice_number'];
                    }
                }
            } catch (\Exception $e) {
                // Log OCR error but don't fail purchase creation
                \Log::warning('OCR processing failed: ' . $e->getMessage());
            }
        }

        // Create purchase
        $purchase = Purchase::create([
            'purchase_number' => $purchaseNumber,
            'supplier_id' => $validated['supplier_id'],
            'purchase_date' => $validated['purchase_date'],
            'purchase_order_id' => $validated['purchase_order_id'] ?? null,
            'note_number' => $validated['note_number'] ?? null,
            'note_photo_path' => $photoPath,
            'status' => 'completed',
            'created_by' => auth()->id() ?? 1, // Fallback jika belum ada auth
        ]);

        $totalAmount = 0;

        // Create purchase items
        foreach ($validated['items'] as $item) {
            $itemTotal = $item['quantity'] * $item['unit_price'];
            $totalAmount += $itemTotal;

            PurchaseItem::create([
                'purchase_id' => $purchase->id,
                'raw_material_id' => $item['raw_material_id'],
                'quantity' => $item['quantity'],
                'unit' => $item['unit'],
                'unit_price' => $item['unit_price'],
                'total_price' => $itemTotal,
            ]);
        }

        $purchase->update(['total_amount' => $totalAmount]);

        $invoice = null;
        
        try {
            // Update stock
            $this->stockService->updateStockFromPurchase($purchase);

            // Mark shopping list items as purchased
            if ($purchase->purchase_order_id) {
                $shoppingLists = \App\Models\ShoppingList::where('shopping_date', $purchase->purchase_date)
                    ->where('status', 'pending')
                    ->get();
                
                foreach ($shoppingLists as $shoppingList) {
                    $this->shoppingListService->markAsPurchased($shoppingList->id, $purchase->id);
                }
            }

            // Generate invoice otomatis
            $invoice = $this->invoiceService->generateFromPurchase($purchase);
        } catch (\Exception $e) {
            // Log error but don't fail the purchase creation
            \Log::error('Error in purchase post-processing: ' . $e->getMessage());
        }

        $response = [
            'message' => 'Purchase created successfully',
            'purchase' => $purchase->load('items.rawMaterial', 'supplier'),
            'invoice' => $invoice ? $invoice->load('items') : null,
        ];

        // Include OCR data if available
        if ($ocrData) {
            $response['ocr_data'] = $ocrData;
            $response['message'] = 'Purchase created successfully. Invoice data extracted from photo.';
        }

        return response()->json($response, 201);
    }

    public function index(Request $request)
    {
        try {
            $purchases = Purchase::with('supplier', 'items.rawMaterial', 'itemsBahanGlobal.masterBahanGlobal')
                ->when($request->date_from, fn($q) => $q->where('purchase_date', '>=', $request->date_from))
                ->when($request->date_to, fn($q) => $q->where('purchase_date', '<=', $request->date_to))
                ->orderBy('purchase_date', 'desc')
                ->paginate(20);

            return response()->json($purchases);
        } catch (\Exception $e) {
            return response()->json([
                'data' => [],
                'total' => 0,
                'per_page' => 20,
                'current_page' => 1,
                'last_page' => 1,
            ]);
        }
    }

    public function show(Purchase $purchase)
    {
        try {
            $purchase->load([
                'supplier',
                'items.rawMaterial',
                'itemsBahanGlobal.masterBahanGlobal',
                'invoice.items',
                'purchaseOrder',
                'creator'
            ]);
            
            return $this->successResponse($purchase, 'Purchase detail retrieved successfully');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Fetching purchase detail');
        }
    }

    /**
     * Get penerimaan bahan per tanggal (grouped by date)
     */
    public function getPenerimaanByDate(Request $request)
    {
        try {
            $currentUser = auth()->user();
            if (!$currentUser || !$currentUser->sppg_id) {
                return $this->errorResponse('User tidak memiliki SPPG', 403);
            }

            $date = $request->get('date');
            
            $query = Purchase::where('sppg_id', $currentUser->sppg_id)
                ->with([
                    'items.rawMaterial',
                    'itemsBahanGlobal.masterBahanGlobal',
                    'supplier'
                ]);

            if ($date) {
                $query->whereDate('purchase_date', $date);
            }

            $purchases = $query->orderBy('purchase_date', 'desc')
                ->orderBy('created_at', 'desc')
                ->get();

            // Group by date
            $groupedByDate = $purchases->groupBy(function ($purchase) {
                return $purchase->purchase_date->format('Y-m-d');
            });

            $result = [];
            foreach ($groupedByDate as $dateKey => $datePurchases) {
                $bahanMenu = [];
                $bahanGlobal = [];

                foreach ($datePurchases as $purchase) {
                    // Collect bahan menu
                    foreach ($purchase->items as $item) {
                        if ($item->rawMaterial) {
                            $bahanMenu[] = [
                                'id' => $item->id,
                                'nama_bahan' => $item->rawMaterial->name,
                                'quantity' => (float) $item->quantity,
                                'unit' => $item->unit,
                                'unit_price' => (float) $item->unit_price,
                                'total_price' => (float) $item->total_price,
                                'supplier' => $purchase->supplier->name ?? null,
                                'purchase_number' => $purchase->purchase_number,
                            ];
                        }
                    }

                    // Collect bahan global
                    foreach ($purchase->itemsBahanGlobal as $item) {
                        if ($item->masterBahanGlobal) {
                            $bahanGlobal[] = [
                                'id' => $item->id,
                                'nama_bahan' => $item->masterBahanGlobal->nama_bahan,
                                'quantity' => (float) $item->quantity,
                                'unit' => $item->unit,
                                'unit_price' => (float) $item->unit_price,
                                'total_price' => (float) $item->total_price,
                                'supplier' => $purchase->supplier->name ?? null,
                                'purchase_number' => $purchase->purchase_number,
                            ];
                        }
                    }
                }

                $dateObj = \Carbon\Carbon::parse($dateKey);
                $result[] = [
                    'date' => $dateKey,
                    'formatted_date' => $dateObj->locale('id')->isoFormat('dddd, D MMMM YYYY'),
                    'bahan_menu' => $bahanMenu,
                    'bahan_global' => $bahanGlobal,
                    'total_purchases' => $datePurchases->count(),
                ];
            }

            // Sort by date desc
            usort($result, function ($a, $b) {
                return strcmp($b['date'], $a['date']);
            });

            return $this->successResponse($result, 'Penerimaan bahan retrieved successfully');
        } catch (\Exception $e) {
            return $this->handleException($e, 'Fetching penerimaan bahan by date');
        }
    }

    public function update(Request $request, Purchase $purchase)
    {
        $validated = $request->validate([
            'supplier_id' => 'required|exists:suppliers,id',
            'purchase_date' => 'required|date',
            'note_number' => 'nullable|string',
            'note_photo' => 'nullable|image|max:5120',
            'items' => 'required|array|min:1',
            'items.*.raw_material_id' => 'required|exists:raw_materials,id',
            'items.*.quantity' => 'required|numeric|min:0.01',
            'items.*.unit' => 'required|string',
            'items.*.unit_price' => 'required|numeric|min:0',
        ]);

        // Handle photo upload
        if ($request->hasFile('note_photo')) {
            // Delete old photo
            if ($purchase->note_photo_path) {
                Storage::disk('public')->delete($purchase->note_photo_path);
            }
            $purchase->note_photo_path = $request->file('note_photo')->store('purchase-notes', 'public');
        }

        $purchase->update([
            'supplier_id' => $validated['supplier_id'],
            'purchase_date' => $validated['purchase_date'],
            'note_number' => $validated['note_number'] ?? null,
            'note_photo_path' => $purchase->note_photo_path,
        ]);

        // Update items
        $purchase->items()->delete();
        $totalAmount = 0;

        foreach ($validated['items'] as $item) {
            $itemTotal = $item['quantity'] * $item['unit_price'];
            $totalAmount += $itemTotal;

            PurchaseItem::create([
                'purchase_id' => $purchase->id,
                'raw_material_id' => $item['raw_material_id'],
                'quantity' => $item['quantity'],
                'unit' => $item['unit'],
                'unit_price' => $item['unit_price'],
                'total_price' => $itemTotal,
            ]);
        }

        $purchase->update(['total_amount' => $totalAmount]);

        return response()->json([
            'message' => 'Pembelian berhasil diupdate',
            'purchase' => $purchase->load('items.rawMaterial', 'supplier')
        ]);
    }

    public function destroy(Purchase $purchase)
    {
        // Delete photo if exists
        if ($purchase->note_photo_path) {
            Storage::disk('public')->delete($purchase->note_photo_path);
        }

        $purchase->delete();

        return response()->json([
            'message' => 'Pembelian berhasil dihapus'
        ]);
    }

    /**
     * Process OCR from uploaded invoice photo
     */
    public function processOCR(Request $request)
    {
        $request->validate([
            'photo' => 'required|image|max:5120',
            'supplier_id' => 'nullable|exists:suppliers,id',
        ]);

        try {
            $result = $this->ocrService->processInvoice(
                $request->file('photo'),
                $request->supplier_id
            );

            return $this->successResponse($result, 'OCR processing completed');
        } catch (\Exception $e) {
            return $this->errorResponse(
                'OCR processing failed: ' . $e->getMessage(),
                500
            );
        }
    }
}
