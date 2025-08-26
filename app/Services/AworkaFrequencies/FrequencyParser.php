<?php

namespace App\Services\AworkaFrequencies;

class FrequencyParser
{
    protected $matches = [];

    protected $frequency = '';

    public function __construct(string $frequency)
    {
        $this->frequency = $frequency;
    }

    public function getMatches(): array
    {
        if (preg_match('/^(weekly)$/', $this->frequency)) {
            $parsed = $this->matchWeekly($this->frequency);
            return [[
                'interval' => 1,
                'frequency' => 'WEEKLY',
                'setpos' => null
            ]];
        } elseif (preg_match('/^(\d) (weekly)$/', $this->frequency)) {
            $parsed = $this->matchNumericalWeekly($this->frequency);

            return [[
                'interval' => $parsed[1],
                'frequency' => 'WEEKLY',
                'setpos' => null
            ]];
        } elseif (preg_match('/^(\d)[A-Za-z]{2} (week)$/', $this->frequency)) {
            $parsed = $this->matchWeeklyComplex($this->frequency);
            return [[
                'interval' => 1,
                'frequency' => 'MONTHLY',
                'setpos' => $parsed[1]
            ]];
        } elseif (preg_match('/^(\d)[A-Za-z]{2} & (\d)[A-Za-z]{2} (week)$/', $this->frequency)) {
            $parsed = $this->matchForthnight($this->frequency);
            return [
                [
                    'interval' => 2,
                    'frequency' => 'WEEKLY',
                    'setpos' => null, //"{$parsed[1]},{$parsed[2]}"
                ],
            ];
        } else if (preg_match('/^(monthly)$/', $this->frequency)) {
            $parsed = $this->matchMonthly($this->frequency);
            return [
                [
                    'interval' => 1,
                    'frequency' => 'MONTHLY',
                    'setpos' => null
                ]
            ];
        } elseif (preg_match('/^(\d) (monthly)$/', $this->frequency)) {
            $parsed = $this->matchNumericalMonthly($this->frequency);
            return [
                [
                    'interval' => $parsed['1'],
                    'frequency' => 'MONTHLY',
                    'setpos' => null
                ]
            ];
        } elseif (preg_match('/^(\d) (monthly) (\d)[A-Za-z]{2} (week)$/', $this->frequency)) {
            $parsed = $this->matchMonthlyComplex($this->frequency);
            return [
                [
                    'interval' => $parsed['1'],
                    'frequency' => 'MONTHLY',
                    'setpos' => $parsed[3]
                ]
            ];
        } elseif (preg_match('/^(yearly)$/', $this->frequency)) {
            $parsed = $this->matchYearly($this->frequency);
            return [
                [
                    'interval' => 1,
                    'frequency' => 'YEARLY',
                    'setpos' => null
                ]
            ];
        } elseif (preg_match('/^(\d) (yearly)$/', $this->frequency)) {
            $parsed = $this->matchYearlyComplex($this->frequency);
            return [
                [
                    'interval' => $parsed[1],
                    'frequency' => 'YEARLY',
                    'setpos' => null
                ]
            ];
        } elseif (preg_match('/^(\d) times (weekly)$/', $this->frequency)) {
            $parsed = $this->matchWeeklyTimes($this->frequency);
            return [
                [
                    // 'count'  => $parsed[1],
                    'interval' => 1,
                    'frequency' => 'WEEKLY',
                    'setpos' => null
                ]
            ];
        } elseif (preg_match('/^twice (weekly)$/', $this->frequency)) {
            return [
                [
                    // 'count' => 2,
                    'interval' => 1,
                    'frequency' => 'WEEKLY',
                    'setpos' => null
                ]
            ];
        } else {
            return [
                [
                    'interval' => 1,
                    'frequency' => 'YEARLY',
                    'setpos' => null
                ]
            ];
        }
    }

    protected function matchForthnight(string $frequency): array
    {
        $match = preg_match('/^(\d)[A-Za-z]{2} & (\d)[A-Za-z]{2} (week)/', $frequency, $this->matches);
        return $this->matches;
    }

    protected function matchWeekly(string $frequency): array
    {
        $match = preg_match('/^(weekly)/', $frequency, $this->matches);
        return $this->matches;
    }

    protected function matchNumericalWeekly(string $frequency): array
    {
        $match = preg_match('/^(\d) (weekly)/', $frequency, $this->matches);
        return $this->matches;
    }


    protected function matchWeeklyComplex(string $frequency): array
    {
        $match = preg_match('/^(\d)[A-Za-z]{2} (week)/', $frequency, $this->matches);
        return $this->matches;
    }

    protected function matchNumericalMonthly(string $frequency): array
    {
        $match = preg_match('/^(\d) (monthly)/', $frequency, $this->matches);
        return $this->matches;
    }

    protected function matchMonthly(string $frequency): array
    {
        $match = preg_match('/^(monthly)/', $frequency, $this->matches);
        return $this->matches;
    }

    protected function matchMonthlyComplex(string $frequency): array
    {
        $match = preg_match('/^(\d) (monthly) (\d)[A-Za-z]{2} (week)/', $frequency, $this->matches);
        return $this->matches;
    }

    protected function matchYearly(string $frequency): array
    {
        $match = preg_match('/^(yearly)/', $frequency, $this->matches);
        return $this->matches;
    }


    protected function matchYearlyComplex(string $frequency): array
    {
        $match = preg_match('/^(\d) (yearly)/', $frequency, $this->matches);
        return $this->matches;
    }


    protected function matchWeeklyTimes(string $frequency): array
    {
        $match = preg_match('/^(\d) times (weekly)/', $frequency, $this->matches);
        return $this->matches;
    }

    protected function matchCustom()
    {
    }
}
