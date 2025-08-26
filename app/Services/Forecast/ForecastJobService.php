<?php

namespace App\Services\Forecast;

use App\Models\Job;
use App\Models\Vendor;
use App\Models\MonthlyJobOccurance;
use Carbon\Carbon;
use Log;

class ForecastJobService
{
    protected $vendor;

    public function __construct(Vendor $vendor)
    {
        $this->vendor = $vendor;
    }


    public function getForecastedTotal(): float
    {
        // split query to make it faster and more efficient
        $mjoJobIds = MonthlyJobOccurance::whereDate('date', Carbon::today()->startOfMonth())
        //  $mjoJobIds = MonthlyJobOccurance::whereDate('date', Carbon::today())
            ->whereNull('monthly_job_occurances.deleted_at')
            ->join('jobs', 'jobs.id', '=', 'monthly_job_occurances.job_id')
            ->where('jobs.vendor_id', $this->vendor->id)
            ->whereNull('jobs.deleted_at')
            ->where('jobs.status', Job::ACTIVE)
            ->where(function($q){
                $q->orwhereNull('jobs.last_service_date')
                ->orwhereDate('jobs.last_service_date','>=', Carbon::today());
            })
            ->distinct('monthly_job_occurances.job_id')
            ->pluck('monthly_job_occurances.job_id');

        $jobs = Job::where('vendor_id', $this->vendor->id)
            ->where('status', Job::ACTIVE)
            ->whereIn('id', $mjoJobIds)
            ->isNotCreditNote()
            ->get();

        $totalPrices = 0;

        $vendorChargeRate = $this->vendor->chargeRates()->whereDate('start_date', Carbon::today()->startOfMonth())->latest()->first();
        if (!$this->vendor->use_fixed_rate) {
            $chargeRate = ($vendorChargeRate ? $vendorChargeRate->rate + $vendorChargeRate->rate_plus : 95);
        } else {
            $chargeRate = $this->vendor->fixed_rate;
            $chargeRate +=  ($vendorChargeRate ? $vendorChargeRate->rate_plus : 0);
        }

        foreach ($jobs as $job) {
            
            if ($job->use_fixed_price) {
                // if using fixed price
                $contractorPrice = $job->fixed_price;
            } else {            
                // not fixed price
                $contractorPrice = ($chargeRate / 100) * $job->price;
            }

            $mjo = $job->monthlyJobOccurances()->whereDate('date', '=', Carbon::today()->startOfMonth())->latest()->first();
            // $mjo = $job->monthlyJobOccurances()->whereDate('date', '=', Carbon::today())->latest()->first();


            if ($mjo) {
                $total = $contractorPrice * $mjo->occurances;
                $totalPrices += $total;
            }
        }

        $taxRate = $this->vendor->company->tax;

        $gst = ($taxRate / 100) * $totalPrices;
        $totalPrices = $totalPrices + ($this->vendor->gst ? $gst : 0);
        // echo $totalPrices;
        return $totalPrices;
    }
}
