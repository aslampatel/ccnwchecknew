<?php

namespace App\Services\Forecast\Spreadsheet;

use App\Models\FrequencyRuleJob;
use App\Models\Job;
use App\Models\MonthlyJobOccurance;
use App\Models\Record;
use App\Models\Vendor;
use App\Services\Forecast\Spreadsheet\Rows\ForecastRowService;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Facades\Excel;

class ExportForecastService
{
    protected $vendor;
    private $periodDate;

    private $headers = [
        'Vendor',
        'Job ID',
        'Job',
        'Is Job Deleted',
        'Job Status',
        'Type',
        'Current Job Price',
        'Use Job Fixed Price',
        'Fixed Price',
        'isGST',
        'GST Rate',
        'Frequency Rule',
        'Prediction Date',
        'Created Job Counts until End of Month',
        'Predicted Job Counts from Prediction Date until End of Month',
        'Vendor Charge Rate',
        'Vendor Charge Rate Plus',
        'Estimated Price'
    ];


    public function __construct(Vendor $vendor, Carbon $periodDate)
    {
        $this->vendor = $vendor;
        $this->periodDate = $periodDate;
    }


    private function getActiveMJOs()
    {
        $jobs = Job::isNotCreditNote()
        ->where('vendor_id', $this->vendor->id)
        ->where(function($q){
            $q->orwhereNull('last_service_date')
            ->orwhereDate('last_service_date','>=', Carbon::today());
        })
        ->where('status', '=', 'active')
        ->get();
            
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
                ->where('jobs.status', '=', 'active')
                    ->orWhereNull('jobs.is_credit_note');
            })            
            ->select('jobs.*')
            ->pluck('id');
        
        
        $jobs = Job::whereIn('id', $jobIds)
        ->whereIn('status', ['active', 'paused'])        
        ->get();        

        return $jobs;
    }


    public function getDeletedJobs()
    {
        $jobs = Job::withTrashed()
            ->isNotCreditNote()
            ->where('vendor_id', $this->vendor->id)
            ->whereNotNull('deleted_at')
            ->where('jobs.status', '=', 'active')
            ->where(function($q){
                $q->orwhereNull('last_service_date')
                ->orwhereDate('last_service_date','>=', Carbon::today());
            })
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

        // add support for re-assigned job
        $primaryRows = $rows->constructCoverRows($this->coverMoreJobs(), $primaryRows);

        $periodText = $this->periodDate->copy()->format('F_Y');
        return Excel::create("Vendor_Forecast_{$this->vendor->id}_Period_{$periodText}", function ($excel) use ($primaryRows) {
            $excel->sheet('Sheet 1', function ($sheet)  use ($primaryRows) {
                $sheet->fromArray($primaryRows->all(), null, 'A1', true, false);
            });
        });
    }
}
