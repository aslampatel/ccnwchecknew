<?php

namespace App\Services\Dashboard;

use App\Models\FrequencyRule;
use App\Models\FrequencyRuleJob;
use App\Models\Job;
use App\Models\MonthlyJobOccurance;
use App\Models\Record;
use App\Models\Vendor;
use App\Services\Forecast\Filters\ForecastFortnightlyFilter;
use App\Services\Forecast\Filters\OneTimeFilter;
use App\Services\FrequencyRule\Rules\DayParser;
use App\Services\FrequencyRule\Rules\IntervalParser;
use App\Services\FrequencyRule\Rules\SetPositionParser;
use App\Services\FrequencyRule\Rules\TransformDays;
use Carbon\Carbon;
use Recurr\Rule;
use Log;

class MonthlyOccurance
{
    protected $vendor;
    protected $start;
    protected $end;


    public function __construct(Vendor $vendor, Carbon $date)
    {
        $this->vendor = $vendor;
        // $this->start = Carbon::create(2021, 11, 01, 0, 0, 0);
        // $this->end = $this->start->copy()->endOfMonth();
        $this->start = $date->copy()->startOfMonth();
        $this->end = $date->copy()->endOfMonth();
    }


    public function countJobs()
    {
        $start = $this->start;
        $end = $this->end;

        $frequencyRuleJobs = FrequencyRuleJob::where('is_active', FrequencyRuleJob::ACTIVATED)
        //->whereIn('job_id', [156])
        ->has('frequencyRule')->whereHas('job', function ($q) {
            $q->where('vendor_id', $this->vendor->id)->where('status', Job::ACTIVE)
                ->where(function ($q) {
                    $q->where('is_credit_note', false)
                        ->orWhereNull('is_credit_note');
                });
        })
            ->with(['frequencyRule', 'job'])
            // ->take(1)
            ->get();

        foreach ($frequencyRuleJobs as $frequencyRuleJob) {
            

            $isFortnight = $frequencyRuleJob->frequencyRule->freq == FrequencyRule::WEEKLY && $frequencyRuleJob->frequencyRule->interval == 2;

            $startingPoint = $start->copy(); // choose today at starting point
            $usePivotForFortnight = false;

            // if ($isFortnight || $frequencyRuleJob->frequencyRule->freq == FrequencyRule::MONTHLY || $frequencyRuleJob->frequencyRule->freq == FrequencyRule::YEARLY) {
            //     // fortnight requires continuous flow from last completed job
            //     $latestRecord = $frequencyRuleJob->job->records()->where('status', Record::COMPLETE)->orderBy('due_date', 'desc')->first();
            //     if ($latestRecord) $startingPoint = Carbon::parse($latestRecord->due_date);
            // }


            $effectiveFrom = Carbon::parse($frequencyRuleJob->job->first_service_date); // as initial pivot point
            
            $frjEffectiveFrom = Carbon::parse($frequencyRuleJob->effective_from); // second condition
           
            if ($effectiveFrom->gte($startingPoint)) $startingPoint = $effectiveFrom; // check if the first service date is larger than today
            if ($frjEffectiveFrom->gte($startingPoint)) {
                $startingPoint = $frjEffectiveFrom; // check if the effective from is larger than today
                $usePivotForFortnight = true;
            }

            $rule = (new Rule())
                ->setStartDate($startingPoint)
                ->setFreq($frequencyRuleJob->frequencyRule->freq)
                ->setInterval((new IntervalParser)->getInterval($frequencyRuleJob->frequencyRule)); // need to transform this 

            $rule = (new DayParser($frequencyRuleJob->job, $frequencyRuleJob->frequencyRule))->setDay($rule);

            $rule = (new SetPositionParser($frequencyRuleJob->frequencyRule))->setByPos($rule, $startingPoint, true);

            if (!empty($frequencyRuleJob->frequencyRule->count)) {
                $rule = $rule->setCount($frequencyRuleJob->frequencyRule->count);
            }

            if (!empty($frequencyRuleJob->frequencyRule->count)) $rule = $rule->setCount($frequencyRuleJob->frequencyRule->count);
           
            $recurrenceCollection = (new TransformDays($frequencyRuleJob->job))->transform($rule, $startingPoint, $isFortnight, false, true, $end, $usePivotForFortnight, true);
            
            // $filter = new ForecastFortnightlyFilter($frequencyRuleJob->job, $recurrenceCollection, $this->start);
            // $recurrenceCollection = $filter->getValidDates();
            
                       
            // kill the one time 
            if ($frequencyRuleJob->frequencyRule->is_one_time) {
                // frequency rule
                $oneTimeFilter = new OneTimeFilter($frequencyRuleJob->job, $this->end->copy()->startOfMonth());
                if ($oneTimeFilter->hasCreated()) {
                    $numberOfOccurance = 0;
                }
            }
            else if($frequencyRuleJob->frequencyRule->interval > 1 OR $frequencyRuleJob->frequencyRule->freq == FrequencyRule::YEARLY){

                $records = Record::where('job_id', $frequencyRuleJob->job->id)->whereNull('deleted_at')->orderBy('id', 'desc')->first();
               // Log::debug('frequencyRuleJob->job->id : ' . $frequencyRuleJob->job->id);
                $due_date = $records->due_date;
                $due_date_obj = \Carbon\Carbon::createFromFormat('Y-m-d',$due_date);
                $check = $due_date_obj->between($start,$end);
                if ($isFortnight == true){
                    // $numberOfOccurance = 2;
                    $numberOfOccurance = collect($recurrenceCollection)->count();        
                }
                else if($check === false){                    
                    $numberOfOccurance = 0;
                }          
                else {                    
                    $numberOfOccurance = collect($recurrenceCollection)->count();        
                }
            } else {
                
                // number of occurances this month
                $numberOfOccurance = collect($recurrenceCollection)->count();
            }
            $monthlyJobOccurance = MonthlyJobOccurance::where('job_id', $frequencyRuleJob->job_id)
                ->where('frequency_rule_id', $frequencyRuleJob->frequency_rule_id)
                ->whereDate('date', $start)
                ->first();

           
            
            if (!$monthlyJobOccurance) {
                $monthlyJobOccurance = MonthlyJobOccurance::create([
                    'job_id' => $frequencyRuleJob->job_id,
                    'occurances' => $numberOfOccurance,
                    'frequency_rule_id' => $frequencyRuleJob->frequency_rule_id,
                    'date' => $start
                ]);
            } else {
                $monthlyJobOccurance->occurances = $numberOfOccurance;                
                $monthlyJobOccurance->save();
            }
        }

        return true;
    }
}