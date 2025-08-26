<?php

namespace App\Services\VendorSchedule;

use App\Models\JobDate;
use App\Models\Vendor;
use App\Services\Job\TranslateRuleService;
use Carbon\Carbon;
use Maatwebsite\Excel\Facades\Excel;

class ExportVendorScheduleService
{
    private $vendor;
    private $periodDate;

    private $headers = [
        'Vendor',
        'Job ID',
        'Job',
        'Job Status',
        'Type',
        'Frequency Rule',
        'Date',
    ];

    public function __construct(Vendor $vendor)
    {
        $this->vendor = $vendor;
        $this->periodDate = Carbon::today()->firstOfMonth();
    }

    public function export(): string
    {
        // 
        $primaryRows = collect();
        $primaryRows->push($this->headers);

        $jobDates = JobDate::where('vendor_id', $this->vendor->id)
            ->whereDate('date', '>=', $this->periodDate->copy()->firstOfMonth()->format('Y-m-d'))
            ->whereDate('date', '<=', $this->periodDate->copy()->endOfMonth()->format('Y-m-d'))
            ->get();

        $primaryRows = self::constructRows($this->vendor, $jobDates, $primaryRows);

        $periodText = $this->periodDate->copy()->format('F_Y');

        $filename = "Vendor_Schedule_Dates_{$this->vendor->id}_Period_{$periodText}";
        Excel::create($filename, function ($excel) use ($primaryRows) {
            $excel->sheet('Sheet 1', function ($sheet)  use ($primaryRows) {
                $sheet->fromArray($primaryRows->all(), null, 'A1', true, false);
            });
        })
            ->store('csv', storage_path('vendor_schedules'));

        return "{$filename}.csv";
    }


    private static function constructRows(Vendor $vendor, $jobDates, $primaryRows)
    {
        foreach ($jobDates as $jobDate) {
            $rule = $jobDate->frequencyRule;

            $row = [];
            $row[] = $vendor->vendor_name;
            $row[] = $jobDate->job_id;
            $row[] = $jobDate->job->name;
            $row[] = $jobDate->job->status;
            $row[] = strpos(strtolower(trim($jobDate->job->type)), 'outside') !== false ? 'Exterior' : 'Interior'; // type.
            $row[] = $rule ? (new TranslateRuleService())->getText($rule, $jobDate->job) : 'N/A';
            $row[] = Carbon::parse($jobDate->date)->format('d/m/Y');


            $primaryRows->push($row);
        }

        return $primaryRows;
    }
}
