<?php

namespace App\Console\Commands;

use App\Jobs\UpdateVendorRate;
use App\Models\Vendor;
use Carbon\Carbon;
use Illuminate\Console\Command;

class UpdateVendorChargeRate extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'update:vendor:charge_rate';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Update Vendor Charge Rate';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function handle()
    {
        //

        foreach (Vendor::get() as $vendor) {
            // un comment for  last month 
            // $startMonth = Carbon::today()->subMonth()->startOfMonth();
            //uncomment for current month
            $startMonth = Carbon::today()->startOfMonth();
            // $this->info($startMonth);
            // die;
            dispatch((new UpdateVendorRate($vendor,  $startMonth))->onConnection('redis'));
            // dispatch((new UpdateVendorRate($vendor, Carbon::today()->startOfMonth())));
        }
    }
}
