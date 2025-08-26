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
use Recurr\Rule;
use Recurr\Transformer\ArrayTransformer;
use Recurr\Transformer\Constraint\BetweenConstraint;

class NextMonthJobOccurances
{
    protected $vendor;
    protected $start;
    protected $end;


    public function __construct(Vendor $vendor, Carbon $date)
    {
        $this->vendor = $vendor;
        $this->start = $date->copy()->startOfMonth();
        $this->end = $date->copy()->endOfMonth();
    }


    public function countJobs()
    {
        $start = $this->start;
        $end   = $this->end;

        $frequencyRuleJobs = FrequencyRuleJob::where('is_active', FrequencyRuleJob::ACTIVATED)
            ->has('frequencyRule')
            ->whereHas('job', function ($q) {
                $q->where('vendor_id', $this->vendor->id)
                    ->where('status', Job::ACTIVE);
            })
            ->whereDate('effective_from', '<=', $this->end) // make sure to get the rule that has the effective from date in the next month ranges
            ->with(['frequencyRule', 'job'])
            ->get();

        foreach ($frequencyRuleJobs as $frequencyRuleJob) {

            $effectiveFrom = Carbon::parse($frequencyRuleJob->job->first_service_date);

            $job = Job::find($frequencyRuleJob->job_id);

            $rule = (new Rule())
                ->setStartDate($effectiveFrom)
                ->setFreq($frequencyRuleJob->frequencyRule->freq)
                ->setInterval($frequencyRuleJob->frequencyRule->interval ?? 1);

            $rule = (new DayParser($frequencyRuleJob->job, $frequencyRuleJob->frequencyRule))->setDay($rule);

            $rule = (new SetPositionParser($frequencyRuleJob->frequencyRule))->setByPos($rule, $effectiveFrom);

            if (!empty($frequencyRuleJob->frequencyRule->count)) {
                $rule = $rule->setCount($frequencyRuleJob->frequencyRule->count);
            }

            // A new array transformer instance
            $transformer = new ArrayTransformer();

            $startBase = max(new Carbon($frequencyRuleJob->job->first_service_date), $start, new Carbon($frequencyRuleJob->effective_from));

            // A new time constraint object
            $constraint = new BetweenConstraint($startBase, $end, $inc = true);

            $recurrenceCollection = $transformer->transform($rule, $constraint)->toArray();

            // number of occurances this month
            $numberOfOccurance = collect($recurrenceCollection)->count();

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
                $monthlyJobOccurance->save(); // update the number of occurances in second run;
            }
        }
    }
}
