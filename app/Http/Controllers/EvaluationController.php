<?php

namespace App\Http\Controllers;

use App\Services\EvaluationService;
use Illuminate\Http\Request;
use Carbon\Carbon;

class EvaluationController extends Controller
{
    public function __construct(
        private EvaluationService $evaluationService
    ) {}

    public function remainingPortions(Request $request)
    {
        $startDate = $request->date_from ? Carbon::parse($request->date_from) : Carbon::now()->startOfMonth();
        $endDate = $request->date_to ? Carbon::parse($request->date_to) : Carbon::now()->endOfMonth();

        $data = $this->evaluationService->getRemainingPortions($startDate, $endDate);

        return response()->json([
            'period' => [
                'start' => $startDate->format('Y-m-d'),
                'end' => $endDate->format('Y-m-d'),
            ],
            'data' => $data,
        ]);
    }

    public function materialEfficiency(Request $request)
    {
        $startDate = $request->date_from ? Carbon::parse($request->date_from) : Carbon::now()->startOfMonth();
        $endDate = $request->date_to ? Carbon::parse($request->date_to) : Carbon::now()->endOfMonth();

        $data = $this->evaluationService->calculateMaterialEfficiency($startDate, $endDate);

        return response()->json([
            'period' => [
                'start' => $startDate->format('Y-m-d'),
                'end' => $endDate->format('Y-m-d'),
            ],
            'data' => $data,
        ]);
    }

    public function breakLoss(Request $request)
    {
        $period = $request->period ?? 'daily'; // daily, weekly, monthly
        $date = $request->date ? Carbon::parse($request->date) : Carbon::today();

        $data = $this->evaluationService->getBreakLossData($period, $date);

        return response()->json($data);
    }
}
