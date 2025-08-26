<?php

namespace App\Services\Forecast\Spreadsheet\Rows;

use App\Models\ChargeRate;
use App\Models\Vendor;
use App\Models\Job;
use App\Models\Record;
use App\Models\FrequencyRuleJob;
use App\Models\MonthlyJobOccurance;
use App\Services\Job\TranslateRuleService;
use Carbon\Carbon;


class ForecastRowService
{
    private $vendor;
    private $periodDate;

    public function __construct(Vendor $vendor, Carbon $periodDate)
    {
        $this->vendor = $vendor;
        $this->periodDate = $periodDate;
    }

    public function constructRows($jobs, $primaryRows)
    {
        // echo $this->periodDate;
        foreach ($jobs as $job) {

            $mjo  = MonthlyJobOccurance::where('job_id', $job->id)->whereDate('date', $this->periodDate->copy()->format('Y-m-d'))->latest()->first();
           
            
            
            if ($mjo) {
                $rule = $mjo->frequencyRule;
            } else {
                $rule = $job->frequencyRules()->where('frequency_rule_job.is_active', FrequencyRuleJob::ACTIVATED)->orderBy('frequency_rule_job.effective_from', 'desc')->first();
            }
            
            // mjo

            $row = [];
            $row[] = $this->vendor->vendor_name;
            $row[] = $job->id;
            $row[] = $job->name;
            $row[] = false;
            $row[] = $job->status;
            $row[] = strpos(strtolower(trim($job->type)), 'outside') !== false ? 'Exterior' : 'Interior'; // type.
            $row[] = $job->price;
            $row[] = $job->use_fixed_price;
            $row[] = $job->fixed_price;
            $row[] = $this->vendor->gst; // gst indicator
            $row[] = $this->vendor->gst ? $this->vendor->company->tax : 0; // gst indicator


            $row[] = $rule ? (new TranslateRuleService())->getText($rule, $job) : 'N/A';
            
            if ($mjo) {
                $row[] = Carbon::parse($mjo->date)->format('d/m/Y');
            } else {
                $row[] = $this->periodDate->copy()->format('d/m/Y');
            }
           
            // realised count
            $row[] = $c_job_count = $job->records()
                ->whereDate('due_date', '>=', $this->periodDate->copy()->startOfMonth()->format('Y-m-d'))
                ->whereDate('due_date', '<=', $this->periodDate->copy()->endOfMonth()->format('Y-m-d'))
                ->where('vendor_id', $this->vendor->id)
                ->count();
                
            // unrealised count
            $row[] = $mjo ? $mjo->occurances : 'N/A';
            
            // vendor charge rate
            $vendorChargeRate = $this->vendor->chargeRates()->whereDate('start_date', $this->periodDate->copy()->startOfMonth())->latest()->first();
            if (!$this->vendor->use_fixed_rate) {
                $chargeRate =  $vendorChargeRate ? $vendorChargeRate->rate : 0;
            } else {
               
                $chargeRate = $this->vendor->fixed_rate;
            }
            
            $row[] = $chargeRate;
            $row[] = $vendorChargeRate->rate_plus ?? 0;

            if (!$mjo) {
              
                //$row[] = $this->calculateRecordTotal($job); // estimation price 
                $row[] = $total = $this->calculateForecastedTotal($job, 0, $vendorChargeRate);
            } else {
                
                //$row[] = $total = $this->calculateRecordTotal($job) + $this->calculateForecastedTotal($job, $mjo->occurances, $vendorChargeRate);
                $row[] = $total = $this->calculateForecastedTotal($job, $mjo->occurances, $chargeRate);
            }
            
            $primaryRows->push($row);
        }
        
        return $primaryRows;
    }


