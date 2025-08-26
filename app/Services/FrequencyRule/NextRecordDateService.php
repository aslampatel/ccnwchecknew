<?php

namespace App\Services\FrequencyRule;

use App\Models\FrequencyRule;
use App\Models\FrequencyRuleJob;
use App\Models\Job;
use App\Models\Record;
use App\Services\FrequencyRule\Rules\DayParser;
use App\Services\FrequencyRule\Rules\IntervalParser;
use App\Services\FrequencyRule\Rules\SetPositionParser;
use App\Services\FrequencyRule\Rules\Traits\RuleConstraint;
use App\Services\FrequencyRule\Rules\TransformDays;
use Carbon\Carbon;
use DateTime;
use Recurr\Rule;

class NextRecordDateService
{
    use RuleConstraint;

    protected $record;
    protected $frequencyRule;
    protected $job;

    public function __construct(Record $record, Job $job, FrequencyRule $frequencyRule)
    {
        $this->record = $record;
        $this->job = $job;
        $this->frequencyRule = $frequencyRule;
    }



    /**
     * @return DateTime|null
     */
    public function createNextDue()
    {
        // if there is latest record makes it as the base date
        $start = new Carbon($this->record->due_date);

        // find frj
        $frj = FrequencyRuleJob::where('job_id', $this->record->job->id)->where('frequency_rule_id', $this->frequencyRule->id)
            ->where('is_active', FrequencyRuleJob::ACTIVATED)
            ->first();

        $effectiveFrom = Carbon::parse($frj->effective_from);
        if ($effectiveFrom->gte($start)) $start = $effectiveFrom;

        $rule = (new Rule)
            ->setStartDate($start)
            ->setFreq($this->frequencyRule->freq)
            ->setWeekStart('MO')
            ->setInterval((new IntervalParser)->getInterval($this->frequencyRule));

        $rule = (new DayParser($this->job, $this->frequencyRule))->setDay($rule);

        $rule = (new SetPositionParser($this->frequencyRule))->setByPos($rule, $start);

        if (!empty($this->frequencyRule->count)) $rule = $rule->setCount($this->frequencyRule->count);

        $isFortnight = $this->frequencyRule->freq == FrequencyRule::WEEKLY && $this->frequencyRule->interval == 2;

        $recurrenceCollection = (new TransformDays($this->job))->transform($rule, $start, $isFortnight);

        foreach ($recurrenceCollection as $recurrence) {
            // make sure the next due date larger than latest completed due and larger or equal than today
            if ($this->isDayValid($recurrence, $this->frequencyRule, $this->record)) {

                // get the next next due dates
                if ($this->isLastDoneThisWeek($this->job, $this->frequencyRule, $recurrence->getStart(), new Carbon($this->record->due_date)) == false) {
                    continue;
                }

                // Get the next due job record date
                return  $recurrence->getStart();
            }
        }
        return null;
    }
}
