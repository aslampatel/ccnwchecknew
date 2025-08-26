<?php

namespace App\Services\FrequencyRule;

use App\Models\FrequencyRule;
use App\Models\FrequencyRuleJob;
use App\Models\Job;
use App\Models\Record;
use App\Services\FrequencyRule\Rules\DayParser;
use App\Services\FrequencyRule\Rules\IntervalParser;
use App\Services\FrequencyRule\Rules\SetPositionParser;
use App\Services\FrequencyRule\Rules\TransformDays;
use Carbon\Carbon;
use Recurr\Rule;

class CreateJobDateRecord
{
    private $job;

    public function __construct(Job $job)
    {
        $this->job = $job;
    }

    public function create(FrequencyRule $frequencyRule, Carbon $start)
    {
        if ($this->job->getOriginal('status') == Job::PAUSED || $this->job->getOriginal('status') == Job::CANCELLED) {
            // dont do anything if job is paused  or cancelled
            return;
        }

        // complete, uploaded, overdue, or accepted
        $latestRecord = $this->job->records()->whereNotIn('status', [Record::UPCOMING])->orderBy('due_date', 'desc')->first();
        if ($latestRecord) {

            $frj = FrequencyRuleJob::where('job_id', $this->job->id)->where('frequency_rule_id', $frequencyRule->id)->first();
            $start = Carbon::parse($latestRecord->due_date);
            $effectiveFrom = Carbon::parse($frj->effective_from);
            // do comparison with effective from
            if ($effectiveFrom->gte($start)) $start  = $effectiveFrom;
        }

        // for one time only
        // and there is an invocation today
        if ($frequencyRule->is_one_time) {
            // set the effective from to today;
            if ($start->lt(Carbon::today()->startOfMonth())) $start = Carbon::today();
        }

        $rule = (new Rule)
            ->setStartDate($start)
            ->setFreq($frequencyRule->freq)
            ->setWeekStart('MO')
            ->setInterval((new IntervalParser)->getInterval($frequencyRule)); // need to transform this 


        $rule = (new DayParser($this->job, $frequencyRule))->setDay($rule);

        $rule = (new SetPositionParser($frequencyRule))->setByPos($rule, $start);

        if (!empty($frequencyRule->count)) $rule = $rule->setCount($frequencyRule->count);

        $isFortnight = $frequencyRule->freq == FrequencyRule::WEEKLY && $frequencyRule->interval == 2;

        $recurrenceCollection = (new TransformDays($this->job))->transform($rule, $start, $isFortnight, false, false, null, true);

        // only in one month
        foreach ($recurrenceCollection as $recurrence) {
            $date = Carbon::instance($recurrence->getStart());

            if ($date->copy()->gte(Carbon::today()->firstOfMonth()) && $date->copy()->lte(Carbon::today()->endOfMonth())) {
                // only add date in the month
                $this->job->jobDates()->updateOrCreate([
                    'frequency_rule_id' => $frequencyRule->id,
                    'vendor_id' => $this->job->vendor->id,
                    'date' => $date->copy()->format('Y-m-d')
                ]);
            }
        }
    }
}
