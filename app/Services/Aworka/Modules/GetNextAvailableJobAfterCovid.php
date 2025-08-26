<?php

namespace App\Services\Aworka\Modules;

use App\Services\Aworka\Models\JobSpec;
use App\Services\AworkaFrequencies\FrequencyParser;
use Recurr\Transformer\ArrayTransformer;
use Recurr\Transformer\Constraint\AfterConstraint;
use Carbon\Carbon;
use Recurr\Rule;

class GetNextAvailableJobAfterCovid
{
    private $jobSpec;
    private $reopeningDate;

    public function __construct(JobSpec $jobSpec)
    {
        $this->jobSpec = $jobSpec;
        $this->reopeningDate = new Carbon('2020-06-16');
    }

    public function getNextDueDate()
    {
        $freq = strtolower(trim($this->jobSpec->getFrequency()));
        var_dump($this->jobSpec->getNextDue());
        $nextDue = Carbon::createFromFormat('d/m/Y', trim($this->jobSpec->getNextDue()));
        $allowedDays = $this->getDays();

        $parser = new FrequencyParser($freq);
        $matches = $parser->getMatches();

        foreach ($matches as $match) {
            $day = $allowedDays ? (!empty($allowedDays->toArray()) ? $allowedDays->toArray() : [$this->getSmallAllowableDay($nextDue->copy()->format('l'))]) : [$this->getSmallAllowableDay($nextDue->copy()->format('l'))];
            $rule = (new Rule())
                ->setStartDate($nextDue)
                ->setFreq($match['frequency'])
                ->setInterval($match['interval'])
                ->setByDay($day);

            if (!empty($match['setpos'])) $rule->setBySetPosition(explode(',', $match['setpos']));
            if (!empty($match['count'])) $rule->setCount($match['count']);

            $transformer = new ArrayTransformer();
            $constraint = new AfterConstraint($this->reopeningDate, $inc = true);
            $recurrenceCollection = $transformer->transform($rule, $constraint)->toArray();
            return Carbon::parse($recurrenceCollection[0]->getStart()->format('Y-m-d H:i:s'));
        }
    }

    private function getDays()
    {
        $allowedDays = $this->jobSpec->getAllowedDays();
        if (trim(strtolower($allowedDays)) == 'any day') return null;

        if (strpos(strtolower($allowedDays), 'and') !== false) {
            $days = explode('and', $allowedDays);
            return $this->transformAllowedDays($days);
        } else if (strpos(strtolower($allowedDays), 'or') !== false) {
            $days = explode(',', $allowedDays);
            return $this->transformAllowedDays($days);
        } else {
            return $this->transformAllowedDays(explode(' ', $allowedDays));
        }
    }

    public function transformAllowedDays(array $days)
    {
        $newDays = collect();
        foreach ($days as $day) {
            $day = trim($day);
            if (strpos($day, 'or') !== false) {
                $orDays = explode('or', $day);
                foreach ($orDays as $orDay) {
                    $orDay = trim($orDay);
                    $newDays->push($this->getSmallAllowableDay($orDay));
                }
            } else {
                $newDays->push($this->getSmallAllowableDay($day));
            }
        }

        return $newDays;
    }

    private function getSmallAllowableDay($day)
    {
        if ($day == 'Mon' || $day == 'Mondays' || $day == 'Monday') return 'MO';
        elseif ($day == 'Tue' || $day == 'Tuesdays' || $day == 'Tuesday') return 'TU';
        elseif ($day == 'Wed' || $day == 'Wednesdays' || $day == 'Wednesday') return 'WE';
        elseif ($day == 'Thu' || $day == 'Thursdays' || $day == 'Thursday') return 'TH';
        elseif ($day == 'Fri' || $day == 'Fridays' || $day == 'Friday') return 'FR';
        elseif ($day == 'Sat' || $day == 'Saturdays' || $day == 'Saturday') return 'SA';
        elseif ($day == 'Sun' || $day == 'Sundays' || $day == 'Sunday') return 'SU';
    }
}
