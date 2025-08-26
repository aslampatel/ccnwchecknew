<?php

namespace App\Http\Controllers\Admin\v2\Company;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\Record;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class SafetyController extends Controller
{
    public function index(Request $request, Company $company)
    {
        $safetyRecords = Record::whereNotNull('issues')
            ->whereHas('job', function ($q) use ($company) {
                $q->where('company_id', $company->id);
            })
            ->with('job.address');

        return DataTables::of($safetyRecords)->toJson();
    }


    public function show(Request $request, Company $company, Record $safety)
    {
        return $safety->load('job.address');
    }
}
