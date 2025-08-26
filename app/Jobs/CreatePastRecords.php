<?php

namespace App\Jobs;

use App\Models\FrequencyRule;
use App\Models\FrequencyRuleJob;
use App\Models\Job;
use App\Services\FrequencyRule\RoundDay;
use Carbon\Carbon;
use Exception;
use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Recurr\Frequency;
use Recurr\Rule;
use Recurr\Transformer\ArrayTransformer;
use Recurr\Transformer\Constraint\BetweenConstraint;

class CreatePastRecords implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $jobData;

    protected $adjustmentStartDate;
    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct(Job $job, Carbon $adjustmentStartDate)
    {
        //
        $this->jobData = $job;
        $this->adjustmentStartDate = $adjustmentStartDate;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        //
        $firstServiceDate = new Carbon($this->jobData->first_service_date);

        $upto = $this->jobData->records()
            ->whereDate('due_date', '>=', $firstServiceDate)
            ->whereDate('due_date', '>=', Carbon::today()->startOfMonth())
            ->oldest()
            ->first();

        $frequencyRule = $this->jobData->frequencyRules()->wherePivot('is_active', FrequencyRuleJob::ACTIVATED)->first();

        if (!$frequencyRule) throw new Exception('No valid rule exists');

        $rule = (new Rule)
            ->setFreq($frequencyRule->freq)
            ->setInterval($frequencyRule->interval ?? 1)
            ->setStartDate($firstServiceDate);

        // set day for weekly and monthly
        if ($frequencyRule->freq == FrequencyRule::WEEKLY || $frequencyRule->freq == FrequencyRule::MONTHLY) {
            if ($this->jobData->round->day) $rule = $rule->setByDay([(new RoundDay($this->jobData->round))->getDay()]);
            else $rule = $rule->setByDay($frequencyRule->week_days);
        }

        if ($frequencyRule->freq == FrequencyRule::YEARLY) {
            $weekStart = $firstServiceDate->weekOfMonth + 1;
            $monthStart = $firstServiceDate->month;

            if ($weekStart > 4) {
                $weekStart = 2; // set max week to 4;
                $monthStart = $firstServiceDate->month + 1; // next month
            }

            // year rule
            $rule = $rule->setBySetPosition([$weekStart])
                ->setByMonth([$monthStart]);
        } elseif ($frequencyRule->setpos) $rule = $rule->setBySetPosition(explode(',', $frequencyRule->setpos));

        // A new array transformer instance
        $transformer = new ArrayTransformer();

        $untilDate = Carbon::today();

        // A new time constraint object
        if (!$this->adjustmentStartDate)
            $constraint = new BetweenConstraint($firstServiceDate, $untilDate, $inc = true);
        else
            $constraint = new BetweenConstraint($this->adjustmentStartDate, $untilDate, $inc = true);

        $added = false;
        // Get the recurrence collection
        $recurrencies = $transformer->transform($rule, $constraint)->toArray();

        foreach ($recurrencies as $recurrence) {
            if ($recurrence->getStart() < $untilDate) {
                $added = true;
                $this->jobData->records()->create([
                    'vendor_id' => $this->jobData->vendor_id,
                    'due_date' => $recurrence->getStart()->format('Y-m-d'),
                    'price' => $this->jobData->price,
                    'date_complete' => $recurrence->getStart()->format('Y-m-d'),
                    'status' => 'complete'
                ]);
            }
        }

        if (!$added) {
            // in case recurrent cannot return anything
            $this->jobData->records()->create([
                'vendor_id' => $this->jobData->vendor_id,
                'due_date' => $firstServiceDate,
                'price' => $this->jobData->price,
                'date_complete' => $firstServiceDate,
                'status' => 'complete'
            ]);
        }
    }
}
