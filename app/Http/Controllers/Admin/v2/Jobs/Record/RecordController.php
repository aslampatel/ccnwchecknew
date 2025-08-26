<?php

namespace App\Http\Controllers\Admin\v2\Jobs\Record;

use App\Http\Controllers\Controller;
use App\Models\Job;
use Request;
use Yajra\DataTables\Facades\DataTables;

class RecordController extends Controller
{

    public function index(Request $request, Job $job)
    {
        return DataTables::of($job->records()->orderBy('due_date', 'desc')->with([
            'vendor.user',
            'job',
            'recordQueues' => function ($q) {
                $q->latest();
            }
        ]))
            ->addColumn('is_upcoming', function ($record) {
                return $record->is_upcoming;
            })
            ->addColumn('is_overdue', function ($record) {
                return $record->is_overdue;
            })
            ->addColumn('is_new', function ($record) {
                return $record->is_new;
            })
            ->addColumn('is_complete', function ($record) {
                return $record->is_complete;
            })
            ->addColumn('is_accepted', function ($record) {
                return $record->is_accepted;
            })
            ->toJson();
    }
}
