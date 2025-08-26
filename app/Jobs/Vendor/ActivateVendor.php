<?php

namespace App\Jobs\Vendor;

use App\Events\JobModified;
use App\Models\Job;
use App\Models\Vendor;
use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;

class ActivateVendor implements ShouldQueue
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
        $jobs = Job::where('vendor_id', $this->vendor->id)->where('status', Job::PAUSED)->get();

        Job::where('vendor_id', $this->vendor->id)->where('status', Job::PAUSED)->update(['status' => Job::ACTIVE]);
        foreach ($jobs as $job) {
            event(new JobModified($job));
        }
    }
}
