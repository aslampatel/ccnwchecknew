<?php

namespace App\Services\Job;

use App\Events\JobFrequencyUpdatedNotify;
use App\Jobs\CountJobInMonth;
use App\Models\Job;
use App\Services\FrequencyRule\ResetDueDate;

class UpdateJobService
{
    protected $job;

    public function __construct(Job $job)
    {
        $this->job = $job;
    }

    public function updateJob()
    {
        // Dispatch the job event to create/update the next record
        (new ResetDueDate($this->job))->reset();

        // dispatch((new CountJobInMonth($this->job->vendor, $this->job))->onConnection('redis'));

        event(new JobFrequencyUpdatedNotify($this->job));
    }
}
