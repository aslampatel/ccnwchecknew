<?php

namespace App\Services\FrequencyRule\Rules;

use App\Models\FrequencyRule;
use Carbon\Carbon;
use Recurr\Rule;

class SetPositionParser
{
    protected $frequencyRule;

    public function __construct(FrequencyRule $frequencyRule)
    {
        $this->frequencyRule = $frequencyRule;
    }

    public function setByPos(Rule $rule, Carbon $start, bool $hasOneTimeProcessing = false)
    {
        if ($this->frequencyRule->freq == FrequencyRule::YEARLY && !$this->frequencyRule->is_one_time) {
            $weekStart = $start->weekOfMonth + 1;
            $monthStart = $start->month;

            if ($weekStart > 4) {
                $weekStart = 2; // set max week to 4;

                // month processing
                if ($monthStart < 12) $monthStart += 1; // next month
                elseif ($monthStart >= 12) $monthStart = 12; // cap to max month
            }

            // year rule
            $rule = $rule->setBySetPosition([$weekStart])
                ->setByMonth([$monthStart]);
        } elseif (!empty($this->frequencyRule->setpos)) {
            $rule = $rule->setBySetPosition(explode(',', $this->frequencyRule->setpos));
        }

        // fall back scenario
        if ($this->frequencyRule->freq == FrequencyRule::MONTHLY && empty($this->frequencyRule->setpos)) {
            // if monthly job without setpos
            $rule = $rule->setBySetPosition([3]);
        }

        /**
         * only if hasOneTimeProcessing
         */
        if ($hasOneTimeProcessing && $this->frequencyRule->freq == FrequencyRule::YEARLY && $this->frequencyRule->is_one_time) {
            // 
            $weekStart = $start->weekOfMonth + 1;
            $monthStart = $start->month;

            if ($weekStart > 4) {
                $weekStart = 2; // set max week to 4;

                // month processing
                if ($monthStart < 12) $monthStart += 1; // next month
                elseif ($monthStart >= 12) $monthStart = 12; // cap to max month
            }

            $rule = $rule->setBySetPosition([$weekStart])
                ->setByMonth([$monthStart]);
        }

        return $rule;
    }
}
