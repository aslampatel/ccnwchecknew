<?php

namespace App\Services\Forecast;

use App\Models\MonthlyJobOccurance;
use App\Models\Vendor;
use Carbon\Carbon;
use DB;

class RecordNextMonthForecastService
{
    private $vendor;

    public function __construct(Vendor $vendor)
    {
        $this->vendor = $vendor;
    }

    public function store()
    {
        $this->vendor->nextMonthForecasts()->create([
            'date' => Carbon::today(),
            'total' => $this->getNextMonthForecast(),
        ]);
    }


    public function getNextMonthForecast()
    {
        $start = Carbon::today()->addMonth()->startOfMonth();

        $totalPrices = MonthlyJobOccurance::whereHas('job', function ($q) {
            $q->where('vendor_id', $this->vendor->id)
                ->where('status', 'active');
        })->whereDate('date', $start)
            ->join('jobs', 'jobs.id', 'monthly_job_occurances.job_id')
            ->whereNull('jobs.deleted_at')
            ->select(
                'monthly_job_occurances.occurances',
                'jobs.price',
                DB::raw('(jobs.price * monthly_job_occurances.occurances) as total_price')
            )->get()->sum('total_price');

        $vendorChargeRate = $this->vendor->chargeRates()->latest()->first();

        $chargeRate = !$this->vendor->use_fixed_rate ? ($vendorChargeRate ? $vendorChargeRate->rate  : 95) : $this->vendor->fixed_rate;
        $chargeRate += ($vendorChargeRate ? $vendorChargeRate->rate_plus : $this->vendor->rate_plus); // add with the rate plus

        $totalPrices = ($chargeRate / 100) * $totalPrices;

        $taxRate = $this->vendor->gst ? $this->vendor->company->tax : 0;

        $totalPrices = $totalPrices * (1 + ($taxRate / 100));

        return $totalPrices;
    }
}
