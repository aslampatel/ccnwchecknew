<?php

namespace App\Console\Commands;

use App\Jobs\CountJobsInMonth;
use App\Models\Forecast;
use App\Models\ForecastStatus;
use App\Models\Vendor;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Log;

class CountMonthlyJobOccurances extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'count:jobs:occurances';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Counting job occurances for this month';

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
        // $forecasts = Forecast::where("date", "2022-03-01")->get();
        // foreach($forecasts as $forecast){                       
        //     $a[] = $forecast->vendor_id;
        // }
        // print_r($a);exit;
        // $this->info('Due Date Job occurence:'.Carbon::today()->addMonth()->startOfMonth());
        // exit();
        // un comment for  last month 
        // $startMonth = Carbon::today()->subMonth()->startOfMonth();
        //uncomment for current month
        $startMonth = Carbon::today()->startOfMonth();
        // $this->info(Carbon::today()->startOfMonth()->format('Y-m-d'));die;
        $vendors = Vendor::whereHas('jobs', function ($query) {
            $query->where('status', 'active')->whereHas('records', function ($q2) {
                $q2->whereDate('due_date', '>=', Carbon::today()->startOfMonth());
            });
        })
        // ->where('id','206')
        ->get();

        foreach ($vendors as $vendor) {
            try {
                    $this->info('vendor : ' . $vendor->id);

                    ForecastStatus::updateOrCreate([
                        'vendor_id' => $vendor->id,
                        // 'date' => Carbon::today()->addMonth()->format('Y-m-d') // uncomment for next month
                        'date' => Carbon::today()->startOfMonth()->format('Y-m-d') // 
                    ], [
                        'status' => ForecastStatus::START
                    ]);
                    $date = Carbon::today();
                    $initial_date = $date->copy()->startOfMonth();

                    // $this->info('initial_date : ' . $initial_date);
                  //    die;
                    // run in parallel instead of linear;
                    dispatch((new CountJobsInMonth($vendor, $initial_date, true)));
                    // dispatch((new CountJobsInMonth($vendor,  $initial_date,true))->onConnection('redis'));
                    // dispatch((new CountJobsInMonth($vendor, Carbon::today(), true)));
                    // $this->info('job done : ');
                    // die;
               
            } catch (\Exception $e) {
                \Log::error($e->getMessage());
            }
        }
    }
}
