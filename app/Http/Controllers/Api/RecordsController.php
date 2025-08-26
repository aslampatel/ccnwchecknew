<?php

namespace App\Http\Controllers\Api;

use Auth;
use App\Events\JobModified;
use Illuminate\Http\Request;
use App\Models\Job;
use App\Models\Round;
use App\Models\Record;
use App\Models\Reviewer;
use App\Captya\Paginate\Paginate;
use App\Captya\Filters\RecordFilter;
use Illuminate\Support\Facades\Input;
use Illuminate\Support\Facades\Route;
use App\Captya\Transformers\RecordTransformer;
use App\Services\OverdueRecord\CreateOverdueRecordService;
use App\Notifications\SendProofStore;
use Carbon\Carbon;

use Recurr\Transformer\ArrayTransformer;
use Recurr\Transformer\Constraint\AfterConstraint;
use Recurr\Rule;
use Log;
use Notification;



class RecordsController extends ApiController
{
    /**
     * RecordsController constructor.
     *
     * @param RecordTransformer $transformer
     */
    public function __construct(RecordTransformer $transformer)
    {
        // Store an instance of the RecordTransformer
        $this->transformer = $transformer;

        $this->middleware('auth:api');
    }

    /**
     * Display a listing of the records.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(RecordFilter $filter)
    {
        // Filter the records
        $builder = Record::filter($filter);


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
        $records = new Paginate($builder);

        // Return the paginated response
        return $this->respondWithPagination($records);
    }
    /**
     * 
     * @ Missed Jobs
     */
    public function missed(RecordFilter $filter)
    {
        // Filter the records
        $firstDay = Carbon::today()->startOfMonth();
        $lastDay  = Carbon::today()->endOfMonth();
        $builder  = Record::filter($filter);

        if (auth()->user()->hasRole(['vendor'])) {
            // if the user has role vendor
            $builder = $builder
            ->where('status','Missed')
            ->whereDate('due_date', '>=', $firstDay->copy()->format('Y-m-d'))
            ->whereDate('due_date', '<=', $lastDay->copy()->format('Y-m-d'))
            ->where('vendor_id', auth()->user()->vendor->id);

        } elseif (auth()->user()->hasRole(['subcontractor'])) {
            // subcontractor
            if (auth()->user()->subcontractor && auth()->user()->subcontractor->vendor) {
                $builder = $builder->where('status','Missed')
                ->whereDate('due_date', '>=', $firstDay->copy()->format('Y-m-d'))
                ->whereDate('due_date', '<=', $lastDay->copy()->format('Y-m-d'))
                ->where('vendor_id', auth()->user()->subcontractor->vendor->id);
            }
        }

        // Get the embeds query parameter and split by commas
        $includes = explode(',', Input::get('include', ''));

        // Relationships to be embedded
        // $embeds = $this->transformer->getEmbeds($includes);

        // Load relations, if any
        // $builder = $builder->loadRelations($embeds);

        // Instantiate a new Paginate object
        // $records = new Paginate($builder);
        $records = $builder->with('job')->get();

        // Return the paginated response
        // return $this->respondWithPagination($records);
        return $this->respond(['records' => $records]);
    }
    /**
     * Display a listing of the records.
     *
     * @return \Illuminate\Http\Response
     */
    public function raised()
    {
        $user = Auth::user();

        if (!$user->hasRole('vendor')) return $this->respondForbidden();

        $jobs = Job::where('vendor_id', $user->vendor->id)->get();
        $records = array();
        foreach ($jobs as $job) {
            $record = Record::where('job_id', $job->id)->where('status', 'complete')->latest()->first();
            if (isset($record)) {
                if ($record->complaint_status == 'raised') array_push($records, $record);
            }
        }

        // $records = Record::where('vendor_id', $user->vendor->id)->where('complaint_status', 'raised')->get();
        foreach ($records as $index => $record) {
            $reviewer = Reviewer::where('job_id', $record->job_id)->first();
            $job = $record->job;

            if (isset($job) && isset($reviewer)) {
                $record->job_name = $job->name;
                $record->reviewer_name = $reviewer->user->full_name();
                unset($record->review);
                unset($record->job);
            } else {
                unset($records[$index]);
            }
        }
        $records = collect($records)->values();

        return $this->respond(['records' => $records]);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(Record $record)
    {
        return $this->respondWithTransformer($record);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Record $record)
    {
        $input = $request->all();

        Log::debug('Print Request params');
        Log::debug($record->job_id);
        Log::debug($record->due_date);
        // print_r($record);die;
        // if (!$request->hasFile('img_urls')) {
        //     return response()->json(['message' => 'Please upload atleast one photo for submit job'], 422);
        // }
        // if(isset($record->job->email) && $record->job->email !=""){
        //     $Jobr= Job::where('id',$record->job_id)->first();
        //      Notification::send($Jobr,new SendProofStore($record,$record->job->email));
        //      echo 123;die;
        //  }
        // print_r(json_encode($record));die;
        if (Carbon::today()->startOfMonth() > new Carbon($record->due_date) || new Carbon($record->due_date) > Carbon::today()->endOfMonth()) {
            return response()->json(['message' => 'Upload denied - Check due date of job'], 422);
        }

        // job is not autocomplete
        // if it is autocomplete and submission is done; mark it as completed
        $input['status'] = Record::COMPLETE;

        if (!empty($input['status']) && $input['status'] == Record::COMPLETE) $input['date_complete'] = Carbon::now()->toDateString();

        $input['upload_at'] = Carbon::now()->addHours(10)->toDateString();

        $record->fill($input);
        $record->save();

        // remove the record overdue
        $overdueRecordService = new CreateOverdueRecordService;
        $overdueRecordService->performed($record);

        // Dispatch the job event to create the next records
        if (!empty($input['status']) && $input['status'] == Record::COMPLETE) {
            if (!$record->job->is_credit_note && !(bool) request('resubmitted'))
                event(new JobModified($record->job));
        }
        Log::debug("This is the id for V1 record " . $record->id);
        // Upload Image
        //\Log::debug('Before upload image in main function');
        parent::uploadImgs($request, $record, 'record');        
        parent::uploadSignature($request, $record, 'record');
        //Send proof email
        $job_data = Job::where('id',$record->job_id)->first();
        // Log::debug("before condition" . $job_data->email);
        // if(isset($record->job->email) && $record->job->email !=""){
        if(isset($job_data->email) && $job_data->email !=""){
            $email_array = explode(',',trim($job_data->email));
            //print_r($email_array);die;
             if(!empty($email_array)){
                foreach ($email_array as $key => $email_id) {
                    # code...
                    $job_data->email = $email_id;
                    Notification::send($job_data,new SendProofStore($record,$email_id));
                }
             }
            //  Notification::send($job_data,new SendProofStore($record,$job_data->email));
         }
        return $this->respondWithTransformer($record);
    }
}
