<?php

namespace App\Console\Commands;

use App\Services\AIEngineService;
use Illuminate\Console\Command;

class GenerateStockPredictions extends Command
{
    protected $signature = 'sppg:generate-stock-predictions';
    protected $description = 'Generate AI predictions for stock depletion and purchase recommendations';

    protected AIEngineService $aiService;

    public function __construct(AIEngineService $aiService)
    {
        parent::__construct();
        $this->aiService = $aiService;
    }

    public function handle()
    {
        $this->info('Generating stock predictions and recommendations...');
        
        $this->aiService->generateAllPredictions();
        
        $this->info('Stock predictions generated successfully!');
    }
}
