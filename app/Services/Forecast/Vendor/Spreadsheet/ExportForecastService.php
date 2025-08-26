<?php

namespace App\Services\Forecast\Vendor\Spreadsheet;

use App\Models\FrequencyRuleJob;
use App\Models\Job;
use App\Models\MonthlyJobOccurance;
use App\Models\Record;
use App\Models\Vendor;
use App\Services\Forecast\Vendor\Spreadsheet\Rows\ForecastRowService;
use Carbon\Carbon;
use Maatwebsite\Excel\Facades\Excel;

class ExportForecastService
{
    protected $vendor;
    private $periodDate;

    private $headers = [
        'Vendor',
        'Job ID',
        'Job',
        'Job Status',
        'Type',
        'Frequency',
        // 'Prediction Date',
        'Created Job Counts until End of Month',
        'Predicted Job Counts from Prediction Date until End of Month',
        // 'Estimated Price'
    ];


    public function __construct(Vendor $vendor, Carbon $periodDate)
    {
        $this->vendor = $vendor;
        $this->periodDate = $periodDate;
    }


    private function getActiveMJOs()
    {
        $jobs = Job::isNotCreditNote()->where('vendor_id', $this->vendor->id)->where('status','!=','Cancelled')->get();

        return $jobs;
    }


    public function coverMoreJobs()
    {
        $nonDeletedJobIds = $this->getActiveMJOs()->pluck('id');
        $deletedJobIds = $this->getDeletedJobs()->pluck('id');
        $primaryJobIds = $nonDeletedJobIds->merge($deletedJobIds);

        $jobIds = Record::leftJoin('jobs', 'jobs.id', '=', 'records.job_id')
            ->whereNull('records.deleted_at')
            ->where('records.vendor_id', $this->vendor->id)
            ->whereDate('records.due_date', '>=', $this->periodDate->copy()->startOfMonth()->format('Y-m-d'))
            ->whereDate('records.due_date', '<=', $this->periodDate->copy()->endOfMonth()->format('Y-m-d'))
            ->whereNotIn('records.job_id', $primaryJobIds)
            ->where(function ($q) {
                $q->where('jobs.is_credit_note', false)
                    ->where('jobs.status','!=','Cancelled')
                    ->orWhereNull('jobs.is_credit_note');
            })
            ->select('jobs.*')
            ->pluck('id');

        $jobs = Job::whereIn('id', $jobIds)->get();

        return $jobs;
    }


    public function getDeletedJobs()
    {
        $jobs = Job::withTrashed()
            ->isNotCreditNote()
            ->where('vendor_id', $this->vendor->id)
            ->where('status','!=','Cancelled')
            ->whereNotNull('deleted_at')
            ->get();

        return $jobs;
    }


    public function export()
    {
        $primaryRows = collect();
        $primaryRows->push($this->headers);

        $rows = new ForecastRowService($this->vendor, $this->periodDate->copy());

        $primaryRows = $rows->constructRows($this->getActiveMJOs(), $primaryRows);

        $primaryRows = $rows->constructDeletedRow($this->getDeletedJobs(), $primaryRows);

        $primaryRows = $rows->constructCoverRows($this->coverMoreJobs(), $primaryRows);

        $periodText = $this->periodDate->copy()->format('F_Y');
        return Excel::create("Vendor_Forecast_{$this->vendor->id}_Period_{$periodText}", function ($excel) use ($primaryRows) {
            $excel->sheet('Sheet 1', function ($sheet)  use ($primaryRows) {
                $sheet->fromArray($primaryRows->all(), null, 'A1', true, false);
            });
        });
    }
}
