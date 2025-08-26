<?php

namespace App\Console\Commands\Jobs;

use App\Events\PausedJobNotify;
use App\Jobs\RemoveUpcomingRecords;
use App\Models\Job;
use App\Models\Revision;
use App\Models\User;
use App\Models\Vendor;
use App\Notifications\SendJobsToVendor;
use Illuminate\Console\Command;
use Carbon\Carbon;

class SendChangeJobVendor extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'send:change:vendor';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send notification for all job vendor changes';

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
        $revisions = Revision::whereDate('revisions.created_at', Carbon::now()->format('Y-m-d'))
            ->where('revisions.revisionable_type', Job::class)
            ->where('revisions.key', 'vendor_id')
            ->join('jobs', 'jobs.id', '=', 'revisions.revisionable_id')
            ->get();

        // be careful of this part
        $assignedJobs = $revisions->groupBy('new_value');
        $unassignedJobs = $revisions->groupBy('old_value');
        $vendorJobs = [];

        foreach ($assignedJobs as $key => $jobs) {
            $vendorJobs[$key]['assigned'] = $jobs;
        }

        foreach ($unassignedJobs as $key => $jobs) {
            $vendorJobs[$key]['unassigned'] = $jobs;
        }

        foreach ($vendorJobs as $key => $vendorJob) {
            $vendor = Vendor::where('id', $key)->where('is_using_app', 0)->first();
            if (isset($vendor) && isset($vendor->user)) {
                (new User())->fill(['email' => $vendor->user->email])->notify(new SendJobsToVendor($vendorJob));
            }
        }
    }
}
