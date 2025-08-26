<?php

namespace App\Services\MCR\v2;

use App\Models\ChargeRate;
use App\Models\FrequencyRuleJob;
use App\Models\Record;
use App\Models\Vendor;
use App\Services\Job\TranslateRuleService;
use App\Services\MCR\Utils\PhotoQueryService;
use Carbon\Carbon;
use DB;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Facades\Excel;

class AdminExcelMCRService
{

    private $vendor;
    private $periodDate;

    private $headers = [
        'Round',
        'Job ID & Name',
        'Job Type',
        'Frequency',
        'Type/Notes',
        'Record ID',
        'Dates Scheduled',
        'Date Completed',
        'Actual Date of Photo',
        'Customer Price',
        'Vendor Rate Type',
        'Vendor Charge Rate',
        'Vendor Rate Plus',
        'Job Fixed Price',
        'exGST',
        'GST',
        'Vendor Rate',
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
            ->orderBy('records.due_date', 'asc')
            ->select('*', DB::raw('records.price as record_price'), DB::raw('records.status as record_status'), DB::raw('records.id as record_id'))
            ->get();

        return $records;
    }


    private static function findPhoto($record, Collection $photoUploads)
    {
        $photoUpload = $photoUploads->first(function ($value, $key) use ($record) {
            return $value->photoable_id == $record->record_id;
        });

        return $photoUpload ? Carbon::parse($photoUpload->max_taken_at)->format('d/m/Y') : null;
    }


    public function getCsv()
    {
        $primaryRows = collect();
        $primaryRows->push($this->headers);

        $vendorChargeRate = ChargeRate::where('vendor_id', $this->vendor->id)->whereDate('start_date', (new Carbon($this->periodDate))->startOfMonth())->first();
        $rate = !$this->vendor->use_fixed_rate ? ($vendorChargeRate ? $vendorChargeRate->rate : 95) : $this->vendor->fixed_rate;

        $tax  = $this->vendor->company->tax / 100;

        $allRate =  $rate + ($vendorChargeRate ? $vendorChargeRate->rate_plus : 0);

        // init
        $subTotal = 0;
        $taxes = 0;

        $records = $this->getRecords();

        $photoQueryService = new PhotoQueryService;
        $photos = $photoQueryService->getPhotos($records->pluck('record_id')->toArray());

        foreach ($records as $record) {
            $rule = $record->job->frequencyRules()->wherePivot('is_active', FrequencyRuleJob::ACTIVATED)->first();

            $row = [];
            $row[] = $record->job->round->name;
            $row[] = "{$record->job->id} - {$record->job->name}";
            $row[] = $record->job->type;
            $row[] = $rule ? (new TranslateRuleService())->getText($rule, $record->job) : '';
            $row[] = strpos(strtolower(trim($record->job->type)), 'outside') !== false ? 'Exterior' : 'Interior';
            $row[] = $record->record_id;
            $row[] = (new Carbon($record->due_date))->format('d/m/Y');
            $row[] = (new Carbon($record->date_complete))->format('d/m/Y');
            $row[] = self::findPhoto($record, $photos) ? self::findPhoto($record, $photos) : null;
            $row[] = $record->record_price;
            $row[] = $this->vendor->use_fixed_rate ? 'Fixed' : 'Variable';
            $row[] = $rate;
            $row[] = $vendorChargeRate ? $vendorChargeRate->rate_plus : 0;
            $row[] = $record->job->use_fixed_price ? 'YES' : 'NO';

            if ($record->record_status == 'missed') {
                $row[] = 0;
                $row[] = 0;
                $row[] = 0;
                $subTotal += 0;

                // if (!$record->job->use_fixed_price) {
                //     $localPrice = $record->record_price < 0 ? ($record->record_price * -1) : $record->record_price;
                //     // a case for not using fixed price
                //     $row[] = -1 * $localPrice;
                //     $row[] = 0;
                //     $row[] = -1 * $localPrice;

                //     $subTotal -= $localPrice;
                // } else {
                //     // a case for use fixed price
                //     $localPrice = $record->job->fixed_price < 0 ? ($record->job->fixed_price * -1) :  $record->job->fixed_price;
                //     $row[] = -1 * $localPrice;
                //     $row[] = 0;
                //     $row[] = -1 * $localPrice;

                //     $subTotal -= $localPrice;
                // }
            } else {
                if (!$record->job->use_fixed_price) {
                    // value added tax
                    // a case for not using fixed price
                    $ratePrice = $record->record_price * ($allRate / 100);
                } else {
                    // a case for using fixed price
                    $ratePrice = $record->job->fixed_price;
                }

                $taxing = $ratePrice * ($this->vendor->gst ? $tax : 0);

                $row[] = $ratePrice; // price include the charge rate %
                $row[] = $taxing;
                $row[] = $taxing + $ratePrice;


                $taxes += $taxing;
                $subTotal += $ratePrice;
            }
            $primaryRows->push($row);
        }

        // blanks
        $primaryRows->push([]);
        $primaryRows->push([]);

        $primaryRows->push([
            '', '', '', '', '', '', '', '', '', '', '', 'Subtotal', number_format($subTotal, 2)
        ]);

        $primaryRows->push([
            '', '', '', '', '', '', '', '', '', '', '', 'Total', number_format($subTotal + $taxes, 2)
        ]);

        $periodText = (new Carbon($this->periodDate))->format('F_Y');
        return Excel::create("Vendor_ChargeRate_{$this->vendor->id}_Period_{$periodText}", function ($excel) use ($primaryRows) {
            $excel->sheet('Sheet 1', function ($sheet)  use ($primaryRows) {
                $sheet->fromArray($primaryRows->all(), null, 'A1', false, false);
            });
        });
    }
}
