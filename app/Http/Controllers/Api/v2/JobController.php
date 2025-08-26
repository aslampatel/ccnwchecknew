<?php

namespace App\Http\Controllers\Api\v2;

use App\Captya\Transformers\JobTransformer;
use App\Http\Controllers\Api\ApiController;
use App\Models\Job;
use App\Models\Record;
use Illuminate\Http\Request;

class JobController extends ApiController
{
    public function __construct(JobTransformer $transformer)
    {
        $this->middleware('auth:api');
        $this->transformer = $transformer;
    }


    public function show(Request $request, Job $job)
    {
        $job->load(['records' => function ($q) {
            $q->where('status', Record::UPCOMING)->latest()->limit(1);
        }]);

        return $job;
    }
}
