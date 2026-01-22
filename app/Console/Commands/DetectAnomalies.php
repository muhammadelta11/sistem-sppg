<?php

namespace App\Console\Commands;

use App\Services\AnomalyDetectionService;
use Illuminate\Console\Command;

class DetectAnomalies extends Command
{
    protected $signature = 'sppg:detect-anomalies';
    protected $description = 'Detect anomalies in prices, consumption, and waste';

    protected AnomalyDetectionService $anomalyService;

    public function __construct(AnomalyDetectionService $anomalyService)
    {
        parent::__construct();
        $this->anomalyService = $anomalyService;
    }

    public function handle()
    {
        $this->info('Running anomaly detection...');
        
        $this->anomalyService->runAllDetections();
        
        $this->info('Anomaly detection completed!');
    }
}
