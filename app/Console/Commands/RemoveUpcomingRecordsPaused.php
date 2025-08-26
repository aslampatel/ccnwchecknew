<?php

namespace App\Console\Commands;

use App\Models\Job;
use Illuminate\Console\Command;

class RemoveUpcomingRecordsPaused extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'removed:records:paused:jobs';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Removed Records on Paused Jobs';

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
        $jobs = Job::whereIn('status', [Job::PAUSED, Job::CANCELLED])->get();
        foreach ($jobs as $job) {
            $job->upcomingRecords()->delete();
        }
    }
}
