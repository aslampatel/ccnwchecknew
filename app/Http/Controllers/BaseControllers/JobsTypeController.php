<?php

namespace App\Http\Controllers\BaseControllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\JobType;

class JobsTypeController extends Controller
{

    public function show($companyId)
    {
        //we get the company ID from an AJAX request and use this to get a list of the job types for that specific companies.
        return JobType::where('company_id', $companyId )->get();
    }
    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
         // Create the job
        $jobType = JobType::create([
            'job_type_name' => $request->jobName,
            'company_id' => $request->companyId,
        ]);
        return response(200);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
        $job = JobType::findOrFail($id);
        $job->delete();
        return response(200);
    }
}
