<?php

namespace App\Services\Forecast;

use App\Models\ChargeRate;
use App\Models\Record;
use App\Models\Vendor;
use Carbon\Carbon;

class JobsDone
{
    protected $vendor;

    public function __construct(Vendor $vendor)
    {
        $this->vendor = $vendor;
    }

    // count the jobs that have been completed in the current month 
    // per todays date
    public function countJobsDone(): float
    {
        $records =  Record::where('vendor_id', $this->vendor->id)
            ->whereIn('status', [Record::COMPLETE, Record::COMPLETE, Record::MISSED, Record::OVERDUE, Record::UPCOMING])
            ->whereDate('due_date', '>=', Carbon::today()->startOfMonth()->format('Y-m-d'))
            ->whereDate('due_date', '<=', Carbon::today()->endOfMonth()->format('Y-m-d'))
            ->orderBy('job_id', 'asc')
            ->get();

        // vendor monthly charge rate
        $vendorChargeRate =  ChargeRate::where('vendor_id', $this->vendor->id)->whereDate('start_date', Carbon::today()->startOfMonth())->latest()->first();
        if (!$this->vendor->use_fixed_rate) {
            $rate = ($vendorChargeRate ? $vendorChargeRate->rate + $vendorChargeRate->rate_plus : 95);
        } else {
            $rate = $this->vendor->fixed_rate;
            $rate += $vendorChargeRate ? $vendorChargeRate->rate_plus : 0; // include rate plus
        }

        $total = 0;
        $taxes = 0;
        $taxRate = $this->vendor->company->tax;
        foreach ($records as $record) {
            // if the job is uploaded or complete
            // skip if the job belongs to credit note
            if ($record->job->is_credit_note) continue;

            if (
                $record->getOriginal('status') == Record::UPLOADED
                || $record->getOriginal('status') == Record::COMPLETE
                || $record->getOriginal('status') == Record::OVERDUE
                || $record->getOriginal('status') == Record::UPCOMING
            ) {
                if ($record->job->use_fixed_price) {
                    // use fixed price
                    $price = $record->job->fixed_price;
                } else {
                    $price = $record->price * ($rate / 100);
                }

                $total += $price;
                $taxes += $price * ($this->vendor->gst ? $taxRate / 100 : 0);
            } else if ($record->getOriginal('status') == Record::MISSED) {
                // missed status
                // $total -= $record->price < 0 ? ($record->price * -1) : $record->price;
                $total += 0;
            }
        }

        // echo $total;
        // echo $taxes;
        return $total + $taxes;
    }
}
