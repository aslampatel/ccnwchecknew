<?php

namespace App\Console\Commands\Fixes;

use App\Events\JobModified;
use App\Models\Job;
use Carbon\Carbon;
use DB;
use Illuminate\Console\Command;

class UnpausedVicAddNovemberRecord extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'unpaused:vic:create:records';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create record for unpaused vics for november';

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

        $jobs = DB::table('unpaused_jobs')
            ->join('jobs', 'jobs.id', '=', 'unpaused_jobs.job_id')
            ->join('records', 'records.job_id', '=', 'jobs.id')
            ->whereNull('jobs.deleted_at')
            ->where('jobs.status', Job::ACTIVE)
            ->whereDate('unpaused_jobs.unpaused_at', '>=', new Carbon('2020-10-27'))
            ->whereDate('records.due_date', '>=', Carbon::parse('2020-10-01'))
            ->whereDate('records.due_date', '<=', Carbon::parse('2020-10-31'))
            ->where('jobs.company_id', 1)
            ->whereNotIn('records.job_id', function ($q) {
                $q->select('records.job_id')
                    ->from('unpaused_jobs')
                    ->join('jobs', 'jobs.id', '=', 'unpaused_jobs.job_id')
                    ->join('records', 'records.job_id', '=', 'jobs.id')
                    ->whereNull('jobs.deleted_at')
                    ->where('jobs.company_id', 1)
                    ->where('jobs.status', Job::ACTIVE)
                    ->whereDate('unpaused_jobs.unpaused_at', '>=', new Carbon('2020-10-27'))
                    ->whereDate('records.due_date', '>=', Carbon::parse('2020-11-01'))
                    ->whereNull('records.deleted_at');
            })
            ->groupBy('records.job_id')
            ->select('records.job_id')
            ->get();


        // create new date
        foreach ($jobs  as $job) {
            event(new JobModified(Job::find($job->job_id)));
        }
    }
}
