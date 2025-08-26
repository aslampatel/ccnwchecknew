<?php

namespace App\Console\Commands;

use App\Events\JobModified;
use App\Models\MissedJob;
use App\Models\Record;
use Carbon\Carbon;
use Illuminate\Console\Command;

class MakeNextJobForMissed extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'make:next_job:missed';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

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
        /**
         * run this once for missed job. somehow missed job activated
         */
        $missedJobs  = Record::where('status', 'missed')
            ->where('updated_at', '>=', Carbon::today()->subMonth()->endOfMonth()->startOfDay())
            ->where('updated_at', '<', Carbon::today()->startOfDay())
            ->get();

        foreach ($missedJobs as $missedJob) {
            if (
                $missedJob->job->upcomingRecords()
                ->whereDate('due_date', '>=', Carbon::today()->startOfMonth())
                ->count() == 0
            ) {
                // only do this if the upcoming records are null
                event(new JobModified($missedJob->job));
            }
        }
    }
}
