<?php

namespace App\Console\Commands\Jobs;

use App\Events\PausedJobNotify;
use App\Jobs\RemoveUpcomingRecords;
use App\Models\Job;
use Illuminate\Console\Command;

class PauseAllVictoriaJobs extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'pause:jobs:victoria';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Paused all Victoria jobs';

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
        $jobs = Job::whereHas('address', function ($q) {
            $q->where('state', 'ACT');
        })->where('status', Job::ACTIVE)->get();

        foreach ($jobs as $job) {
            $job->pause();
            $job->pausedJobs()->create([]);


            event(new PausedJobNotify($job));

            // remove upcoming records;
            dispatch(new RemoveUpcomingRecords($job));
        }
    }
}
