<?php

namespace App\Services\FrequencyRule\Rules\Traits;

use App\Models\FrequencyRule;
use App\Models\Job;
use App\Models\Record;
use App\Services\FrequencyRule\Rules\FrequencyConstraint;
use Carbon\Carbon;

trait RuleConstraint
{
    /**
     *   @param \App\Models\FrequencyRule $frequencyRule
     *   @param \DateTime $predictedDay
     *   @param \Carbon\Carbon $latestCompletedDay
     */
    public function isLastDoneThisWeek(Job $job, FrequencyRule $frequencyRule, $predictedDay, Carbon $latestCompletedDay, $allowSameWeek = false): bool
    {
        if ($frequencyRule->freq == FrequencyRule::WEEKLY && count($frequencyRule->week_days) > 1) {
            // if this is in one week and has more days
            // return true as the next day could be next day;
            return true;
        }

        if (!$predictedDay instanceof Carbon) {
            $predictedDay = (new Carbon($predictedDay->format('Y-m-d')));
        }

        $contraint = new FrequencyConstraint($job, $frequencyRule);

        if (!$contraint->isDateAllowed($predictedDay, $latestCompletedDay)) {
            return $allowSameWeek ? true : false;
        } else {
            return true;
        }
    }


    public function isDayValid($recurrence, FrequencyRule $frequencyRule, Record $latestCompleteRecord): bool
    {
        return Carbon::instance($recurrence->getStart())->gt(new Carbon($latestCompleteRecord->due_date))
            && Carbon::instance($recurrence->getStart())->gte(new Carbon($frequencyRule->pivot->effective_from))
            && (!$frequencyRule->is_one_time ? Carbon::instance($recurrence->getStart())->gte(Carbon::today()) : true); // allow it for one time only
    }


    public function isDayLarger($recurrence, FrequencyRule $frequencyRule): bool
    {
        if ($frequencyRule->is_one_time) return true;

        return Carbon::instance($recurrence->getStart())->gte(Carbon::today());
    }
}
