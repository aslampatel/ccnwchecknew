<?php

namespace App\Jobs;

use App\Models\Vendor;
use App\Services\Vendor\VendorRate;
use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;

class UpdateVendorRate implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;


    protected $vendor;
    protected $date;
    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct(Vendor $vendor, Carbon $date)
    {
        //
        $this->vendor = $vendor;
        $this->date = $date;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        //
        $vendorRateService = new VendorRate($this->vendor, $this->date);
        $vendorRateService->setCount();
    }
}
