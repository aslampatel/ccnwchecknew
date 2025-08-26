<?php

namespace App\Services\Aworka\Modules;

use App\Events\JobModified;
use App\Listeners\CreateNextJobRecord;
use App\Models\Job;
use App\Services\Aworka\Models\JobSpec;
use Carbon\Carbon;

class UpdateJob
{
    protected $job;

    protected $jobSpec;


    public function __construct(Job $job, JobSpec $jobSpec)
    {
        $this->job = $job;
        $this->jobSpec = $jobSpec;
    }


    public function update()
    {
        $nextDue = Carbon::parse($this->jobSpec->getNextDue());
        $notes = "Notes: {$this->jobSpec->getNotes()} \n Description: {$this->jobSpec->getDescription()}";

        // fix price
        $price = (float) str_replace(',', '', $this->jobSpec->getPrice());
        $price = trim($this->jobSpec->getSalesTax()) == 'ex GST' ? round($price * 1.1, 2) : $price;

        $job = $this->job->update([
            'price'                 => $price,
            'notes'                 => $notes,
        ]);
        // check the current job records;

        // force create next record
        $this->job->records()->updateOrCreate([
            'due_date' => $nextDue->format('Y-m-d'),
            'status' =>  $nextDue->greaterThanOrEqualTo(Carbon::today()) ? 'upcoming' : 'overdue',
        ], [
            'vendor_id' => $this->job->vendor->id,
            'price' => $price,
            'safety_status' => 'none',
            'complaint_status' => 'none',
        ]);

        if (!$nextDue->greaterThanOrEqualTo(Carbon::today())) event(new JobModified($this->job));
    }
}
