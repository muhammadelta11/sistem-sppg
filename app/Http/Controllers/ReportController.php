<?php

namespace App\Http\Controllers;

use App\Services\ReportService;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ReportController extends Controller
{
    protected ReportService $reportService;

    public function __construct(ReportService $reportService)
    {
        $this->reportService = $reportService;
    }

    public function cashFlow(Request $request)
    {
        try {
            $request->validate([
                'start_date' => 'required|date',
                'end_date' => 'required|date|after_or_equal:start_date',
            ]);

            $report = $this->reportService->generateCashFlowReport(
                Carbon::parse($request->start_date),
                Carbon::parse($request->end_date)
            );

            return $this->successResponse($report, 'Cash flow report generated successfully');
        } catch (\Exception $e) {
            \Log::error('ReportController::cashFlow error: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);
            return $this->handleException($e, 'Generating cash flow report');
        }
    }

    public function costPerPortion(Request $request)
    {
        try {
            $request->validate([
                'start_date' => 'required|date',
                'end_date' => 'required|date|after_or_equal:start_date',
            ]);

            $report = $this->reportService->generateCostPerPortionReport(
                Carbon::parse($request->start_date),
                Carbon::parse($request->end_date)
            );

            return response()->json($report);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function periodic(Request $request)
    {
        try {
            $request->validate([
                'period' => 'required|in:monthly,weekly',
                'date' => 'nullable|date',
            ]);

            $report = $this->reportService->generatePeriodicReport(
                $request->period,
                $request->date ? Carbon::parse($request->date) : null
            );

            return response()->json($report);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
