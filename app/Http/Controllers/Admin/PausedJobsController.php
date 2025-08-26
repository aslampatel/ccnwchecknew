<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class PausedJobsController extends Controller
{
    /**
     * Display a listing of the Paused Jobs.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('admin.paused_jobs.index');
    }

}
