<?php

namespace App\Console\Commands;

use App\Jobs\CountJobsInMonth;
use App\Models\Vendor;
use Carbon\Carbon;
use Illuminate\Console\Command;

class CountNextMonthJobOccurances extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'count:jobs:next_occurances';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Counting job occurances for next month';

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
        $vendors = Vendor::whereHas('jobs', function ($query) {
            $query->where('status', 'active')->whereHas('records', function ($q2) {
                $q2->whereDate('due_date', '>=', Carbon::today()->startOfMonth());
            });
        })->get();

        foreach ($vendors as $vendor) {
            // run in parallel instead of linear;
            dispatch((new CountJobsInMonth($vendor, Carbon::today()->addMonth(), false))->onConnection('redis'));
        }
    }
}
