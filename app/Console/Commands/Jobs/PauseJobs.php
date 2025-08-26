<?php

namespace App\Console\Commands\Jobs;

use App\Events\PausedJobNotify;
use App\Jobs\RemoveUpcomingRecords;
use App\Models\Job;
use Illuminate\Console\Command;
use Carbon\Carbon;

class PauseJobs extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'pause:jobs:date';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Paused all jobs by date';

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
        $pauseJobs = Job::whereHas('pausedJobs', function ($q) {
            $q->where('start_at', Carbon::now()->format('Y-m-d'));
        })->where('status', Job::ACTIVE)->get();

        foreach ($pauseJobs as $job) {

            $job->pause();

            event(new PausedJobNotify($job));

            // remove upcoming records;
            dispatch(new RemoveUpcomingRecords($job));
        }
    }
}
