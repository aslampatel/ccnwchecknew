<?php

namespace App\Http\Controllers\Admin\v2\Jobs;

use App\Http\Controllers\Controller;
use App\Http\Requests\v2\History\ManageHistoryRequest;
use App\Models\Address;
use App\Models\Job;
use App\Models\Revision;

use Yajra\DataTables\Facades\DataTables;

class HistoryController extends Controller
{

    public function index(ManageHistoryRequest $request, Job $job)
    {
        $revisions = Revision::where(function ($q) use ($job) {
            $q->where('revisionable_id', $job->id)->where('revisionable_type', Job::class);
        })
            ->orWhere(function ($q) use ($job) {
                $q->where('revisionable_type', Address::class)
                    ->where('revisionable_id', $job->address_id);
            })
            ->with(['user'])
            ->orderBy('created_at', 'desc');

        return DataTables::of($revisions)->toJson();
    }
}
