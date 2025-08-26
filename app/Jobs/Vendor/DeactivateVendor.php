<?php

namespace App\Jobs\Vendor;

use App\Jobs\RemoveUpcomingRecords;
use App\Models\Job;
use App\Models\Vendor;
use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;

class DeactivateVendor implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $vendor;
    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct(Vendor $vendor)
    {
        //
        $this->vendor = $vendor;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        //
        $jobs = Job::where('vendor_id', $this->vendor->id)->where('status', Job::ACTIVE)->get();
        // update the jobs status first
        Job::where('vendor_id', $this->vendor->id)->where('status', Job::ACTIVE)->update(['status' => Job::PAUSED]);
        foreach ($jobs as $job) {
            dispatch(new RemoveUpcomingRecords($job));
        }
    }
}
