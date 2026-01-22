<?php

namespace App\Http\Controllers;

use App\Models\HealthCondition;
use Illuminate\Http\Request;

class HealthConditionController extends Controller
{
    public function index()
    {
        try {
            $conditions = HealthCondition::where('is_active', true)->get();
            return response()->json($conditions);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage(), 'data' => []], 500);
        }
    }
}
