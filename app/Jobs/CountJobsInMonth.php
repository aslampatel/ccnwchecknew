<?php

namespace App\Jobs;

use App\Models\Forecast;
use App\Models\ForecastStatus;
use App\Models\Vendor;
use App\Services\Dashboard\MonthlyOccurance;
use App\Services\Dashboard\NextMonthJobOccurances;
use App\Services\Forecast\CreateForecastService;
use App\Services\Forecast\ForecastJobService;
use App\Services\Forecast\JobsDone;
use App\Services\Forecast\RecordNextMonthForecastService;
use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Log;

class CountJobsInMonth implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $isThisMonth;
    protected $vendor;
    protected $date;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct(Vendor $vendor, Carbon $date, bool $isThisMonth)
    {
        //
        $this->vendor = $vendor;
        $this->date = $date;
        $this->isThisMonth =  $isThisMonth;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        //\Log::debug('isThisMonth : ' . $this->isThisMonth);
        if ($this->isThisMonth) {
            // this month flow
            $isCounted = (new MonthlyOccurance($this->vendor, $this->date))->countJobs();
           // echo $isCounted;
            // $isCounted = (new MonthlyOccurance($this->vendor, Carbon::today()))->countJobs();

            //Log::info('Starting forecast for vendor: ' . $this->vendor);
            // create forecast
            (new CreateForecastService($this->vendor))->create(Carbon::today()->startOfMonth());

            ForecastStatus::updateOrCreate([
                'vendor_id' => $this->vendor->id,
                // 'date' => Carbon::today()->startOfMonth()->addMonth()->format('Y-m-d')
                'date' => Carbon::today()->startOfMonth()->format('Y-m-d')
            ], [
                'status' => ForecastStatus::FINISHED
            ]);
        } else {
            (new NextMonthJobOccurances($this->vendor, $this->date))->countJobs();

            // store next month service;
            $nextMonthService = new RecordNextMonthForecastService($this->vendor);
            $nextMonthService->store();
        }
    }
}
