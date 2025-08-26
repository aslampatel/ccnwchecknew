<?php

namespace App\Jobs;

use App\Models\Forecast;
use App\Models\Job;
use App\Models\Vendor;
use App\Services\Dashboard\MonthlyJobOccurances;
use App\Services\Forecast\CreateForecastService;
use App\Services\Forecast\ForecastJobService;
use App\Services\Forecast\JobsDone;
use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Log;

class CountJobInMonth implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $vendor;
    protected $jobData;
    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct(Vendor $vendor, Job $jobData)
    {
        //
        $this->vendor = $vendor;
        $this->jobData = $jobData;
    }

    /**
     * Update vendor job occurances in current month
     * 
     * also update the forecast table
     *
     * @return void
     */
    public function handle()
    {
        //
        
        (new MonthlyJobOccurances($this->vendor, $this->jobData))->countJobs();

        // remove all today forecast
        $forecast = Forecast::where('vendor_id', $this->vendor->id)
            ->whereDate('date', Carbon::today())->delete();

        (new CreateForecastService($this->vendor))->create(Carbon::today());
    }
}
