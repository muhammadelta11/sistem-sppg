<?php

namespace App\Services;

use App\Models\Billing;
use App\Models\BillingItem;
use App\Models\Institution;
use App\Models\DailyCookingRecord;
use Carbon\Carbon;
use Illuminate\Support\Str;

class BillingService
{
    /**
     * Generate billing otomatis untuk instansi
     */
    public function generateBillingForInstitution(Institution $institution, Carbon $periodStart, Carbon $periodEnd): Billing
    {
        // Ambil semua cooking records dalam periode
        $cookingRecords = DailyCookingRecord::whereHas('menuItem', function ($query) {
            // Filter untuk menu items yang relevan
        })
        ->whereBetween('cooking_date', [$periodStart, $periodEnd])
        ->get();

        // Group by date dan calculate total portions
        $billingItems = [];
        foreach ($cookingRecords as $record) {
            $date = $record->cooking_date->format('Y-m-d');
            if (!isset($billingItems[$date])) {
                $billingItems[$date] = [
                    'date' => $record->cooking_date,
                    'portions' => 0,
                    'description' => $record->menuItem->dish_name,
                ];
            }
            $billingItems[$date]['portions'] += $record->actual_portions;
        }

        // Create billing
        $billing = Billing::create([
            'billing_number' => $this->generateBillingNumber(),
            'institution_id' => $institution->id,
            'billing_date' => Carbon::today(),
            'due_date' => Carbon::today()->addDays($institution->payment_term_days),
            'period_start' => $periodStart,
            'period_end' => $periodEnd,
            'total_amount' => 0, // Will be calculated
            'status' => 'draft',
            'created_by' => auth()->id(),
        ]);

        $totalAmount = 0;
        // Get price per portion from institution, or fallback to system config, or default
        $pricePerPortion = $institution->price_per_portion 
            ?? \App\Models\SystemConfig::where('key', 'default_price_per_portion')->value('value')
            ?? 10000;

        foreach ($billingItems as $item) {
            $itemTotal = $item['portions'] * $pricePerPortion;
            $totalAmount += $itemTotal;

            BillingItem::create([
                'billing_id' => $billing->id,
                'service_date' => $item['date'],
                'description' => $item['description'],
                'portions' => $item['portions'],
                'price_per_portion' => $pricePerPortion,
                'total_price' => $itemTotal,
            ]);
        }

        $billing->update(['total_amount' => $totalAmount]);

        return $billing;
    }

    /**
     * Generate billing number
     */
    private function generateBillingNumber(): string
    {
        $date = Carbon::today()->format('Ymd');
        $random = Str::random(4);
        return "BL-{$date}-{$random}";
    }

    /**
     * Generate billing untuk semua instansi aktif
     */
    public function generateBillingsForAllInstitutions(Carbon $periodStart, Carbon $periodEnd): array
    {
        $institutions = Institution::where('is_active', true)->get();
        $billings = [];

        foreach ($institutions as $institution) {
            $billings[] = $this->generateBillingForInstitution($institution, $periodStart, $periodEnd);
        }

        return $billings;
    }

    /**
     * Create billing manually
     */
    public function createBilling(array $data, $user): Billing
    {
        $billing = Billing::create([
            'billing_number' => $this->generateBillingNumber(),
            'institution_id' => $data['institution_id'],
            'billing_date' => Carbon::parse($data['billing_date']),
            'due_date' => Carbon::parse($data['due_date']),
            'period_start' => Carbon::parse($data['period_start']),
            'period_end' => Carbon::parse($data['period_end']),
            'total_amount' => $data['total_amount'],
            'status' => 'draft',
            'notes' => $data['notes'] ?? null,
            'created_by' => $user->id ?? null,
        ]);

        // Create billing items
        foreach ($data['items'] as $item) {
            \App\Models\BillingItem::create([
                'billing_id' => $billing->id,
                'menu_item_id' => $item['menu_item_id'] ?? null,
                'service_date' => Carbon::parse($item['service_date'] ?? $data['billing_date']),
                'description' => $item['description'],
                'quantity' => $item['quantity'],
                'portions' => $item['quantity'], // Alias for quantity
                'price_per_portion' => $item['unit_price'],
                'total_price' => $item['quantity'] * $item['unit_price'],
            ]);
        }

        return $billing->fresh();
    }
}
