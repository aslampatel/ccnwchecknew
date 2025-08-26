<?php

namespace App\Services\FrequencyRule\Rules;

use App\Models\FrequencyRule;

class IntervalParser
{
    public function getInterval(FrequencyRule $frequencyRule): int
    {
        if ($frequencyRule->freq == FrequencyRule::WEEKLY && $frequencyRule->interval == 2) {
            // fortnightly
            return 1;
        } else {
            return $frequencyRule->interval ?? 1;
        }
    }
}
