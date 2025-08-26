<?php

namespace App\Services\MCR\v2;

use App\Models\ChargeRate;
use App\Models\FrequencyRuleJob;
use App\Models\Record;
use App\Models\Vendor;
use App\Services\Job\TranslateRuleService;
use Carbon\Carbon;
use DB;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Facades\Excel;

class ExcelMCRService
{
    private $vendor;
    private $periodDate;

    private $headers = [
        'Round',
        'Job ID & Name',
        'Frequency',
        'Type/Notes',
        'Record ID',
        'Dates Scheduled',
        'Date Completed'
    ];

    public function __construct(Vendor $vendor, $periodDate)
    {
        $this->vendor = $vendor;
        $this->periodDate =  $periodDate;
    }


    public function getRecords(): Collection
    {
        $records = Record::where('records.vendor_id', $this->vendor->id)
            ->whereIn('records.status', ['complete', 'uploaded', 'missed'])
            ->whereDate('records.due_date', '>=', (new Carbon($this->periodDate))->startOfMonth())
            ->whereDate('records.due_date', '<', (new Carbon($this->periodDate))->addMonth(1)->startOfMonth())
            ->leftJoin('jobs', 'jobs.id', '=', 'records.job_id')
            ->orderBy('jobs.name', 'asc')
            ->orderBy('jobs.type', 'desc')
            ->orderBy('records.due_date', 'desc')
            ->select('*', DB::raw('records.price as record_price'),  DB::raw('records.status as record_status'))
            ->get();

        return $records;
    }


    public function getCsv()
    {
        $primaryRows = collect();
        $primaryRows->push($this->headers);

        $vendorChargeRate = ChargeRate::where('vendor_id', $this->vendor->id)->whereDate('start_date', (new Carbon($this->periodDate))->startOfMonth())->first();
        $rate = !$this->vendor->use_fixed_rate ? ($vendorChargeRate ? $vendorChargeRate->rate : 95) : $this->vendor->fixed_rate;

        $tax  = $this->vendor->company->tax / 100;
        $allRate = $rate + ($vendorChargeRate ? $vendorChargeRate->rate_plus : 0);

        // init
        $subTotal = 0;
        $taxes = 0;

        $records = $this->getRecords();


        /**
         * TODO: need to integrate job fixed prices
         */
        foreach ($records as $record) {
            $rule = $record->job->frequencyRules()->wherePivot('is_active', FrequencyRuleJob::ACTIVATED)->first();

            $row = [];
            $row[] = $record->job->round->name;
            $row[] = "{$record->job->id} - {$record->job->name}";
            $row[] = $rule ? (new TranslateRuleService())->getText($rule, $record->job) : '';
            $row[] = strpos(strtolower(trim($record->job->type)), 'outside') !== false ? 'Exterior' : 'Interior';
            $row[] = $record->id;
            $row[] = (new Carbon($record->due_date))->format('d/m/Y');
            $row[] = (new Carbon($record->date_complete))->format('d/m/Y');

            $primaryRows->push($row);

            if ($record->record_status == 'missed') {
                $subTotal += 0;
                // if ($record->job->use_fixed_price) {
                //     // using fixed price
                //     $subTotal -= $record->job->fixed_price < 0 ? ($record->job->fixed_price * -1) : $record->job->fixed_price;
                // } else {
                //     $subTotal -= $record->record_price < 0 ? ($record->record_price * -1) :  $record->record_price;
                // }
            } else {
                if ($record->job->use_fixed_price) {
                    $taxes += $record->job->fixed_price * ($this->vendor->gst ? $tax : 0);
                    $subTotal += $record->job->fixed_price;
                } else {
                    // value added tax
                    $ratePrice = $record->record_price * ($allRate  / 100);
                    $taxes += $ratePrice * ($this->vendor->gst ? $tax : 0);
                    $subTotal += $ratePrice;
                }
            }
        }

        // blanks
        $primaryRows->push([]);
        $primaryRows->push([]);

        $primaryRows->push([
            '', '', '', '', 'Subtotal', number_format($subTotal, 2)
        ]);

        $primaryRows->push([
            '', '', '', '', 'Total', number_format($subTotal + $taxes, 2)
        ]);

        $periodText = (new Carbon($this->periodDate))->format('F_Y');
        return Excel::create("Vendor_ChargeRate_{$this->vendor->id}_Period_{$periodText}", function ($excel) use ($primaryRows) {
            $excel->sheet('Sheet 1', function ($sheet)  use ($primaryRows) {
                $sheet->fromArray($primaryRows->all(), null, 'A1', false, false);
            });
        });
    }
}
