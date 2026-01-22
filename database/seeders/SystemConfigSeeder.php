<?php

namespace Database\Seeders;

use App\Models\SystemConfig;
use Illuminate\Database\Seeder;

class SystemConfigSeeder extends Seeder
{
    public function run(): void
    {
        $configs = [
            [
                'key' => 'whatsapp_enabled',
                'category' => 'notification',
                'value' => 'false',
                'type' => 'boolean',
                'description' => 'Enable WhatsApp notifications',
                'is_public' => false,
            ],
            [
                'key' => 'approval_threshold_invoice',
                'category' => 'approval',
                'value' => '10000000',
                'type' => 'decimal',
                'description' => 'Minimum invoice amount requiring approval (in Rupiah)',
                'is_public' => false,
            ],
            [
                'key' => 'approval_threshold_purchase',
                'category' => 'approval',
                'value' => '5000000',
                'type' => 'decimal',
                'description' => 'Minimum purchase amount requiring approval (in Rupiah)',
                'is_public' => false,
            ],
            [
                'key' => 'stock_reminder_days',
                'category' => 'stock',
                'value' => '3',
                'type' => 'integer',
                'description' => 'Days before stock depletion to send reminder',
                'is_public' => false,
            ],
            [
                'key' => 'invoice_due_reminder_days',
                'category' => 'finance',
                'value' => '3',
                'type' => 'integer',
                'description' => 'Days before due date to send reminder',
                'is_public' => false,
            ],
        ];

        foreach ($configs as $config) {
            SystemConfig::updateOrCreate(
                ['key' => $config['key']],
                $config
            );
        }
    }
}
