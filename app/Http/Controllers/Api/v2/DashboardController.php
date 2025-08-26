<?php

namespace App\Http\Controllers\Api\v2;

use App\Http\Controllers\Api\ApiController;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\v2\Dashboard\ManageDashboardRequest;
use App\Models\Record;
use Carbon\Carbon;

class DashboardController extends ApiController
{

    public function __construct()
    {
        $this->middleware('auth:api');
    }


    public function index(ManageDashboardRequest $request)
    {
        $user =  auth()->user();
        $firstDay = Carbon::today()->startOfMonth();
        $lastDay = Carbon::today()->endOfMonth();

        $recordsCount =  Record::where('vendor_id', $user->vendor->id)
            ->whereDate('due_date', '>=', $firstDay->copy()->format('Y-m-d'))
            ->whereDate('due_date', '<=', $lastDay->copy()->format('Y-m-d'))
            ->whereNotIn('status', [Record::COMPLETE, Record::MISSED, Record::UPLOADED])
            ->count();

        $completedCount =  Record::where('vendor_id', $user->vendor->id)
            ->whereDate('due_date', '>=', $firstDay->copy()->format('Y-m-d'))
            ->whereDate('due_date', '<=', $lastDay->copy()->format('Y-m-d'))
            ->whereIn('status', [Record::COMPLETE, Record::UPLOADED])
            ->count();

        $missedCount = Record::where('vendor_id', $user->vendor->id)
            ->whereDate('due_date', '>=', $firstDay->copy()->format('Y-m-d'))
            ->whereDate('due_date', '<=', $lastDay->copy()->format('Y-m-d'))
            ->whereIn('status', [Record::MISSED])
            ->count();

        return response()->json([
            'date' => $firstDay->copy()->format('Y-m-d'),
            'uncompleted_count' => $recordsCount,
            'completed_count' => $completedCount,
            'missed_count' => $missedCount
        ], 201);
    }
}
