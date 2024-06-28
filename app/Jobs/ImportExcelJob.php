<?php

namespace App\Jobs;

use Maatwebsite\Excel\Facades\Excel;
use App\Imports\Benevoles;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class ImportExcelJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     */

     protected $filePath;

    public function __construct($filePath)
    {
        $this->filePath = $filePath;
    }
    public function handle(): void
    {

        Log::info('ImportExcelJob started.');

        try {
            // Logique d'importation Excel
            Excel::import(new Benevoles, $this->filePath);
            Log::info('ImportExcelJob completed successfully.');
        } catch (\Exception $e) {
            Log::error('ImportExcelJob failed with error: ' . $e->getMessage());
            // Vous pouvez également réessayer le job si nécessaire
            throw $e;
        }
    }
}
