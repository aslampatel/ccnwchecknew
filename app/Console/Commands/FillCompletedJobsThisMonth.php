<?php

namespace App\Console\Commands;

use App\Jobs\CreatePastRecords;
use App\Models\Job;
use Carbon\Carbon;
use Illuminate\Console\Command;

class FillCompletedJobsThisMonth extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'fill:jobs:this_month {job_id}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Force to make records on this month for broken jobs';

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
        $job = Job::find($this->argument('job_id'));
        dispatch(new CreatePastRecords($job, Carbon::today()->startOfMonth()));
    }
}