    public function constructDeletedRow($jobs, $primaryRows)
    {
        foreach ($jobs as $job) {
            $mjo  = MonthlyJobOccurance::where('job_id', $job->id)
                ->whereDate('date', '>=', $this->periodDate->copy()->startOfMonth()->format('Y-m-d'))
                ->whereDate('date', '<=', $this->periodDate->copy()->endOfMonth()->format('Y-m-d'))
                ->latest()
                ->first();

            if ($mjo) {
                $rule = $mjo->frequencyRule;
            } else {
                $rule = $job->frequencyRules()->where('frequency_rule_job.is_active', FrequencyRuleJob::ACTIVATED)->orderBy('frequency_rule_job.effective_from', 'desc')->first();
            }

            // mjo
            $row = [];
            $row[] = $this->vendor->vendor_name;
            $row[] = $job->id;
            $row[] = $job->name;
            $row[] = true;
            $row[] = $job->status;
            $row[] = strpos(strtolower(trim($job->type)), 'outside') !== false ? 'Exterior' : 'Interior'; // type.
            $row[] = $job->price;
            $row[] = $job->use_fixed_price;
            $row[] = $job->fixed_price;
            $row[] = $this->vendor->gst; // gst indicator
            $row[] = $this->vendor->gst ? $this->vendor->company->tax : 0; // gst indicator


            $row[] = $rule ? (new TranslateRuleService())->getText($rule, $job) : 'N/A';

            $row[] = $mjo ? Carbon::parse($mjo->date)->format('d/m/Y') : 'Deleted';

            // realised count
            $row[] = $job->records()
                ->whereDate('due_date', '>=', $this->periodDate->copy()->startOfMonth()->format('Y-m-d'))
                ->whereDate('due_date', '<=', $this->periodDate->copy()->endOfMonth()->format('Y-m-d'))
                ->where('vendor_id', $this->vendor->id)
                ->count();

            $row[] = 'Deleted';

            // vendor charge rate
            $vendorChargeRate = $this->vendor->chargeRates()->whereDate('start_date', $this->periodDate->copy()->startOfMonth())->latest()->first();
            if (!$this->vendor->use_fixed_rate) {
                $chargeRate = $vendorChargeRate->rate ?? 0;
            } else {
                $chargeRate = $this->vendor->fixed_rate;
            }

            $row[] = $chargeRate;
            $row[] = $vendorChargeRate ? $vendorChargeRate->rate_plus : 0;
            $row[] = $this->calculateRecordTotal($job);

            $primaryRows->push($row);
        }

        return $primaryRows;
    }


    public function constructCoverRows($jobs, $primaryRows)
    {
        foreach ($jobs as $job) {
            $mjo  = MonthlyJobOccurance::where('job_id', $job->id)
                ->whereDate('date', '>=', $this->periodDate->copy()->startOfMonth()->format('Y-m-d'))
                ->whereDate('date', '<=', $this->periodDate->copy()->endOfMonth()->format('Y-m-d'))
                ->latest()
                ->first();

            if ($mjo) {
                $rule = $mjo->frequencyRule;
            } else {
                $rule = $job->frequencyRules()->where('frequency_rule_job.is_active', FrequencyRuleJob::ACTIVATED)->orderBy('frequency_rule_job.effective_from', 'desc')->first();
            }

            // mjo

            $row = [];
            $row[] = $this->vendor->vendor_name . " (Reassigned)";
            $row[] = $job->id;
            $row[] = $job->name;
            $row[] = $job->deleted_at ? true : false;
            $row[] = $job->status;
            $row[] = strpos(strtolower(trim($job->type)), 'outside') !== false ? 'Exterior' : 'Interior'; // type.
            $row[] = $job->price;
            $row[] = $job->use_fixed_price;
            $row[] = $job->fixed_price;
            $row[] = $this->vendor->gst; // gst indicator
            $row[] = $this->vendor->gst ? $this->vendor->company->tax : 0; // gst indicator


            $row[] = $rule ? (new TranslateRuleService())->getText($rule, $job) : 'N/A';

            if ($mjo) {
                $row[] = Carbon::parse($mjo->date)->format('d/m/Y');
            } else {
                $row[] = $this->periodDate->copy()->format('d/m/Y');
            }

            // realised count
            $row[] = $job->records()
                ->whereDate('due_date', '>=', $this->periodDate->copy()->startOfMonth()->format('Y-m-d'))
                ->whereDate('due_date', '<=', $this->periodDate->copy()->endOfMonth()->format('Y-m-d'))
                ->where('vendor_id', $this->vendor->id)
                ->count();

            // unrealised count
            $row[] = $mjo ? $mjo->occurances : 'N/A';

           
            // vendor charge rate
            $vendorChargeRate = $this->vendor->chargeRates()->whereDate('start_date', $this->periodDate->copy()->startOfMonth())->latest()->first();
            if (!$this->vendor->use_fixed_rate) {
                $chargeRate =  $vendorChargeRate ? $vendorChargeRate->rate : 0;
            } else {
                $chargeRate = $this->vendor->fixed_rate;
            }

            $row[] = $chargeRate;
            $row[] = $vendorChargeRate->rate_plus ?? 0;

            $row[] = $this->calculateRecordTotal($job); // estimation price 
            $primaryRows->push($row);
        }
        
        return $primaryRows;
    }


