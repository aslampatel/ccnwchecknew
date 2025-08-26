<?php

namespace App\Http\Controllers\Admin\v2\Jobs;

use App\Http\Controllers\Controller;
use App\Models\PausedJob;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Http\Request;

class PausedJobsController extends Controller
{
    /**
     * PausedJobsController constructor.
     *
     */
    public function __construct()
    {
        
    }

    /**
     * Display a listing of paused jobs.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $pausedJobs = PausedJob::with(['job','user'])->orderBy('created_at', 'desc');
        return DataTables::of($pausedJobs)->toJson();
    }


}
