<?php

namespace App\Services\FrequencyRule\Rules;

use App\Models\FrequencyRule;
use App\Models\Job;
use Carbon\Carbon;
use Recurr\Rule;
use Recurr\Transformer\ArrayTransformer;
use Recurr\Transformer\Constraint\AfterConstraint;

class FortnightlyRule
{
    /**
     * get first day for fortnightly
     */
    public function getNewDay(Job $job, FrequencyRule $frequencyRule, Carbon $date): array
    {

        $rule = (new Rule)
            ->setStartDate($date)
            ->setInterval(1)
            ->setFreq(FrequencyRule::WEEKLY)
            ->setWeekStart('MO');

        $rule = (new DayParser($job, $frequencyRule))->setDay($rule);

        // A new array transformer instance
        $transformer = new ArrayTransformer();

        $constraint = new AfterConstraint($this->startDay, true);

        $recurrenceCollection = $transformer->transform($rule, $constraint)->toArray();

        return $recurrenceCollection;
    }


    public function getNextDay(Carbon $date)
    {
        return $date->copy()->addDays(14);
    }
}
