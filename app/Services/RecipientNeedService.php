<?php

namespace App\Services;

use App\Models\RecipientNeed;
use App\Models\Sppg;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class RecipientNeedService
{
    /**
     * Get total portions per day for a specific SPPG
     */
    public function getTotalPortionsPerDay(int $sppgId, ?Carbon $date = null): int
    {
        $date = $date ?? Carbon::today();

        return RecipientNeed::where('sppg_id', $sppgId)
            ->currentlyActive()
            ->where('start_date', '<=', $date)
            ->where(function ($query) use ($date) {
                $query->whereNull('end_date')
                      ->orWhere('end_date', '>=', $date);
            })
            ->sum(DB::raw('total_people * meals_per_day'));
    }

    /**
     * Get total portions per day grouped by recipient type
     */
    public function getTotalPortionsByType(int $sppgId, ?Carbon $date = null): array
    {
        $date = $date ?? Carbon::today();

        $results = RecipientNeed::where('sppg_id', $sppgId)
            ->currentlyActive()
            ->where('start_date', '<=', $date)
            ->where(function ($query) use ($date) {
                $query->whereNull('end_date')
                      ->orWhere('end_date', '>=', $date);
            })
            ->select([
                'recipient_type',
                DB::raw('SUM(total_people * meals_per_day) as total_portions'),
                DB::raw('SUM(total_people) as total_people')
            ])
            ->groupBy('recipient_type')
            ->get()
            ->mapWithKeys(function ($item) {
                return [
                    $item->recipient_type => [
                        'type' => $item->recipient_type,
                        'type_name' => RecipientNeed::RECIPIENT_TYPES[$item->recipient_type] ?? $item->recipient_type,
                        'total_portions' => (int) $item->total_portions,
                        'total_people' => (int) $item->total_people,
                    ]
                ];
            })
            ->toArray();

        return $results;
    }

    /**
     * Get summary for all SPPGs owned by a MITRA
     */
    public function getSummaryForMitra(int $mitraId, ?Carbon $date = null): array
    {
        $date = $date ?? Carbon::today();

        $sppgIds = Sppg::where('mitra_id', $mitraId)
            ->pluck('id')
            ->toArray();

        if (empty($sppgIds)) {
            return [];
        }

        return RecipientNeed::whereIn('sppg_id', $sppgIds)
            ->currentlyActive()
            ->where('start_date', '<=', $date)
            ->where(function ($query) use ($date) {
                $query->whereNull('end_date')
                      ->orWhere('end_date', '>=', $date);
            })
            ->select([
                'sppg_id',
                DB::raw('SUM(total_people * meals_per_day) as total_portions_per_day'),
                DB::raw('SUM(total_people) as total_people'),
                DB::raw('COUNT(*) as total_records')
            ])
            ->groupBy('sppg_id')
            ->with('sppg:id,name,code')
            ->get()
            ->map(function ($item) {
                return [
                    'sppg_id' => $item->sppg_id,
                    'sppg' => $item->sppg ? [
                        'id' => $item->sppg->id,
                        'name' => $item->sppg->name,
                        'code' => $item->sppg->code,
                    ] : null,
                    'total_portions_per_day' => (int) $item->total_portions_per_day,
                    'total_people' => (int) $item->total_people,
                    'total_records' => (int) $item->total_records,
                ];
            })
            ->toArray();
    }

    /**
     * Get total portions for date range
     */
    public function getTotalPortionsForDateRange(int $sppgId, Carbon $startDate, Carbon $endDate): array
    {
        $results = [];

        $currentDate = $startDate->copy();
        while ($currentDate <= $endDate) {
            $results[$currentDate->format('Y-m-d')] = $this->getTotalPortionsPerDay($sppgId, $currentDate);
            $currentDate->addDay();
        }

        return $results;
    }
}

