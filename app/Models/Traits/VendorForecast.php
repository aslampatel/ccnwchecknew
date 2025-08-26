<?php

namespace App\Models\Traits;

use App\Models\Forecast;
use App\Models\Job;
use App\Models\MonthlyJobOccurance;
use App\Models\NextMonthForecast;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

trait VendorForecast
{

    public function getCurrentMonthForecastAttribute(): float
    {
        $forecast = Forecast::where('vendor_id', $this->id)->whereDate('date', Carbon::today())->latest()->first();
        return $forecast ? ($forecast->actual_total + $forecast->forecasted_total) : 0;
    }

    public function getNextMonthForecastAttribute(): float
    {
        $forecast = NextMonthForecast::where('vendor_id', $this->id)->whereDate('date', Carbon::today()->startOfMonth())->first();
        return $forecast->total ?? 0;
    }
}
