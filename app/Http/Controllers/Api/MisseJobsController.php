<?php

namespace App\Http\Controllers\Api;

use Auth;
use App\Models\Job;
use App\Models\Record;
use App\Captya\Paginate\Paginate;
use App\Captya\Filters\JobFilter;
use Illuminate\Support\Facades\Input;
use App\Captya\Transformers\MisedJobTransformer;
use App\Http\Requests\JobRequests\UpdateRound;
use App\Http\Requests\JobRequests\CreateRound;
use App\Models\FrequencyRuleJob;
use App\Services\Job\TranslateRuleService;
use Illuminate\Http\Request;
use Carbon\Carbon;

class MisseJobsController extends ApiController
{
    /**
     * JobsController constructor.
     *
     * @param MisedJobTransformer $transformer
     */
    public function __construct(MisedJobTransformer $transformer)
    {
        // Store an instance of the RoundTransformer
        $this->transformer = $transformer;

        $this->middleware('auth:api');
    }

    /**
     * Display a listing of the rounds.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(JobFilter $filter)
    {

        // Filter the jobs
        $firstDay = Carbon::today()->startOfMonth();
        $lastDay  = Carbon::today()->endOfMonth();
        $exceptJobIds = Job::filter($filter)
            ->where('status', Job::ACTIVE)
            ->whereHas('frequencyRules', function ($q1) {
                $q1->where('is_one_time', true)
                    ->where('frequency_rule_job.is_active', FrequencyRuleJob::ACTIVATED);
            })->whereDoesntHave('records', function ($q) {
                $q->where('status', Record::UPCOMING);
            })->pluck('id');

        $builder = Job::filter($filter)
            ->where('status', '=', 'active')
            ->isNotCreditNote() // filter credit note
            // ->whereNotIn('id', $exceptJobIds);
            ->whereHas('records',function($q) use($firstDay,$lastDay){
                $q->where('status','missed')->whereDate('due_date', '>=', $firstDay->copy()->format('Y-m-d'))
                ->whereDate('due_date', '<=', $lastDay->copy()->format('Y-m-d'));
            });


        if (auth()->user()->hasRole(['vendor'])) {
            // if the user has role vendor

            $builder = $builder->where('vendor_id', auth()->user()->vendor->id);
        } elseif (auth()->user()->hasRole(['subcontractor'])) {
            // subcontractor
            if (auth()->user()->subcontractor && auth()->user()->subcontractor->vendor) {
                $builder = $builder->where('vendor_id', auth()->user()->subcontractor->vendor->id);
            }
        }

        // Get the embeds query parameter and split by commas
        $includes = explode(',', Input::get('include', ''));

        // Relationships to be embedded
        $embeds = $this->transformer->getEmbeds($includes);

        // Load relations, if any
        $builder = $builder->loadRelations($embeds);

        // Instantiate a new Paginate object
        $rounds = new Paginate($builder);

        // Return the paginated response
        return $this->respondWithPagination($rounds);
    }

    /**
     * Display a listing of the rounds.
     *
     * @return \Illuminate\Http\Response
     */
    public function missed_job(JobFilter $filter)
    {
    
        // Filter the jobs
        // echo Auth::user()->id;die;
        $firstDay = Carbon::today()->startOfMonth();
        $lastDay  = Carbon::today()->endOfMonth();
        $exceptJobIds = Job::filter($filter)
            ->where('status', Job::ACTIVE)
            ->whereHas('frequencyRules', function ($q1) {
                $q1->where('is_one_time', true)
                    ->where('frequency_rule_job.is_active', FrequencyRuleJob::ACTIVATED);
            })->whereDoesntHave('records', function ($q) {
                $q->where('status', Record::UPCOMING);
            })->pluck('id');

        $builder = Job::filter($filter)
        ->with(['records'=>function($q) use($firstDay,$lastDay){
            $q->where('status','missed')->whereDate('due_date', '>=', $firstDay->copy()->format('Y-m-d'))
            ->whereDate('due_date', '<=', $lastDay->copy()->format('Y-m-d'));
        }])
        ->whereHas('records',function($q) use($firstDay,$lastDay){
                $q->where('status','missed')->whereDate('due_date', '>=', $firstDay->copy()->format('Y-m-d'))
                ->whereDate('due_date', '<=', $lastDay->copy()->format('Y-m-d'));
            })
            ->with(['frequencyRules'])
            ->where('status', '=', 'active')
            ->isNotCreditNote(); // filter credit note
            // ->with(['records'=>function($q){
            //     $q->where('status','missed');
            // }]);
            // ->whereNotIn('id', $exceptJobIds);

        if (auth()->user()->hasRole(['vendor'])) {
            // if the user has role vendor
            $builder = $builder->where('vendor_id', auth()->user()->vendor->id);
        } elseif (auth()->user()->hasRole(['subcontractor'])) {
            // subcontractor
            if (auth()->user()->subcontractor && auth()->user()->subcontractor->vendor) {
                $builder = $builder->where('vendor_id', auth()->user()->subcontractor->vendor->id);
            }
        }

        // Get the embeds query parameter and split by commas
        $includes = explode(',', Input::get('include', ''));

        // Relationships to be embedded
        $embeds = $this->transformer->getEmbeds($includes);

        // Load relations, if any
        // $builder = $builder->MissedLoadRelations($embeds);
        // $builder = $builder;
        // Instantiate a new Paginate object
        // $rounds = new Paginate($builder);
        $rounds = $builder->get();

        // Return the paginated response
        return $this->respond(['job' => $rounds, "jobsCount"=> count($rounds)]);
        // return $this->respondWithPagination($rounds);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(Job $job)
    {
        $job->rule = $job->activeRule->map(function ($rule) use ($job) {
            $rule->rule_string = (new TranslateRuleService)->getText($rule, $job);
            return $rule;
        });

        $job->load('records');

        // set upload_at to use latest taken_at
        $job->records = $job->records->map(function ($record) {
            $record->upload_at = $record->getLatestTakenAtAttribute();
        });

        return $this->respond(['job' => $job]);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function showRecords(Request $request, Job $job)
    {
        $filter = $request->get('filter');
        if (isset($filter)) {
            $records = Record::where('job_id', $job->id)->whereIn('status', explode(',', $filter));
        } else {
            $records = $job->records();
        }

        if (auth()->user()->hasRole(['vendor'])) {
            // if the user has role vendor
            $records = $records->where('vendor_id', auth()->user()->vendor->id);
        } elseif (auth()->user()->hasRole(['subcontractor'])) {
            // subcontractor
            if (auth()->user()->subcontractor && auth()->user()->subcontractor->vendor) {
                $records = $records->where('vendor_id', auth()->user()->subcontractor->vendor->id);
            }
        }

        $records = $records->get();

        foreach ($records as $record) {
            $record->review;
            if (isset($record->vendor->user)) $record->vendor_name = $record->vendor->user->full_name();
            unset($record->vendor);

            // update the upload_at value to last taken_at
            $record->upload_at = $record->getLatestTakenAtAttribute();
        }

        return $this->respond(['records' => $records]);
    }


    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function sortUpdate(Request $request)
    {
        $input = $request->all();
        $jobIds = explode(',', $input['job_ids']);

        if (isset($input['vendor_sort_ids'])) {
            $sortIds = explode(',', $input['vendor_sort_ids']);
            foreach ($jobIds as $index => $jobId) {
                Job::where('id', $jobId)->update(['vendor_sort_id' => $sortIds[$index]]);
            }
        }

        if (isset($input['subcontractor_sort_ids'])) {
            $sortIds = explode(',', $input['subcontractor_sort_ids']);
            foreach ($jobIds as $index => $jobId) {
                Job::where('id', $jobId)->update(['subcontractor_sort_id' => $sortIds[$index]]);
            }
        }

        return $this->respondSuccess();
    }
}
