<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Job;
use App\Models\Round;
use App\Models\Record;
use App\Models\VendorQueue;
use Carbon\Carbon;

class RunVendorQueue extends Command
{

    protected $signature = 'vendor:queue:run';


    protected $description = 'update vendors in records, jobs and rounds';


    public function __construct()
    {
        parent::__construct();
    }


    public function handle()
    {
        $vendorQueues = VendorQueue::whereDate('apply_from', '<=', Carbon::today()->format('Y-m-d'))
            ->get();

        foreach ($vendorQueues as $vendorQueue) {

            // update records
            Record::whereDate('due_date', '>=', $vendorQueue->apply_from)
                ->where('status', Record::UPCOMING)
                ->where('vendor_id', $vendorQueue->current_vendor_id)
                ->doesntHave('recordQueues') // if there is a record queue, auto complete has placed the job in to be completed job
                ->update(['vendor_id' => $vendorQueue->new_vendor_id]);

            Round::where('vendor_id', $vendorQueue->current_vendor_id)
                ->update(['vendor_id' => $vendorQueue->new_vendor_id]);

            Job::where('vendor_id', $vendorQueue->current_vendor_id)
                ->update(['vendor_id' => $vendorQueue->new_vendor_id]);

            $vendorQueue->delete();
        }
    }
}
