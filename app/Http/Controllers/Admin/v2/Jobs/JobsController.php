<?php

namespace App\Http\Controllers\Admin\v2\Jobs;

use App\Events\ActivatedJobNotify;
use App\Events\CancelledJobNotify;
use App\Events\JobFrequencyUpdatedNotify;
use App\Events\JobModified;
use App\Events\PausedJobNotify;
use App\Http\Controllers\Controller;
use App\Http\Requests\JobRequests\PausedJobRequest;
use App\Http\Requests\v2\Job\BulkUpdateJobRequest;
use App\Jobs\CountJobInMonth;
use App\Jobs\RemoveUpcomingRecords;
use App\Models\Client;
use App\Models\FrequencyRuleJob;
use App\Models\Job;
use App\Models\PausedJob;
use App\Models\Record;
use App\Models\Vendor;
use App\Repositories\Backend\FrequencyRuleJobRepository;
use App\Repositories\Backend\JobRepository;
use App\Services\FrequencyRule\ResetDueDate;
use App\Services\Job\UpdateJobService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Venturecraft\Revisionable\Revision;

class JobsController extends Controller
{
    //

    private $jobRepository;
    private $frequencyRuleJobRepository;


    public function __construct(JobRepository $jobRepository, FrequencyRuleJobRepository $frequencyRuleJobRepository)
    {
        $this->jobRepository = $jobRepository;
        $this->frequencyRuleJobRepository = $frequencyRuleJobRepository;
    }


    public function index(Request $request)
    {
        $entities = !request('entity_id') ? (Client::find(request('client_id')))->entities()->pluck('id') : [request('entity_id')];
        return $this->jobRepository->search(request('search'), $entities);
    }

    public function store(Request $request, Job $job)
    {
        $record = Record::create([
            'vendor_id' => $job->vendor()->id,
            'job_id'    => $job->id,
            'status'    => 'complete',
            'price'     => $request->input('price', 0),
            'due_date'  => Carbon::today(),
        ]);

        return response()->json($record, 201);
    }

    /**
     * bulk pause status
     */
    public function pause(PausedJobRequest $request)
    {
        if ($request->start_at == Carbon::today()->format('Y-m-d')){
            Job::whereIn('id', $request->get('job_ids', []))->update(['status' => 'paused']);
        }

        $data = Job::whereIn('id', $request->get('job_ids', []))->get();

        foreach ($data as $job) {

            PausedJob::create([
                'job_id' => $job->id,
                'comments' => $request->comments ?? null,
                'start_at' => $request->start_at ?? null,
                'end_at' => $request->end_at ?? null,
                'user_id' => Auth::id(),
            ]);

            if ($request->start_at == Carbon::today()->format('Y-m-d')){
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
                'notes' => 'Job Paused - '.$request->comments ?? 'Job Paused.',
                'context' => 'system log',
            ]);
            // NOTE: Re-apply the mass-assignment guard
            Revision::reguard();

        }

        return response()->json($data, 201);
    }
    /**
     * bulk cancel job
     */
    public function cancel(Request $request)
    {
        Job::whereIn('id', $request->get('job_ids', []))->update(['status' => 'cancelled']);

        $data = Job::whereIn('id', $request->get('job_ids', []))->get();

        foreach ($data as $job) {
    
            event(new CancelledJobNotify($job));
            // remove upcoming records;
            dispatch(new RemoveUpcomingRecords($job));
            //Revision History
            Revision::unguard();
            $comments = 'Job Canceled';
            if($request->comments !=''){
                $comments = $comments.' - '.$request->comments;
            }

            $revision = Revision::create([
                'revisionable_type' => get_class($job),
                'revisionable_id' => $job->id,
                'user_id' => Auth::id(),
                'notes' => $comments,
                // 'notes' => 'Job Canceled - '.$request->$request->comments ?? 'Job Canceled.',
                'context' => 'system log',
            ]);
            // NOTE: Re-apply the mass-assignment guard
            Revision::reguard();
        }

        return response()->json($data, 201);
    }


    /**
     * bulk activate job
     */
    public function activate(Request $request)
    {
        Job::whereIn('id', $request->get('job_ids', []))->update(['status' => 'active']);

        $data = Job::whereIn('id', $request->get('job_ids', []))->get();

        foreach ($data as $job) {
            event(new ActivatedJobNotify($job));

            // set new records for this;
            event(new JobModified($job));
            //Revision History
            Revision::unguard();
            $revision = Revision::create([
                'revisionable_type' => get_class($job),
                'revisionable_id' => $job->id,
                'user_id' => Auth::id(),
                'notes' => $request->comments ?? 'Job Active.',
                'context' => 'system log',
            ]);
            // NOTE: Re-apply the mass-assignment guard
            Revision::reguard();
        }

        return response()->json($data, 201);
    }


    public function update(BulkUpdateJobRequest $request)
    {
        $jobs = Job::whereIn('id', request('job_ids', []))->get();
        $data = $request->only('job.first_service_date', 'job.last_service_date')['job'];
        foreach ($jobs as $job) {
            if (empty($data['first_service_date'])) $data['first_service_date'] = $job->first_service_date;
            if (empty($data['last_service_date'])) $data['last_service_date'] = $job->last_service_date;

            $job = $this->jobRepository->update($job, $data);

            if (request('job.frequency_rule_id')) {
                // bulk update the frequency rule;
                $this->frequencyRuleJobRepository->create([
                    'effective_from' => request('job.effective_from'),
                    'frequency_rule_id' => request('job.frequency_rule_id'),
                    'is_active' => new Carbon(request('job.effective_from')) > Carbon::today() ? FrequencyRuleJob::PENDING_ACTIVATION : FrequencyRuleJob::ACTIVATED
                ], $job);

                (new UpdateJobService($job))->updateJob();
            }
        }

        return response()->json($jobs, 201);
    }


    /**
     * assign job to vendor
     * 
     */
    public function assign(Request $request, Job $job)
    {
        $vendor = Vendor::findOrFail(request('vendor_id'));
        $job->vendor_id = $vendor->id;
        $job->save();

        // need to update the records of the job to new vendor
        // remove upcoming of the old vendor
        $job->records()->where('status', Record::UPCOMING)->delete();
        event(new JobModified($job));

        // create new upcoming for new vendor
        return response()->json($job, 201);
    }
}