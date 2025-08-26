<?php

namespace App\Services\FrequencyRule\Rules;

use App\Models\FrequencyRule;
use App\Models\Job;
use App\Services\FrequencyRule\RoundDay;
use Recurr\Rule;

class DayParser
{
    protected $job;
    protected $frequencyRule;

    public function __construct(Job $job, FrequencyRule $frequencyRule)
    {
        $this->job = $job;
        $this->frequencyRule = $frequencyRule;
    }


    public function setDay(Rule $rule)
    {
        $days = null;
        if ($this->job->round->day) $days = [(new RoundDay($this->job->round))->getDay()]; // if round day exist use it
        else if (!empty($this->frequencyRule->week_days))  $days = $this->frequencyRule->week_days;
        if ($days) $rule->setByDay($days);

        return $rule;
    }
}
