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
use Recurr\Rule;
use Recurr\Transformer\ArrayTransformer;
use Recurr\Transformer\Constraint\AfterConstraint;
use Recurr\Transformer\Constraint\BetweenConstraint;

class CreateRecord
{
    use RuleConstraint;

    private $job;

    private $allowSameWeek;

    private $useStartAsPivot;

    public function __construct(Job $job, bool $allowSameWeek = false, bool $useStartAsPivot = false)
    {
        $this->job = $job;
        $this->allowSameWeek = $allowSameWeek;
        $this->useStartAsPivot = $useStartAsPivot;
    }

    public function createRecord(FrequencyRule $frequencyRule, Carbon $start, bool $useFutureFrequencyRule = false)
    {
        if ($this->job->getOriginal('status') == Job::PAUSED || $this->job->getOriginal('status') == Job::CANCELLED) {
            // dont do anything if job is paused  or cancelled
            return;
        }

        // complete, uploaded, overdue, or accepted
        $latestRecord = $this->job->records()->whereNotIn('status', [Record::UPCOMING])->orderBy('due_date', 'desc')->first();
        if ($latestRecord) {
            $frj = FrequencyRuleJob::where('job_id', $this->job->id)->where('frequency_rule_id', $frequencyRule->id);

            if (!$useFutureFrequencyRule) {
                $frj = $frj->where('is_active', FrequencyRuleJob::ACTIVATED);
            }

            $frj = $frj->first();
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

        $recurrenceCollection = (new TransformDays($this->job))->transform($rule, $start, $isFortnight, false, false, null, $this->useStartAsPivot);
        

                // If the job doesn't have any overdue records
        if ($this->job->overdueRecords()->count() == 0 && $this->job->completeRecords()->count() > 0) {
            // no overdue
            // has completed (missed, complete, uploaded);

            // Get the most recent completed record
            $latestCompleteRecord = $this->job->latestCompleteRecord()->first();

            foreach ($recurrenceCollection as $recurrence) {

                // make sure the next due date larger than latest completed due and larger or equal than today
                if ($this->isDayValid($recurrence, $frequencyRule, $latestCompleteRecord)) {

                    // get the next next due dates
                    if ($this->isLastDoneThisWeek($this->job, $frequencyRule, $recurrence->getStart(), new Carbon($latestCompleteRecord->due_date), $this->allowSameWeek) == false) {
                        continue;
                    }

                    // Get the next due job record date
                    $next = $recurrence->getStart();
                    break;
                }
                else{
                    //
                    if ($frequencyRule->is_one_time) {
                        $next = $recurrence->getStart();
                        $next_date = Carbon::parse($next->format('Y-m-d H:i:s'))->addDays(7);
                        //  $next = $recurrence->getStart();
                        if($next->format('Y-m-d') !=$next_date){
                            $next =   $next_date;
                        }
                        break;
                    }
                }
            }
        }

        if ($this->job->overdueRecords()->count() == 0 && $this->job->completeRecords()->count() == 0) {
            // no completed record (no missed, no complete, no uploaded)
            // no overdue
            // has upcoming, accepted
            foreach ($recurrenceCollection as $recurrence) {
                // Find the first occurrence that is after today's date
                if ($this->isDayLarger($recurrence, $frequencyRule)) {
                    $next = $recurrence->getStart();
                    break;
                }
            }
        }

        // check if there is an overlap between future frj with the predicted next date;
        $futureFRJService = new FutureFrequencyRule($this->job);
        $futureFRJ = $futureFRJService->findFutureRule($frequencyRule);
        
        if (isset($next) && $futureFRJ && $futureFRJ->frequencyRule) {
            // if there is a future FRJ compare the effective from with the predicted date
            if (Carbon::instance($next)->gte(Carbon::parse($futureFRJ->effective_from))) {
                // use that rule
                // and create record based on that rule

                $this->createRecord($futureFRJService->normaliseNextRule($futureFRJ->frequencyRule), Carbon::parse($futureFRJ->effective_from), true);
                return;
            }
        }
    
        if (!$this->job->upcomingRecords()->first() && isset($next)) {
            $this->job->records()->create([
                'vendor_id' => $this->job->vendor_id,
                'due_date' => $next->format('Y-m-d'),
                'price' => $this->job->price,
                'status' => 'upcoming'
            ]);
        }  
        else{
            //For monthly and yearly jobs create new job as upcoming
            if($frequencyRule->freq == FrequencyRule::MONTHLY || $frequencyRule->freq == FrequencyRule::YEARLY){
                if(isset($next) && !empty($next)){
                    //change by aslam
                    $this->job->records()->create([
                        'vendor_id' => $this->job->vendor_id,
                        'due_date' => $next->format('Y-m-d'),
                        'price' => $this->job->price,
                        'status' => 'upcoming'
                    ]);
                }
               
           }
        }      
    }
}
