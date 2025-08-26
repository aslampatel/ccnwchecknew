<?php

namespace App\Services\Job;

use App\Models\FrequencyRule;
use App\Models\Job;
use App\Services\FrequencyRule\RoundDay;

class TranslateRuleService
{
    public function __construct()
    {
    }


    public function getText($rule, Job $job = null)
    {
        $days = collect();

        // if (!$job || !$job->round->day) {
        if (!$job || !$job->round) {
            foreach ($rule->week_days as $day) {
                $days->push($this->getDay($day));
            }
        } else {
            if(isset($job->round->day) && $job->round->day !=""){
                $day = $days->push($this->getDay((new RoundDay($job->round))->getDay()));
            }
        }

        $days = implode(',', $days->toArray());
        if ($rule->interval == 2 && $rule->freq == FrequencyRule::WEEKLY) return "Fortnightly, on {$days}"; // fornightly case

        if ($rule->count == 1) {
            return "One time only";
        } else {
            return "Every {$rule->interval} {$this->getFrequencyText($rule->freq,$rule->interval)}, on {$days}" . (!empty($rule->setpos) ? " in week {$rule->setpos}" : '');
        }
    }


    private function getFrequencyText($freq, $interval)
    {
        $withs = $interval > 1 ? 's' : '';
        switch ($freq) {
            case "DAILY":
                return "day{$withs}";
            case "WEEKLY":
                return "week{$withs}";
            case "MONTHLY":
                return "month{$withs}";
            case "YEARLY":
                return "year{$withs}";
        }
    }


    private function getDay($day)
    {
        switch ($day) {
            case "MO":
                return "Monday";
            case "TU":
                return "Tuesday";
            case "WE":
                return "Wednesday";
            case "TH":
                return "Thursday";
            case "FR":
                return "Friday";
            case "SA":
                return "Saturday";
            case "SU":
                return "Sunday";
        }
    }
}
