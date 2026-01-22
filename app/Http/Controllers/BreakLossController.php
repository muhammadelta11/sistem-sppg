<?php

namespace App\Http\Controllers;

use App\Models\BreakLossRecord;
use App\Services\StockService;
use Illuminate\Http\Request;

class BreakLossController extends Controller
{
    public function __construct(
        private StockService $stockService
    ) {}

    public function store(Request $request)
    {
        $validated = $request->validate([
            'record_date' => 'required|date',
            'raw_material_id' => 'required|exists:raw_materials,id',
            'quantity' => 'required|numeric|min:0.01',
            'unit' => 'required|string',
            'type' => 'required|in:break,loss,expired,damaged',
            'estimated_value' => 'nullable|numeric|min:0',
            'reason' => 'nullable|string',
        ]);

        $record = BreakLossRecord::create([
            'record_date' => $validated['record_date'],
            'raw_material_id' => $validated['raw_material_id'],
            'quantity' => $validated['quantity'],
            'unit' => $validated['unit'],
            'type' => $validated['type'],
            'estimated_value' => $validated['estimated_value'] ?? null,
            'reason' => $validated['reason'] ?? null,
            'created_by' => auth()->id(),
        ]);

        // Reduce stock
        $this->stockService->reduceStock(
            $validated['raw_material_id'],
            $validated['quantity'],
            $validated['unit'],
            'break_loss',
            $record
        );

        return response()->json([
            'message' => 'Break/loss record created successfully',
            'record' => $record->load('rawMaterial'),
        ], 201);
    }

    public function index(Request $request)
    {
        try {
            $records = BreakLossRecord::with('rawMaterial')
                ->when($request->date_from, fn($q) => $q->where('record_date', '>=', $request->date_from))
                ->when($request->date_to, fn($q) => $q->where('record_date', '<=', $request->date_to))
                ->when($request->type, fn($q) => $q->where('type', $request->type))
                ->orderBy('record_date', 'desc')
                ->paginate(20);

            return response()->json($records);
        } catch (\Exception $e) {
            return $this->handleException($e, 'Fetching break/loss records');
        }
    }

    public function update(Request $request, BreakLossRecord $breakLossRecord)
    {
        $validated = $request->validate([
            'record_date' => 'required|date',
            'raw_material_id' => 'required|exists:raw_materials,id',
            'quantity' => 'required|numeric|min:0.01',
            'unit' => 'required|string',
            'type' => 'required|in:break,loss,expired,damaged',
            'estimated_value' => 'nullable|numeric|min:0',
            'reason' => 'nullable|string',
        ]);

        $breakLossRecord->update($validated);

        return response()->json([
            'message' => 'Break/loss record berhasil diupdate',
            'record' => $breakLossRecord->fresh()->load('rawMaterial')
        ]);
    }

    public function destroy(BreakLossRecord $breakLossRecord)
    {
        $breakLossRecord->delete();

        return response()->json([
            'message' => 'Break/loss record berhasil dihapus'
        ]);
    }
}
