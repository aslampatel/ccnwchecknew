<?php


namespace App\Http\Controllers\Admin\v2\Dashboard\Company\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\v2\Dashboard\Company\Admin\Job\ManageJobRequest;
use App\Models\Company;
use App\Models\Record;
use Yajra\DataTables\Facades\DataTables;

class ProblemRecordController extends Controller
{

    public function index(ManageJobRequest $request, Company $company)
    {
        $problemRecords = Record::where('complaint_status', 'raised')
            ->orWhereHas('review', function ($q) {
                $q->where('rating', '<=', 3);
            })
            ->with(['job.address', 'job.activeRule', 'job.round']);

        return DataTables::of($problemRecords)->toJson();
    }
}
