<?php

namespace App\Services\FrequencyRule;

use App\Models\Round;

class RoundDay
{
    protected $round;

    public function __construct(Round $round)
    {
        $this->round = $round;
    }


    public function getDay(): string
    {
        switch ($this->round->day) {
            case 1:
                return 'MO';
            case 2:
                return 'TU';
            case 3:
                return 'WE';
            case 4:
                return 'TH';
            case 5:
                return 'FR';
            case 6:
                return 'SA';
            case 7:
                return 'SU';
        }
    }
}
