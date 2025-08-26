<?php

namespace App\Services\FrequencyRule\Rules;

use App\Models\Job;
use Carbon\Carbon;
use Recurr\Rule;
use Recurr\Transformer\ArrayTransformer;
use Recurr\Transformer\Constraint\AfterConstraint;
use Recurr\Transformer\Constraint\BetweenConstraint;

class TransformDays
{
    protected $job;

    public function __construct(Job $job)
    {
        $this->job = $job;
    }

    public function transform(Rule $rule, $start, bool $fortnightly = false, bool $onlyAfter = false, bool $within = false, $end = null, bool $useStartAsPivot = false, bool $canIncludePastDays = false): array
    {
        $predictedDates = [];

        if ($onlyAfter === true) {
            $predictedDates = $this->transformerOnlyAfter($rule, $start);
        } else if ($within == true) {
            // within only
            $predictedDates = $this->betweenTransformer($rule, $start, $end);
        } else {
            $predictedDates = $this->transformer($rule, $start);
        }

        if ($fortnightly === true) {

            $fortnightDates = collect();
            // if this is fornightly

            if (!$start instanceof Carbon) {
                // make it instance of carbon
                $start = new Carbon($start);
            }

            // if record exists
            foreach (collect($predictedDates)->take(120) as $predictedDate) {
                if (Carbon::instance($predictedDate->getStart())->lt(Carbon::today())) {
                    // removes all possibilities for invalid dates;

                    /**
                     * custom suite for forecasting
                     */
                    if ($canIncludePastDays) {
                        if (Carbon::instance($predictedDate->getStart())->lt(Carbon::today()->startOfMonth())) {
                            continue;
                        }
                    } else {
                        continue;
                    }
                }

                if ((!$this->job->records()->first() || $useStartAsPivot === true) && $fortnightDates->count() == 0) {
                    $fortnightDates->push($predictedDate);
                    $start = Carbon::instance($predictedDate->getStart());
                    continue;
                }
                // the predicted date week number in year
                // dont pay attention to the dates as the dates can be moved around but the placement of week should be correct
                // $predictedWeekInYear = Carbon::instance($predictedDate->getStart())->week;
                // $predictedYear = Carbon::instance($predictedDate->getStart())->year;

                // need to make sure it is still 14 days different
                // count the 14 days after start

                // compare the year of the predicted date and the next 2 weeks of the start point
                // if ($predictedYear == $start->copy()->addWeeks(2)->year) {
                //     // these rules are valid for the same year only
                //     if ($predictedWeekInYear == $start->copy()->addWeeks(2)->weekOfYear) {
                //         $fortnightDates->push($predictedDate);
                //         $start = Carbon::instance($predictedDate->getStart());
                //     } else if ($predictedWeekInYear > $start->copy()->addWeeks(2)->weekOfYear) {
                //         // if no possible similarity for week in year
                //         // get the future nearest
                //         $fortnightDates->push($predictedDate);
                //         $start = Carbon::instance($predictedDate->getStart());

                //         // need to make sure it is on the same month
                //     }
                // } else {
                // if different years
                // still need to maintain the 14 days different

                if (
                    Carbon::instance($predictedDate->getStart())->gte($start->copy()->addWeeks(2)->startOfWeek())
                    && Carbon::instance($predictedDate->getStart())->lte($start->copy()->addWeeks(2)->endOfWeek())
                ) {
                    // constraint it to be within the same week of the next 2 weeks of the start point
                    $fortnightDates->push($predictedDate);
                    $start = Carbon::instance($predictedDate->getStart());
                }

                // }
            }
            return $fortnightDates->all();
        }

        return $predictedDates;
    }


    private function transformer(Rule $rule, $start): array
    {
        // A new array transformer instance
        $transformer = new ArrayTransformer();

        if (!$this->job->last_service_date) {
            $constraint = new AfterConstraint($start, true);
        } else {
            $end = new Carbon($this->job->last_service_date);
            $constraint = new BetweenConstraint($start, $end, true);
        }

        return $transformer->transform($rule, $constraint)->toArray();
    }


    private function transformerOnlyAfter(Rule $rule, $start): array
    {
        // A new array transformer instance
        $transformer = new ArrayTransformer();

        $constraint = new AfterConstraint($start, true);

        return $transformer->transform($rule, $constraint)->toArray();
    }


    private function betweenTransformer(Rule $rule, $start, $end)
    {
        // A new array transformer instance
        $transformer = new ArrayTransformer();

        $constraint = new BetweenConstraint($start, $end, true);

        return $transformer->transform($rule, $constraint)->toArray();
    }
}
