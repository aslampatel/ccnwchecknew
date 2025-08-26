<?php

namespace App\Services\Aworka\Modules;

use App\Models\FrequencyRule;
use App\Models\FrequencyRuleJob;
use App\Models\Job;
use App\Services\Aworka\Models\JobSpec;
use App\Services\AworkaFrequencies\FrequencyParser;
use Carbon\Carbon;

class JobFrequencyRuleService
{
    protected $job;

    protected $jobSpec;

    protected $nextReopening;

    public function __construct(Job $job, JobSpec $jobSpec, $nextReopening = null)
    {
        $this->job = $job;
        $this->jobSpec = $jobSpec;
        $this->nextReopening = $nextReopening;
    }

    public function createFrequencyRule()
    {
        $freq = strtolower(trim($this->jobSpec->getFrequency()));
        $nextDue = Carbon::createFromFormat('d/m/Y', $this->jobSpec->getNextDue());

        $allowedDays = $this->getDays();

        $fqInDb = FrequencyRule::where('company_id', $this->job->company_id)
            ->where('text', "{$freq} on {$nextDue->copy()->format('l')}")
            ->first();

        if ($fqInDb) {
            FrequencyRuleJob::create([
                'job_id' => $this->job->id,
                'frequency_rule_id' => $fqInDb->id,
                'effective_from' => $this->nextReopening ?? $this->job->first_service_date,
            ]);
        } else {
            // $weekDaySmall = strtoupper(substr($nextDue->copy()->format('l'), 0, 2));

            $parser = new FrequencyParser($freq);
            $matches = $parser->getMatches();

            foreach ($matches as $matchFreq) {
                $fqInDb = FrequencyRule::create([
                    'freq' => $matchFreq['frequency'], // change this
                    'interval' => $matchFreq['interval'], // change this
                    'week_days' => $allowedDays ? (!empty($allowedDays->toArray()) ? $allowedDays->toArray() : [$this->getSmallAllowableDay($nextDue->copy()->format('l'))]) : null,
                    'json_week_days' => $allowedDays ? (!empty($allowedDays->toArray()) ? json_encode($allowedDays->toArray()) : json_encode([$this->getSmallAllowableDay($nextDue->copy()->format('l'))])) : null, // change this

                    'company_id' => $this->job->company_id,
                    'text' => "{$freq} on {$nextDue->copy()->format('l')}",
                    'setpos' => $matchFreq['setpos'],
                    'count' => !empty($matchFreq['count']) ? $matchFreq['count'] : null,
                ]);

                FrequencyRuleJob::create([
                    'job_id' => $this->job->id,
                    'frequency_rule_id' => $fqInDb->id,
                    'effective_from' => $this->nextReopening ?? $this->job->first_service_date,
                ]);
            }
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
