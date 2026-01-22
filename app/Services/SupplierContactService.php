<?php

namespace App\Services;

use App\Models\Supplier;
use App\Models\SupplierContact;
use App\Models\SupplierPriceQuery;
use App\Models\RawMaterial;
use Illuminate\Support\Facades\Log;

class SupplierContactService
{
    /**
     * Otomatis hubungi supplier ketika contact baru didaftarkan
     */
    public function contactSupplierOnRegistration(SupplierContact $contact): void
    {
        try {
            $supplier = $contact->supplier;
            
            // Buat price query untuk semua raw materials yang aktif
            $rawMaterials = RawMaterial::all();
            
            foreach ($rawMaterials as $rawMaterial) {
                $this->queryPriceAndStock($supplier, $contact, $rawMaterial);
            }
        } catch (\Exception $e) {
            // Log error but don't fail the registration
            Log::error('Error contacting supplier on registration: ' . $e->getMessage());
        }
    }

    /**
     * Query harga dan stok dari supplier
     */
    public function queryPriceAndStock(Supplier $supplier, ?SupplierContact $contact, ?RawMaterial $rawMaterial = null): SupplierPriceQuery
    {
        $contact = $contact ?? $supplier->contacts()->where('is_primary', true)->first();
        
        if (!$contact) {
            throw new \Exception("No contact found for supplier {$supplier->id}");
        }

        $query = SupplierPriceQuery::create([
            'supplier_id' => $supplier->id,
            'supplier_contact_id' => $contact->id,
            'raw_material_id' => $rawMaterial?->id,
            'status' => 'pending',
        ]);

        // Simulasi kontak supplier (bisa dikembangkan dengan WhatsApp API, Email, dll)
        $this->sendContactRequest($query, $contact);
        
        return $query;
    }

    /**
     * Send contact request ke supplier
     */
    private function sendContactRequest(SupplierPriceQuery $query, SupplierContact $contact): void
    {
        $query->update([
            'status' => 'contacted',
            'contacted_at' => now(),
        ]);

        // TODO: Implement actual contact via WhatsApp/Email/SMS
        // Contoh untuk WhatsApp:
        // $message = "Halo, kami ingin menanyakan ketersediaan stok dan harga saat ini untuk bahan baku tertentu.";
        // WhatsAppService::send($contact->phone, $message);
        
        Log::info("Contact request sent to supplier contact", [
            'query_id' => $query->id,
            'contact_id' => $contact->id,
            'method' => $contact->contact_method,
        ]);
    }

    /**
     * Process response dari supplier
     */
    public function processSupplierResponse(SupplierPriceQuery $query, float $price, float $stock, ?string $notes = null): void
    {
        $query->update([
            'status' => 'responded',
            'quoted_price' => $price,
            'quoted_stock' => $stock,
            'response_notes' => $notes,
            'responded_at' => now(),
        ]);

        // Generate recommendation
        $this->generateRecommendation($query);
    }

    /**
     * Generate recommendation berdasarkan harga dari berbagai supplier
     */
    private function generateRecommendation(SupplierPriceQuery $query): void
    {
        if (!$query->raw_material_id) {
            return;
        }

        // Ambil semua price queries untuk raw material yang sama
        $allQueries = SupplierPriceQuery::where('raw_material_id', $query->raw_material_id)
            ->where('status', 'responded')
            ->where('responded_at', '>=', now()->subDays(7)) // Hanya yang baru 7 hari terakhir
            ->get();

        if ($allQueries->isEmpty()) {
            return;
        }

        // Cari harga terbaik
        $bestPrice = $allQueries->min('quoted_price');
        $bestSupplier = $allQueries->where('quoted_price', $bestPrice)->first();

        $recommendation = "Harga terbaik saat ini: Rp " . number_format($bestPrice, 0, ',', '.') . 
                         " dari {$bestSupplier->supplier->name}";

        if ($query->quoted_price > $bestPrice) {
            $difference = $query->quoted_price - $bestPrice;
            $recommendation .= ". Harga ini lebih mahal Rp " . number_format($difference, 0, ',', '.') . 
                             " dari harga terbaik.";
        }

        $query->update(['recommendation' => $recommendation]);
    }

    /**
     * Get best price recommendation untuk raw material
     */
    public function getBestPriceRecommendation(int $rawMaterialId): ?array
    {
        $queries = SupplierPriceQuery::with('supplier')
            ->where('raw_material_id', $rawMaterialId)
            ->where('status', 'responded')
            ->where('responded_at', '>=', now()->subDays(7))
            ->orderBy('quoted_price', 'asc')
            ->get();

        if ($queries->isEmpty()) {
            return null;
        }

        $best = $queries->first();

        return [
            'supplier' => $best->supplier->name,
            'price' => $best->quoted_price,
            'stock' => $best->quoted_stock,
            'all_options' => $queries->map(fn($q) => [
                'supplier' => $q->supplier->name,
                'price' => $q->quoted_price,
                'stock' => $q->quoted_stock,
            ]),
        ];
    }
}
