<?php

namespace App\Services\Forecast\Filters;

use App\Models\Job;
use Carbon\Carbon;
use Log;

class ForecastFortnightlyFilter
{
    protected $dates;
    protected $currentDate;
    protected $job;

    public function __construct(Job $job, array $dates, Carbon $currentDate)
    {
        $this->dates = collect($dates);
        $this->currentDate = $currentDate;
        $this->job = $job;
    }

    public function getValidDates(): array
    {
        $thisMonthRecords = $this->job->records()->whereDate('due_date', '>=', Carbon::today()->startOfMonth()->format('Y-m-d'))
            ->whereDate('due_date', '<=', Carbon::today()->endOfMonth()->format('Y-m-d'))
            ->distinct('due_date')
            ->pluck('due_date');

        $validDates = collect();
        foreach ($this->dates as $date) {
            $date = Carbon::instance($date->getStart());
            if (!$thisMonthRecords->filter(function ($value, $key) use ($date) {
                return $value == $date->format('Y-m-d');
            })->first() && $date->copy()->gte(Carbon::today()->startOfMonth())) {
                //    if the predicted date not in the this month records collection
                // add that in
                $validDates->push($date);
            }
        }

        return $validDates->all();
    }
}
