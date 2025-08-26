<?php

namespace App\Http\Controllers\BaseControllers;

use App\Events\ActivatedJobNotify;
use App\Events\CancelledJobNotify;
use App\Events\JobFrequencyUpdatedNotify;
use Carbon\Carbon;
use App\Models\Job;
use App\Models\JobType;
use App\Models\JobCode;
use App\Models\Round;
use App\Models\Client;
use App\Models\Entity;
use App\Models\Address;
use App\Models\ClientUser;
use App\Models\Attachment;
use App\Models\Vendor;
use App\Models\Notification;
use App\Events\JobModified;
use App\Events\PausedJobNotify;
use Illuminate\Http\Request;
use App\Http\Traits\HasUpload;
use Illuminate\Support\Facades\DB;
use Venturecraft\Revisionable\Revision;
use App\Http\Requests\JobRequests\CreateJob;
use App\Http\Requests\JobRequests\UpdateJob;
use App\Http\Requests\JobRequests\AttachRule;
use App\Http\Requests\JobRequests\DetachRule;
use App\Http\Requests\JobRequests\UpdateRule;
use App\Http\Requests\AttachmentRequests\UploadFiles;
use App\Http\Requests\JobRequests\PausedJobRequest;
use App\Http\Requests\v1\Job\StoreJobRequest;
use App\Http\Requests\v1\Job\UpdateJobRequest;
use App\Http\Requests\v2\FrequencyRule\UpdateFrequencyRuleRequest;
use App\Jobs\CountJobInMonth;
use App\Jobs\CreatePastRecords;
use App\Jobs\RemoveUpcomingRecords;
use App\Models\FrequencyRule;
use App\Models\FrequencyRuleJob;
use App\Models\MonthlyJobOccurance;
use App\Models\PausedJob;
use App\Repositories\Backend\AddressRepository;
use App\Repositories\Backend\FrequencyRuleJobRepository;
use App\Repositories\Backend\JobRepository;
use App\Services\FrequencyRule\BlockerRecordQueue;
use App\Services\FrequencyRule\ResetDueDate;
use App\Services\Job\CreditNoteService;
use App\Services\Job\SimpleUpdateJobService;
use App\Services\Job\TranslateRuleService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Yajra\Datatables\Datatables;

abstract class JobsBaseController extends WebAppController
{
    use HasUpload;

    private $jobRepository;

    private $addressRepository;

    private $frequencyRuleJobRepository;

    /**
     * Create a new controller instance
     *
     * @return void
     */
    public function __construct(JobRepository $jobRepository, AddressRepository $addressRepository, FrequencyRuleJobRepository $frequencyRuleJobRepository)
    {
        // Call the WebAppController constructor
        parent::__construct();

        // Check if the user is authorised to create a client
        $this->middleware('can:modify,App\Models\Job')->only(['create', 'edit']);
        $this->jobRepository = $jobRepository;
        $this->addressRepository = $addressRepository;
        $this->frequencyRuleJobRepository = $frequencyRuleJobRepository;
    }

