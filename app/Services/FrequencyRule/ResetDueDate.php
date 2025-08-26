<?php

namespace App\Services\FrequencyRule;

use App\Events\JobModified;
use App\Models\Job;
use Carbon\Carbon;

class ResetDueDate
{
    private $job;

    public function __construct(Job $job)
    {
        $this->job = $job;
    }

    public function reset()
    {
        // remove all upcoming records;
        $this->job->upcomingRecords()->delete();
        event(new JobModified($this->job));
    }

    public function deleteUpcoming()
    {
        // remove all upcoming records;
        $this->job->upcomingRecords()->delete();
    }


    public function deleteUpcomingWithConstraint(Carbon $lastServiceDate)
    {
        $this->job->upcomingRecords()->whereDate('due_date', '>=', $lastServiceDate->format('Y-m-d'))->delete();
    }
}
