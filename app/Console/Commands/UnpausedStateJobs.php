<?php

namespace App\Console\Commands;

use App\Events\JobModified;
use App\Models\Job;
use App\Models\UnpausedJob;
use Carbon\Carbon;
use Illuminate\Console\Command;

class UnpausedStateJobs extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'unpaused:jobs:state';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Unpaused jobs by states';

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
            $q->where('state', 'VIC')
                ->where('country_code', 'AU');
        })
            ->has('pausedJobs')
            ->where('status', Job::PAUSED)
            ->where('company_id', 1)
            ->get();

        foreach ($jobs as $job) {
            $job->status = Job::ACTIVE;
            $job->save();

            event(new JobModified($job, true));

            UnpausedJob::create([
                'job_id' => $job->id,
                'unpaused_at' => Carbon::now()
            ]);
        }
    }
}