    /**
     * Display a listing of the Jobs.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        // NOTE: Can be cleaner...
        return view('admin.jobs.index');
    }


    public function indexData(Request $request)
    {
        if (Auth::user()->hasRole(['vendor'])) {

            // add the round -> subcon -> user
            $jobs = Auth::user()->vendor->jobs()
                ->where('status', 'active')
                ->with(['address', 'round.subcontractor.user', 'latestRecords', 'entity'])
                ->allowableTypes();
        } else if (Auth::user()->hasRole(['subcontractor'])) {

            // Subcontractors can only be assigned to rounds
            $subcontractor = Auth::user()->subcontractor;
            $jobs = Job::whereHas('round', function ($q) use ($subcontractor) {
                $q->where('subcontractor_id', $subcontractor->id);
            })
                ->where('status', 'active')
                ->with(['address', 'latestRecords', 'entity'])
                ->allowableTypes();
        } else if (Auth::user()->hasRole(['owner', 'admin', 'manager'])) {

            $jobs = Job::whereCompanyId(Auth::user()->companyChoice->company_id)
                ->with(['address', 'latestRecords', 'entity']);
        } else if (Auth::user()->hasRole(['client-admin'])) {
            // Nhi added Code
            $clientUsers = ClientUser::where('user_id', Auth::user()->id)->get();
            $entityIds = collect();

            foreach ($clientUsers as $clientUser) {
                $entities = $clientUser->client->entities;
                foreach ($entities as $entity) {
                    $entityIds->push($entity->id);
                }
            }
            $jobs = Job::whereIn('entity_id', $entityIds)->allowableTypes()->with(['address', 'latestRecords', 'entity']);
        }

        return Datatables::of($jobs)
            ->addColumn('active_rule', function ($jobs) {
                return $jobs->activeRule->map(function ($rule) use ($jobs) {
                    $translateRuleService = new TranslateRuleService;
                    return $translateRuleService->getText($rule, $jobs);
                })->implode(', ');
            })
            ->filter(function ($query) use ($request) {

                if ($request->has('status') && ! is_null($request->get('status')) && $request->get('status') != 'all' ) {
                    $query->where('status', $request->get('status'));
                }
                if ($request->has('search') && ! is_null($request->get('search'))) {
                    //
                    $keyword = $request->get('search');
                    // $query->whereRaw("name like ?", ["%{$keyword}%"]);
                    if ( is_numeric($keyword) ) {
                        $query->where('id','like','%'.$request->get('search').'%');
                    }
                    else{

                        $search_keyword = explode(" ",$keyword);
                        foreach ($search_keyword as $key => $search_val) {

                            if($key == 0){
                                $query->whereRaw("name like ?", ["%{$search_val}%"]);
                            }
                            else{
                                $query->whereRaw("name like ?", ["%{$search_val}%"]);
                            }
                        }  
                    }
                }
            })
            /* ->filterColumn('latest_records', function ($jobs, $keyword) {
                $jobs->whereHas('latestRecords', function ($query) use ($keyword) {
                    return $query->whereRaw("due_date like ?", ["%{$keyword}%"]);
                });
            })
            ->filterColumn('address.address_line_1', function ($jobs, $keyword) {
                $jobs->whereHas('address', function ($query) use ($keyword) {
                    return $query->whereRaw("address_line_1 like ?", ["%{$keyword}%"])
                        ->orWhereRaw("address_line_2 like ?", ["%{$keyword}%"]);
                });
            })
            ->filterColumn('active_rule', function ($jobs, $keyword) {
                return $jobs->whereHas('activeRule', function ($query) use ($keyword) {
                    return $query->whereRaw("frequency_rules.freq like ?", ["%{$keyword}%"])
                        ->orWhereRaw("frequency_rules.interval like ?", ["%{$keyword}%"]);
                });
            }) */
            ->toJson();
    }

    /**
     * Show the form for creating a new Job.
     *
     * @param  \App\Models\Client  $client
     * @param  \App\Models\Entity  $entity
     * @param  \App\Models\Round  $round
     * @return \Illuminate\Http\Response
     */
    public function create(Client $client, Entity $entity, Round $round)
    {
         $jobcode = JobCode::whereNull('deleted_at')->get();
        return view('admin.jobs.create', compact('client', 'entity', 'round','jobcode'));
    }

    /**
     * Store a newly created Job in storage.
     
     * @param  \App\Requests\v1\Job\StoreJobRequest $request
     * @param  \App\Models\Client  $client
     * @param  \App\Models\Entity  $entity
     * @param  \App\Models\Round  $round
     * @return \Illuminate\Http\Response
     */
    public function store(StoreJobRequest $request, Client $client, Entity $entity, Round $round)
    {
        // If a round id is not specified in the form input, then the job must be
        // being created from the round page
        if (request()->has('job.round_id')) $round = Round::find($request->input('job.round_id'));

        $typeCodes = $request->input("job.type_code");
        $rules = $request->input("rule.rule_id", []); // empty array as default

        // Create the job
        $firstJobId = null;

        // create address
        $address = $this->addressRepository->create($request->input('address'));

        // key is primary, secondary, and thirdly
        foreach ($typeCodes as $key => $typeCode) {
            $jobType = JobType::find($typeCode);

            $data = [
                'name'                  => $request->input('job.name'),
                'email'                 => $request->input('job.email'),
                'type'                  => $jobType ? $jobType->job_type_name : '',
                'job_type_id'           => $jobType ? $jobType->id : null,
                'job_code'              => $request->input('job.job_code'),
                'price'                 => $request->input('job.price'),
                'round_id'              => $request->input('job.round_id', $round->id ?? null),
                'store_code'            => $request->input('job.store_code'),
                'entity_id'             => $request->input('job.entity_id', $entity->id),
                'vendor_id'             => $request->input('job.vendor_id', $round->vendor_id),
                'first_service_date'    => $request->input('job.first_service_date'),
                'last_service_date'     => $request->input('job.last_service_date'),
                'auto_complete'         => $request->input('job.auto_complete', false),
                'is_credit_note'        => $request->input('job.is_credit_note'),
                'company_id'            => $request->user()->companyChoice->company_id,
                'address_id'            => $address->id,
                'sale_rep1_id'          => request('job.sale_rep1_id'),
                'sale_rep2_id'          => request('job.sale_rep2_id'),
                'sale_rep1_percentage'  => request('job.sale_rep1_percentage'),
                'sale_rep2_percentage'  => request('job.sale_rep2_percentage'),
                'use_fixed_price'       => request('job.use_fixed_price', false),
                'fixed_price'           => request('job.fixed_price')
            ];

            $job = $this->jobRepository->create($data, $round, $entity);

            // Attach a rule to the job
            if (!empty($rules[$key]))
                $job->frequencyRules()->attach($rules[$key], [
                    'effective_from' => $request->input('rule.effective_from'),
                    'is_active' => FrequencyRuleJob::ACTIVATED
                ]);

            if (!$firstJobId) $firstJobId = $job->id;

            // Dispatch the job event to create the next record
            event(new JobModified($job));

            // Create the notification
            if (isset($job->vendor_id) && env('APP_ENV') == 'production') {
                $notification = Notification::create([
                    'recipient_id' => Vendor::find($job->vendor_id)->user_id,
                    'message' => 'Job created - ' . $job->name,
                    'notification_type_id' => 5, // 5 = new job, 4 = new round
                    'ref_id' => $job->id // I forgot. lol
                ]);
                $notification->notify();
            }

            // if (!$job->is_credit_note) dispatch((new CountJobInMonth($job->vendor, $job))->onConnection('redis'));
        }

        return redirect()
            ->route(
                $this->getFullRouteName('show'),
                $request->route()->parameters() + ['job' => $firstJobId]
            )
            ->with('success', trans('messages.jobs.created'));
    }

    /**
     * Display the specified Job.
     *
     * @param  \App\Models\Client  $client
     * @param  \App\Models\Entity  $entity
     * @param  \App\Models\Round  $round
     * @param  \App\Models\Job  $job
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request, Client $client, Entity $entity, Round $round, Job $job)
    {
        // Load all the job relationships that are needed in the view
        $job = $job->load(
            'frequencyRules',
            'activeRule',
            'nextApplicableRule',
            'round',
            'entity'
        )
            ->load(['records' => function ($query) {
                $query->orderBy('due_date', 'desc');
            }]);
            $jobcode = JobCode::whereNull('deleted_at')->get();
        return view('admin.jobs.show', compact('client', 'entity', 'round', 'job','jobcode'));
    }

    /**
     * Show the form for editing the specified Job.
     *
     * @param  \App\Models\Client  $client
     * @param  \App\Models\Entity  $entity
     * @param  \App\Models\Round  $round
     * @param  \App\Models\Job  $job
     * @return \Illuminate\Http\Response
     */
    public function edit(Request $request, Client $client, Entity $entity, Round $round, Job $job)
    {
       

        // Load all the job relationships that are needed in the view
        $job = $job->load('frequencyRules', 'round', 'entity', 'address');
        $jobcode = JobCode::whereNull('deleted_at')->get();
        return view('admin.jobs.edit', compact('client', 'entity', 'job', 'round','jobcode'));
    }

    /**
     * Update the specified Job in storage.
     *
     * @param  \App\Http\Requests\v1\Job\UpdateJobRequest  $request
     * @param  \App\Models\Client  $client
     * @param  \App\Models\Entity  $entity
     * @param  \App\Models\Round  $round
     * @param  \App\Models\Job  $job
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateJobRequest $request, Client $client, Entity $entity, Round $round, Job $job)
    {
        // If a round id is not specified in the input, then the job must be
        // being updated from the round page
        if (request()->has('job.round_id')) $round = Round::find($request->input('job.round_id'));

        // NOTE: This is used to figure whether the job was assigned to a round
        // or to a vendor before it got updated.
        //
        // If a job has both IDs, it means its been added to a round that
        // is assigned to a vendor
        $wasAssignedToRound = $job->vendor_id && $job->round_id;

        $jobType = JobType::find($request->input('job.type_code.primary'));

        // Update the job
        $data = [
            'name'                  => $request->input('job.name'),
            'email'                 => $request->input('job.email'),
            'job_type_id'           => $jobType ? $jobType->id : null,
            'type'                  => $jobType ? $jobType->job_type_name : '',
            'job_code'              => $request->input('job.job_code'),
            'price'                 => $request->input('job.price'),
            'round_id'              => $request->input('job.round_id', $round->id ?? null),
            'entity_id'             => $request->input('job.entity_id', $entity->id),
            'vendor_id'             => $request->input('job.vendor_id', $round->vendor_id),
            'first_service_date'    => $request->input('job.first_service_date'),
            'last_service_date'     => $request->input('job.last_service_date'),
            'auto_complete'         => $request->input('job.auto_complete', false),
            'fixed_price'           => $request->input('job.fixed_price', null),
            'use_fixed_price'       => $request->input('job.use_fixed_price', false),
            'store_code'            => $request->input('job.store_code'),
            'is_credit_note'        => $request->input('job.is_credit_note', false) == 'true' ? true : false,
            'sale_rep1_id'          => request('job.sale_rep1_id'),
            'sale_rep2_id'          => request('job.sale_rep2_id'),
            'sale_rep1_percentage'  => request('job.sale_rep1_percentage'),
            'sale_rep2_percentage'  => request('job.sale_rep2_percentage'),
        ];

        $this->jobRepository->update($job, $data);

        // Update the address
        $address = $this->addressRepository->update($job->address, $request->input('address'));

        // If the job's round was removed then remove the vendor ID
        if ($wasAssignedToRound && !$job->round_id) {
            $job->vendor_id = null;
            $job->save();
        }

        // Dispatch the job event to create/update the next record
        // dont emit event if the job is one time only
        (new SimpleUpdateJobService($job))->emit();

        // Create the notification
        if (isset($job->vendor_id) && env('APP_ENV') == 'production') {
            $notification = Notification::create([
                'recipient_id' => Vendor::find($job->vendor_id)->user_id,
                'message' => 'Job updated - ' . $job->name,
                'notification_type_id' => 5, // 5 = new job, 4 = new round
                'ref_id' => $job->id // I forgot. lol
            ]);
            $notification->notify();
        }

        // if (!$job->is_credit_note) dispatch((new CountJobInMonth($job->vendor, $job))->onConnection('redis'));

        // Redirect to the show entity/round page
        return redirect()->route($this->getFullRouteName('show'), $request->route()->parameters())
            ->with('success', trans('messages.jobs.updated'));
    }

    /**
     * Remove the specified Job from storage.
     *
     * @param  \App\Models\Client  $client
     * @param  \App\Models\Entity  $entity
     * @param  \App\Models\Round  $round
     * @param  \App\Models\Job  $job
     * @return \Illuminate\Http\Response
     */
    public function destroy(Client $client, Entity $entity, Round $round, Job $job)
    {
        $job->delete();

        return back()->with('success', trans('messages.jobs.deleted'));
    }

    /**
     * Show the client uploads page and form
     *
     * @param  \App\Models\Client  $client
     * @param  \App\Models\Entity  $entity
     * @param  \App\Models\Round  $round
     * @param  \App\Models\Job  $job
     * @return \Illuminate\Http\Response
     */
    public function files(Client $client, Entity $entity, Round $round, Job $job)
    {
        $attachments = $job->attachments;

        return view('admin.jobs.files', compact('client', 'entity', 'round', 'job', 'attachments'));
    }


    /**
     * Show the client uploads page and form
     *
     * @param  \App\Models\Client  $client
     * @param  \App\Models\Entity  $entity
     * @param  \App\Models\Round  $round
     * @param  \App\Models\Job  $job
     * @return \Illuminate\Http\Response
     */
    public function upload(UploadFiles $request, Client $client, Entity $entity, Round $round, Job $job)
    {
        $this->uploadFiles($request, $job);

        return back()->with('success', trans('messages.jobs.uploads.uploaded'))
            ->with('attachments', $job->attachments);
    }

    /**
     * Delete an uploaded attachment
     *
     * @param  \App\Models\Client  $client
     * @param  \App\Models\Entity  $entity
     * @param  \App\Models\Round  $round
     * @param  \App\Models\Job  $job
     * @param  \App\Models\Attachment  $attachment
     * @return \Illuminate\Http\Response
     */
    public function deleteUpload(Request $request, Client $client, Entity $entity, Round $round, Job $job, Attachment $attachment)
    {
        $this->deleteFiles($attachment);

        return back()->with('success', trans('messages.jobs.uploads.deleted'))
            ->with('attachments', $job->attachments);
    }

    /**
     * Pause the specified resource
     *
     * @param  \App\Models\Client  $client
     * @param  \App\Models\Entity  $entity
     * @param  \App\Models\Round  $round
     * @param  \App\Models\Job  $job
     * @return \Illuminate\Http\Response
     */
    public function pause(PausedJobRequest $request, Client $client, Entity $entity, Round $round, Job $job)
    {
        
        if ($request->start_at == Carbon::today()->format('Y-m-d')) {
            $job->pause();
        }

        PausedJob::create([
            'job_id' => $job->id,
            'comments' => $request->comments ?? null,
            'start_at' => $request->start_at ?? null,
            'end_at' => $request->end_at ?? null,
            'user_id' => Auth::id(),
        ]);

        if ($request->start_at == Carbon::today()->format('Y-m-d')) {
            // send event for update job
            // if status request data sent, send notification
            event(new PausedJobNotify($job));

            // remove upcoming records;
            dispatch(new RemoveUpcomingRecords($job));
        }
        //Revision History
        Revision::unguard();
        $revision = Revision::create([
            'revisionable_type' => get_class($job),
            'revisionable_id' => $job->id,
            'user_id' => Auth::id(),
            'notes' => 'Job Paused.',
            'context' => 'system log',
        ]);
        // NOTE: Re-apply the mass-assignment guard
        Revision::reguard();

        return back()->with('success',  trans('messages.jobs.actions.paused'));
    }

    /**
     * Deactivate the specified resource
     *
     * @param  \App\Models\Client  $client
     * @param  \App\Models\Entity  $entity
     * @param  \App\Models\Round  $round
     * @param  \App\Models\Job  $job
     * @return \Illuminate\Http\Response
     */
    public function cancel(Client $client, Entity $entity, Round $round, Job $job)
    {
        $job->cancel();

        event(new CancelledJobNotify($job));

        // remove upcoming records;
        dispatch(new RemoveUpcomingRecords($job));
        //Revision History
        Revision::unguard();
        $revision = Revision::create([
            'revisionable_type' => get_class($job),
            'revisionable_id' => $job->id,
            'user_id' => Auth::id(),
            'notes' => 'Job Canceled.',
            'context' => 'system log',
        ]);
        // NOTE: Re-apply the mass-assignment guard
        Revision::reguard();

        return back()->with('success',  trans('messages.jobs.actions.cancelled'));
    }

    /**
     * Activate the specified resource
     *
     * @param  \App\Models\Client  $client
     * @param  \App\Models\Entity  $entity
     * @param  \App\Models\Round  $round
     * @param  \App\Models\Job  $job
     * @return \Illuminate\Http\Response
     */
    public function activate(Client $client, Entity $entity, Round $round, Job $job)
    {
        $job->activate();

        event(new ActivatedJobNotify($job));

        // create next record
        event(new JobModified($job));
        //Revision History
        Revision::unguard();
        $revision = Revision::create([
            'revisionable_type' => get_class($job),
            'revisionable_id' => $job->id,
            'user_id' => Auth::id(),
            'notes' => 'Job Active.',
            'context' => 'system log',
        ]);
        // NOTE: Re-apply the mass-assignment guard
        Revision::reguard();

        return back()->with('success', trans('messages.jobs.actions.activated'));
    }

    /**
     * Show the attach rule form
     *
     * @param  \App\Models\Client  $client
     * @param  \App\Models\Entity  $entity
     * @param  \App\Models\Round  $round
     * @param  \App\Models\Job  $job
     * @return \Illuminate\Http\Response
     */
    public function showRule(Client $client, Entity $entity, Round $round, Job $job)
    {
        return view('admin.jobs.createSchedule', compact('client', 'entity', 'round', 'job'));
    }

    /**
     * Modify the effective date of a rule
     *
     * @param  \App\Models\Client  $client
     * @param  \App\Models\Entity  $entity
     * @param  \App\Models\Round  $round
     * @param  \App\Models\Job  $job
     * @return \Illuminate\Http\Response
     */
    public function editRule(Client $client, Entity $entity, Round $round, Job $job, $id)
    {
        // Find the rule
        $rule = $job->frequencyRules()->wherePivot('id', $id)->first();
        return view('admin.jobs.editSchedule', compact('client', 'entity', 'round', 'job', 'rule'));
    }


    /**
     * Update the effective date of a rule
     *
     * @param  \App\Models\Client  $client
     * @param  \App\Models\Entity  $entity
     * @param  \App\Models\Round  $round
     * @param  \App\Models\Job  $job
     * @return \Illuminate\Http\Response
     */
    public function updateRule(UpdateFrequencyRuleRequest $request, Client $client, Entity $entity, Round $round, Job $job, $id)
    {
        $frequencyRuleJob = FrequencyRuleJob::where('job_id', $job->id)->findOrFail($id);
        // print_r( $frequencyRuleJob);

        $data = $request->only('effective_from', 'is_active');
        $frequencyRuleJob = $this->frequencyRuleJobRepository->update($frequencyRuleJob, $data);

        // Dispatch the job event to create/update the next record
        (new BlockerRecordQueue($job))->restartSchedule(true, true);

        // dispatch((new CountJobInMonth($job->vendor, $job))->onConnection('redis'));

        event(new JobFrequencyUpdatedNotify($job));

        $parameters = array_except($request->route()->parameters(), ['id']);

        return redirect()->route($this->getFullRouteName('show'), $parameters)
            ->with('success', trans('messages.jobs.rules.updated'));
    }


    /**
     * Attach a rule to the Job
     *
     * @param  \App\Models\Client  $client
     * @param  \App\Models\Entity  $entity
     * @param  \App\Models\Round  $round
     * @param  \App\Models\Job  $job
     * @return \Illuminate\Http\Response
     */
    public function attachRule(AttachRule $request, Client $client, Entity $entity, Round $round, Job $job)
    {
        $rule = FrequencyRule::findOrFail(request('rule_id'));

        $data = $request->only('effective_from');
        $data['frequency_rule_id'] =  $rule->id;

        if (new Carbon(request('effective_from')) > Carbon::today())
            $data['is_active'] = FrequencyRuleJob::PENDING_ACTIVATION;
        else $data['is_active'] = FrequencyRuleJob::ACTIVATED;

        $this->frequencyRuleJobRepository->create($data, $job);

        // Dispatch the job event to create/update the next record
        (new BlockerRecordQueue($job))->restartSchedule(true, true);

        // dispatch((new CountJobInMonth($job->vendor, $job))->onConnection('redis'));

        event(new JobFrequencyUpdatedNotify($job));

        return redirect()->route($this->getFullRouteName('show'), $request->route()->parameters())
            ->with('success', trans('messages.jobs.rules.attached'));
    }

    /**
     * Detach a rule from the Job
     *
     * @param  \App\Models\Client  $client
     * @param  \App\Models\Entity  $entity
     * @param  \App\Models\Round  $round
     * @param  \App\Models\Job  $job
     * @return \Illuminate\Http\Response
     */

    /**
     * @deprecated
     */
    public function detachRule(DetachRule $request, Client $client, Entity $entity, Round $round, Job $job)
    {
        // Delete the record from the pivot table

        $frequency_rule_job = FrequencyRuleJob::find($request->input('id'));

        $frequency_rule_job->delete();

        // Dispatch the job event to create/update the next record
        (new BlockerRecordQueue($job))->restartSchedule(false);

        event(new JobFrequencyUpdatedNotify($job));

        // remove monthly occurance count for that job and frequency_rule_id
        MonthlyJobOccurance::where('job_id', $job->id)->where('frequency_rule_id', $frequency_rule_job->frequency_rule_id)->delete();

        return redirect()->route($this->getFullRouteName('show'), $request->route()->parameters())
            ->with('success', trans('messages.jobs.rules.detached'));
    }

    /**
     * Add a new History Notes to the specified entity model
     *
     * @param  App\Models\Client  $client
     * @return \Illuminate\Http\Response
     */
    public function addRevision(Request $request, Client $client, Entity $entity, Round $round, Job $job)
    {
        // NOTE: The Revisionable has a mass-assignment guard that needs
        // to be removed if manually creating a Revision model
        Revision::unguard();

        $revision = Revision::create([
            'revisionable_type' => get_class($job),
            'revisionable_id' => $job->id,
            'user_id' => Auth::id(),
            'notes' => $request->input('notes'),
            'context' => $request->input('context', 'system log'),
        ]);

        // NOTE: Re-apply the mass-assignment guard
        Revision::reguard();

        return back()->with('success', trans('messages.jobs.actions.revised'));
    }
}