<?php

namespace App\Http\Controllers\Api\v2;

use App\Captya\Transformers\RecordTransformer;
use App\Events\JobModified;
use App\Http\Controllers\Api\ApiController;
use App\Http\Requests\Api\Records\UpdateRecordRequest;
use App\Models\Record;
use App\Models\Job;
use App\Repositories\Backend\PhotoRepository;
use App\Services\OverdueRecord\CreateOverdueRecordService;
use App\Notifications\SendProofStore;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Notification;
use Log;

class RecordsController extends ApiController
{
    protected $photoRepository;

    public function __construct(RecordTransformer $transformer, PhotoRepository $photoRepository)
    {
        $this->middleware('auth:api');
        $this->photoRepository = $photoRepository;
        $this->transformer = $transformer;
    }


    public function show(Request $request, Record $record)
    {
        return $record->load('photos', 'job');
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateRecordRequest $request, Record $record)
    {
        // if (!$request->hasFile('images')) {
        //     return response()->json(['message' => 'Please upload atleast one photo for submit job'], 422);
        // }

        
        if (Carbon::today()->startOfMonth() > new Carbon($record->due_date) || new Carbon($record->due_date) > Carbon::today()->endOfMonth()) {
            return response()->json(['message' => 'Upload denied - Check due date of job'], 422);
        }

        $input = $request->all();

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
            // dont create next record if job is credit note and a resubmission
            if (!$record->job->is_credit_note && !(bool) request('resubmitted')) event(new JobModified($record->job));
        }

        \Log::info("This is the id for V2 record " . $record->id);
        // Upload Image
        $this->photoRepository->createMany($request->file('images'), $request->get('exifs'), request('gps_coordinates', []), $record);
        parent::uploadSignature($request, $record, 'record');

        $job_data = Job::where('id',$record->job_id)->first();
        // Log::debug("before condition" . $job_data->email);
        // if(isset($record->job->email) && $record->job->email !=""){
        if(isset($job_data->email) && $job_data->email !=""){
            // Log::debug("email sent " . $job_data->email);
            $email_array = explode(',',trim($job_data->email));
            //  print_r($email_array);die;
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
