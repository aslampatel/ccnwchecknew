<?php

namespace App\Services\Forecast\Filters;

use App\Models\Job;
use Carbon\Carbon;

class OneTimeFilter
{
    private $job;
    private $currentDate;

    public function __construct(Job $job, Carbon $currentDate)
    {
        $this->job = $job;
        $this->currentDate = $currentDate;
    }


    public function hasCreated(): bool
    {
        $periodRecord = $this->job->records()
            ->orderBy('due_date', 'desc')
            ->first();

        return $periodRecord ? true : false;
    }
}
