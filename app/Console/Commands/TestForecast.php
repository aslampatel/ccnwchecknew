<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Vendor;
use App\Services\Forecast\CreateForecastService;
use Carbon\Carbon;

class TestForecast extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'test:forecast';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Testing Forecast Create';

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
        //dd(Carbon::today()->startOfMonth());exit;   
        foreach (Vendor::where('is_active', 1)->where('id', 3)->get() as $vendor) {
            \Log::debug('Vendor ID');
            \Log::debug($vendor->id); 
            ///dd($vendor->id);
            //$vendor = Vendor::find($vendor->id);
            if($vendor->id == 3){
                $service = new CreateForecastService($vendor);
                $service->create(Carbon::today()->startOfMonth());
            }
            
        }
    }
}
