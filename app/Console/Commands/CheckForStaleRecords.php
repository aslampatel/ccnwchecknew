<?php

namespace App\Console\Commands;

use App\Models\Job;
use Illuminate\Console\Command;

class CheckForStaleRecords extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'check:records:stale';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Tools to check for stale record, records with no upcoming date which are not uploaded or accepted ';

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
        $haltedRecordJobs = Job::where('status', 'active')->whereHas('records', function ($q) {
            $q->whereIn('status', ['uploaded', 'accepted']);
        })->pluck('id');

        $noUpcomingRecordJobs = Job::where('status', 'active')->doesntHave('upcomingRecords')->whereNotIn('id', $haltedRecordJobs)->get();
        dd($noUpcomingRecordJobs);
    }
}
