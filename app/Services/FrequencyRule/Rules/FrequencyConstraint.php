<?php

namespace App\Services\FrequencyRule\Rules;

use App\Models\FrequencyRule;
use App\Models\Job;
use Carbon\Carbon;

class FrequencyConstraint
{
    private $job;
    private $frequencyRule;

    public function __construct(Job $job, FrequencyRule $frequencyRule)
    {
        $this->job = $job;
        $this->frequencyRule = $frequencyRule;
    }


    public function isMonthlyDateAllowed(Carbon $predictedDay): bool
    {
        // if monthly, check if any record has been created
        // yes, then return false

        return $this->job->records()
            ->whereDate('due_date', '>=', $predictedDay->copy()->startOfMonth())
            ->whereDate('due_date', '<=', $predictedDay->copy()->endOfMonth())
            ->first() ? false : true;
    }

    public function isDateAllowed(Carbon $predictedDay, Carbon $latestCompletedDay): bool
    {
        if ($this->frequencyRule->freq == FrequencyRule::MONTHLY) {
            return $this->isMonthlyDateAllowed($predictedDay);
        } else if ($this->frequencyRule->freq == FrequencyRule::YEARLY) {
            return $predictedDay->year - $latestCompletedDay->year == 0 ? false : true;
        }

        return $predictedDay->weekOfYear - $latestCompletedDay->weekOfYear == 0 ? false : true;
    }
}