    public function calculateRecordTotal(Job $job)
    {
        $records = $job->records()
            ->whereDate('due_date', '>=', $this->periodDate->copy()->startOfMonth())
            ->whereDate('due_date', '<=', $this->periodDate->copy()->endOfMonth())
            ->where('vendor_id', $this->vendor->id)
            ->get();

        $vendorChargeRate = $this->vendor->chargeRates()->whereDate('start_date', Carbon::today()->startOfMonth())->latest()->first();
        if (!$this->vendor->use_fixed_rate) {
            $chargeRate = $vendorChargeRate ? $vendorChargeRate->rate  + $vendorChargeRate->rate_plus : 0;
        } else {
            $chargeRate = $this->vendor->fixed_rate;
            $chargeRate += $vendorChargeRate ? $vendorChargeRate->rate_plus : 0;
        }

        $taxRate = $this->vendor->company->tax;

        $total = 0;
        $taxes = 0;
        foreach ($records as $record) {
            // if the job is uploaded or complete
            if (
                $record->getOriginal('status') == Record::UPLOADED
                || $record->getOriginal('status') == Record::COMPLETE
                || $record->getOriginal('status') == Record::OVERDUE
                || $record->getOriginal('status') == Record::UPCOMING
            ) {
                if ($job->use_fixed_price) {
                    // fixed rate
                    $price = $job->fixed_price;
                } else {
                    $price = ($chargeRate / 100) * $record->price;
                }

                $total += $price;
                $taxes += $price * ($this->vendor->gst ? $taxRate / 100 : 0);
            } else if ($record->getOriginal('status') == Record::MISSED) {
                // missed status
                // $total -= $record->price < 0 ? ($record->price * -1) : $record->price;
                $total += 0;
            }
        }
        
        return $total + $taxes;
    }


    public function calculateForecastedTotal(Job $job, $occurances)
    {
        
       $vendorChargeRate = $this->vendor->chargeRates()->whereDate('start_date', $this->periodDate->copy()->startOfMonth())->latest()->first();
       
        if (!$this->vendor->use_fixed_rate) {
            $chargeRate = ($vendorChargeRate ? $vendorChargeRate->rate + $vendorChargeRate->rate_plus : 0);
        } else {
            $chargeRate = $this->vendor->fixed_rate;
            $chargeRate += $vendorChargeRate ? $vendorChargeRate->rate_plus : 0;
        }

        $taxRate = $this->vendor->company->tax;

        $total = 0;
        $taxes = 0;

        if ($job->use_fixed_price) {
            // fixed rate
            
            $price = $job->fixed_price * $occurances;
        } else {
           
            $price = ($chargeRate / 100) * $job->price * $occurances;
        }
       
        $total += $price;
      
        $taxes += $price * ($this->vendor->gst ? $taxRate / 100 : 0);
        //echo $taxes; 
       
        return $total + $taxes;
    }
}
