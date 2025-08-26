<?php

namespace App\Console\Commands\Jobs;

use App\Events\ActivatedJobNotify;
use App\Events\JobModified;
use App\Models\Job;
use Illuminate\Console\Command;
use Carbon\Carbon;

class UnPauseJobs extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'unpause:jobs:date';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Unpaused all jobs by date';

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
            $q->where('end_at', Carbon::now()->format('Y-m-d'));
        })->where('status', Job::PAUSED)->get();

        foreach ($pauseJobs as $job) {

            $job->activate();

            event(new ActivatedJobNotify($job));

            // create next record
            event(new JobModified($job));
        }
    }
}
