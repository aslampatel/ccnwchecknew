<?php

namespace App\Http\ViewComposers;

use App\Http\Services\JobTypesService;
use Illuminate\View\View;
use App\Models\JobType;

class JobTypesComposer
{
    /**
     * Store an instance of the JobTypesService
     *
     * @var App\Http\Services\JobTypesService
     */
    private $jobTypeService;
    private $jobTypes;
    /**
     * Create a new view composer instance.
     *
     * @param  Illuminate\Http\Request $request
     * @param  App\Http\Services\JobTypesService
     * @return void
     */
    public function __construct(JobTypesService $JobTypesService)
    {
        $this->jobTypesService = $JobTypesService;
        $this->jobTypes = collect();
    }

    /**
     * Bind data to the view
     *
     * @param View $view
     * @return void
     */
    public function compose(View $view)
    {
        if (request()->job) {
            $this->jobTypes = JobType::where('company_id', request()->job->company_id)->get();
        } elseif (JobType::where('company_id',  \Auth::user()->companyChoice->company_id)->count()) {
            $this->jobTypes = JobType::where('company_id',  \Auth::user()->companyChoice->company_id)->get();
        } else {
            $jobType = new JobType;
            $jobType->job_type_name = 'Inside';
            $jobType->company_id = \Auth::user()->companyChoice->company_id;
            $jobType->save();

            $this->jobTypes->push($jobType);

            $jobType2 = new JobType;
            $jobType2->job_type_name = 'Onside';
            $jobType2->company_id = \Auth::user()->companyChoice->company_id;
            $jobType->save();

            $this->jobTypes->push($jobType2);
        }
        $view->with('types', $this->jobTypes);
    }
}
