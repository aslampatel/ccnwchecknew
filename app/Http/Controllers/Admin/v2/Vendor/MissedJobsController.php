<?php

namespace App\Http\Controllers\Admin\v2\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Job;
use App\Models\MissedJob;
use App\Models\Record;
use App\Models\Vendor;
use App\Services\MissedJobs\Modules\MakeCsv;
use App\Services\MissedJobs\Modules\MakeCsvRows;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use Carbon\Carbon;

class MissedJobsController extends Controller
{
    //

    public function __construct()
    {
    }

    public function index(Request $request, Vendor $vendor)
    {
        $missedJobs = MissedJob::whereHas('job', function ($q) use ($vendor) {
            $q->where('vendor_id', $vendor->id)
                ->where('status', Job::ACTIVE)                
                ->whereHas('records', function ($q1) {
                    $q1->where('status', Record::MISSED)
                        ->where('due_date', '>=', Carbon::today()->subMonth()->startOfMonth());
                });
        })->where('created_at','>=', Carbon::today()->subMonth()->startOfMonth())
        ->with(['record', 'job.round']);
       
        return DataTables::of($missedJobs)
            ->toJson();
    }


    public function downloadCsv(Request $request, Vendor $vendor)
    {

        $makeCsvRows = new MakeCsvRows($vendor);
        $rows = $makeCsvRows->makeRows();

        $filename = uniqid('missed_job_csv_');
        $makeCsv = new MakeCsv($rows, $filename);

        $makeCsv->makeCsv();
        return response()->download(storage_path("missed_jobs/{$filename}.xlsx"));
    }
}
