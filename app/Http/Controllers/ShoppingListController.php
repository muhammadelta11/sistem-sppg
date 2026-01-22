<?php

namespace App\Http\Controllers;

use App\Services\ShoppingListService;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ShoppingListController extends Controller
{
    public function __construct(
        private ShoppingListService $shoppingListService
    ) {}

    public function index(Request $request)
    {
        try {
            $date = $request->date ? Carbon::parse($request->date) : Carbon::today()->addDay();
            $daysAhead = $request->days_ahead;

            $shoppingList = $this->shoppingListService->getShoppingListForDate($date, $daysAhead);

            return response()->json([
                'date' => $date->format('Y-m-d'),
                'items' => $shoppingList,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'date' => $request->date ? Carbon::parse($request->date)->format('Y-m-d') : Carbon::today()->addDay()->format('Y-m-d'),
                'items' => [],
            ]);
        }
    }

    public function generate(Request $request)
    {
        $days = $request->days ?? 7;
        
        $this->shoppingListService->generateForDaysAhead($days);

        return response()->json([
            'message' => "Shopping list generated for {$days} days ahead",
        ]);
    }
}
