<?php

namespace App\Console\Commands\Fixes;

use App\Events\JobModified;
use App\Models\Job;
use Carbon\Carbon;
use Illuminate\Console\Command;

class UnpausedACTJobs extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'fix:unpaused:jobs:act';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Unpaused ACT Jobs';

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
            $q->where('state', 'ACT')
                ->where('suburb', '!=', 'Canberra');
        })->whereHas('pausedJobs', function ($q) {
            $q->whereDate('created_at', Carbon::today());
        })
            ->where('status', Job::PAUSED)
            ->get();

        foreach ($jobs as $job) {
            $job->update(['status' => Job::ACTIVE]);  // set the job to active

            event(new JobModified($job)); // readd the upcoming records

            // remove the paused job records
            $job->pausedJobs()->whereDate('created_at', '>=', Carbon::today())->delete();
        }
    }
}
