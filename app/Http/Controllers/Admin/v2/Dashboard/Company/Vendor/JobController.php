<?php

namespace App\Http\Controllers\Admin\v2\Dashboard\Company\Vendor;

use App\Http\Controllers\Controller;
use App\Http\Requests\v2\Dashboard\Company\Vendor\Job\ManageJobRequest;
use App\Models\Company;
use App\Models\FrequencyRuleJob;
use App\Models\Record;
use Carbon\Carbon;
use Yajra\DataTables\Facades\DataTables;

class JobController extends Controller
{
    public function index(ManageJobRequest $request, Company $company)
    {
        $query = Record::where('status', Record::COMPLETE)
            ->where('vendor_id', auth()->user()->vendor->id)
            ->whereDate('due_date', '>=', Carbon::today()->startOfMonth()->format('Y-m-d'))
            ->whereDate('due_date', '<=', Carbon::today()->endOfMonth()->format('Y-m-d'))
            ->whereHas('job', function ($q) use ($company) {
                $q->where('company_id', $company->id);
            })
            ->with(['job.address', 'job.frequencyRules' => function ($q) {
                $q->where('is_active', FrequencyRuleJob::ACTIVATED)
                    ->orderBy('effective_from', 'DESC');
            }])
            ->orderBy('due_date', 'DESC');

        return DataTables::of($query)
            ->toJson();
    }
}
