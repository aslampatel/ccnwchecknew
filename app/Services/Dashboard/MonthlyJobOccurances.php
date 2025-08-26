<?php

namespace App\Services\Dashboard;

use App\Models\FrequencyRule;
use App\Models\FrequencyRuleJob;
use App\Models\Job;
use App\Models\MonthlyJobOccurance;
use App\Models\Vendor;
use App\Services\FrequencyRule\RoundDay;
use App\Services\FrequencyRule\Rules\DayParser;
use App\Services\FrequencyRule\Rules\SetPositionParser;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Recurr\Rule;
use Recurr\Transformer\Constraint\BetweenConstraint;
use Recurr\Transformer\ArrayTransformer;
use Recurr\Transformer\Constraint\AfterConstraint;

/**
 * for specific job
 */
class MonthlyJobOccurances
{
    protected $vendor;
    protected $job;
    protected $start;
    protected $end;


    public function __construct(Vendor $vendor, Job $job)
    {
        $this->vendor = $vendor;
        $this->job = $job;
        $this->start = Carbon::today();
        $this->end = Carbon::today()->endOfMonth();
    }


    public function countJobs()
    {
        $start = $this->start;
        $end = $this->end;

        // get all frequencies in a month
        $frequencyRuleJobs = FrequencyRuleJob::where('is_active', FrequencyRuleJob::ACTIVATED)->has('frequencyRule')->whereHas('job', function ($q) {
            $q->where('vendor_id', $this->vendor->id)
                ->where('status', Job::ACTIVE)
                ->where('id', $this->job->id); // only update for that job
        })
            ->with(['frequencyRule', 'job'])
            ->get();

        foreach ($frequencyRuleJobs as $frequencyRuleJob) {

            $effectiveFrom = Carbon::parse($frequencyRuleJob->job->first_service_date); // as initial pivot point
            $frjEffectiveFrom = Carbon::parse($frequencyRuleJob->effective_from);
            if ($frjEffectiveFrom->gte($start)) $effectiveFrom = $frjEffectiveFrom;

            $rule = (new Rule())
                ->setStartDate($effectiveFrom)
                ->setFreq($frequencyRuleJob->frequencyRule->freq)
                ->setInterval($frequencyRuleJob->frequencyRule->interval ?? 1);

            $rule = (new SetPositionParser($frequencyRuleJob->frequencyRule))->setByPos($rule, $effectiveFrom);

            $rule = (new DayParser($this->job, $frequencyRuleJob->frequencyRule))->setDay($rule);

            if (!empty($frequencyRuleJob->frequencyRule->count)) {
                $rule = $rule->setCount($frequencyRuleJob->frequencyRule->count);
            }

            // A new array transformer instance
            $transformer = new ArrayTransformer();

            // A new time constraint object

            $startBetweenDate = max(new Carbon($frequencyRuleJob->job->first_service_date), $start, new Carbon($frequencyRuleJob->effective_from));
            $constraint = new BetweenConstraint($startBetweenDate, $end, $inc = true);

            $recurrenceCollection = $transformer->transform($rule, $constraint)->toArray();

            // number of occurances this month
            $numberOfOccurance = collect($recurrenceCollection)->count();

            $today = Carbon::today();
            $monthlyJobOccurance = MonthlyJobOccurance::where('job_id', $frequencyRuleJob->job_id)
                ->where('frequency_rule_id', $frequencyRuleJob->frequency_rule_id)
                ->whereDate('date', $today)
                ->first();

            if (!$monthlyJobOccurance) {
                $monthlyJobOccurance = MonthlyJobOccurance::create([
                    'job_id' => $frequencyRuleJob->job_id,
                    'occurances' => $numberOfOccurance,
                    'frequency_rule_id' => $frequencyRuleJob->frequency_rule_id,
                    'date' => $today
                ]);
            } else {
                $monthlyJobOccurance->occurances = $numberOfOccurance;
                $monthlyJobOccurance->save();
            }
        }
    }
}
