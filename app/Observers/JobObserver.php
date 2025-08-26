<?php

namespace App\Observers;

use App\Models\FrequencyRule;
use App\Models\Job;
use App\Services\FrequencyRule\RoundDay;
use App\Services\FrequencyRule\Rules\DayParser;
use App\Services\FrequencyRule\Rules\SetPositionParser;
use Recurr\Transformer\ArrayTransformer;
use Recurr\Transformer\Constraint\BetweenConstraint;
use Recurr\Rule;
use Carbon\Carbon;

class JobObserver
{
    /**
     * Listen to the Job created event.
     *
     * @param  App\Models\Job  $job
     * @return void
     */
    public function created(Job $job)
    {
        // The rule used to generate the next job record
        $frequencyRule = $job->activeRule->first();

        // If the job does not have an active rule, use the next applicable rule
        if (!$frequencyRule) {
            $frequencyRule = $job->nextApplicableRule->first();
        }

        // Create a Recurr Rule object
        $rule = (new Rule)
            ->setFreq($frequencyRule->freq)
            ->setInterval($frequencyRule->interval ?? 1);

        $rule = (new DayParser($job, $frequencyRule))->setDay($rule);

        $rule = (new SetPositionParser($frequencyRule))->setByPos($rule, new Carbon($job->first_service_date));

        if (!empty($frequencyRule->count)) {
            $rule = $rule->setCount($frequencyRule->count);
        }

        // A new array transformer instance
        $transformer = new ArrayTransformer();

        // A new time constraint object
        $constraint = new BetweenConstraint($job->first_service_date, Carbon::now()->addYears(1), $inc = true);

        // Get the recurrence collection
        $recurrenceCollection = $transformer->transform($rule, $constraint)->toArray();

        // Get the next due job record date
        $next = $recurrenceCollection[0]->getStart()->format('Y-m-d');

        $job->records()->create([
            'vendor_id' => $job->round ? $job->round->vendor_id : null,
            'due_date' => $next,
            'price' => $job->price,
        ]);
    }

    /**
     * Listen to the Company updated event.
     *
     * @param  App\Models\Job  $job
     * @return void
     */
    public function updated(Job $job)
    {
    }
}
