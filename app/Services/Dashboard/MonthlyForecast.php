<?php

namespace App\Services\Dashboard;

use App\Models\Forecast;
use App\Models\Job;
use App\Models\MonthlyJobOccurance;
use App\Models\Record;
use App\Models\Vendor;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class MonthlyForecast
{
    protected $vendor;
    protected $start;
    protected $end;

    public function __construct(Vendor $vendor)
    {
        $this->vendor = $vendor;
        $this->start = Carbon::today()->startOfMonth();
        $this->end = Carbon::today()->endOfMonth();
        $this->twelve_months = Carbon::today()->endOfMonth()->addMonths(12);
    }


    public function getForecast()
    {
        $forecast = Forecast::where('vendor_id', $this->vendor->id)
            ->whereDate('date', Carbon::today()->startOfMonth())
            ->latest()
            ->first();

        if ($forecast)
        //return $forecast->actual_total + $forecast->forecasted_total;
            return $forecast->forecasted_total;
        else return 0;
    }

    /**
     * @deprecated
     */
    public function getTwelveMonthForecast()
    {
        $vendor = $this->vendor;
        $start = $this->start;
        $endy = $this->twelve_months;

        $records = Record::whereHas('job', function ($q) use ($vendor) {
            $q->where('vendor_id', $vendor->id)
                ->where('status', 'active');
        })
            ->has('job.monthlyJobOccurances')
            ->whereDate('due_date', '>=',  $start)
            ->whereDate('due_date', '<=', $endy)->with(['job.monthlyJobOccurances' => function ($q) use ($start) {
                $q->whereDate('date', $start);
            }])->get();

        $totalPrices = 0;
        foreach ($records as $record) {
            // needs contractor rates applied here when this is fixed up
            $totalPrices += ($record->price * $record->job->monthlyJobOccurances->sum('occurances'));
        }
        // Michael adding GST for applicable vendors
        if ($vendor->gst == 1) {
            $totalPrices = $totalPrices * 1.1;
        }
        return $totalPrices;
    }

    public function getNextMonthForecast()
    {
        return $this->vendor->nextMonthForecasts()->whereDate('date', Carbon::today()->startOfMonth())->first()->total ?? 0;
    }
}
