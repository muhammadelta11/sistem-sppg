<?php

namespace App\Services;

use App\Models\MasterBahanGlobal;
use App\Models\StockBahanDapur;

class StockBahanDapurService
{
    /**
     * Calculate status based on stock quantity and batas
     */
    public function calculateStatus(MasterBahanGlobal $masterBahan, ?StockBahanDapur $stock = null): string
    {
        $quantity = $stock ? (float) $stock->quantity : 0;
        $batasHampirHabis = $masterBahan->batas_hampir_habis;
        $batasHabis = $masterBahan->batas_habis;

        // If no batas set, default to "ada" if has stock, "habis" if no stock
        if (!$batasHampirHabis && !$batasHabis) {
            return $quantity > 0 ? 'ada' : 'habis';
        }

        // Calculate based on batas
        if ($batasHabis && $quantity <= (float) $batasHabis) {
            return 'habis';
        }
        
        if ($batasHampirHabis && $quantity <= (float) $batasHampirHabis) {
            return 'hampir_habis';
        }

        return 'ada';
    }

    /**
     * Get rekomendasi based on status
     */
    public function getRekomendasi(string $status): string
    {
        return match($status) {
            'ada' => 'AMAN',
            'hampir_habis' => 'SIAPKAN REQUEST',
            'habis' => 'WAJIB REQUEST',
            default => 'AMAN',
        };
    }
}

