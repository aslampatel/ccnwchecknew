<?php

namespace App\Jobs;

use App\Models\Vendor;
use App\Services\CsvSchedule\Modules\MakeCsv;
use App\Services\CsvSchedule\Modules\MakeCsvRows;
use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;

class CsvScheduleJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $vendor;

    protected $filename;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct(Vendor $vendor, string $filename)
    {
        //
        $this->vendor = $vendor;
        $this->filename = $filename;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        //
        $makeCsvRows = new MakeCsvRows($this->vendor);
        $csvRows = $makeCsvRows->makeCsvRows();

        $headers = $makeCsvRows->getHeaders();

        $makeCsv = new MakeCsv($csvRows, $headers->toArray(), $this->filename);
        $makeCsv->makeCsv();
    }
}
