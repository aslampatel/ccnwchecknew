<?php

namespace App\Http\Controllers\BaseControllers;

use App\Models\Client;
use App\Models\Job;
use App\Models\Record;
use App\Models\Review;
use App\Models\Entity;
use App\Models\Round;
use App\Models\Vendor;
use App\Events\JobModified;
use App\Services\OverdueRecord\CreateOverdueRecordService;
use App\Notifications\SendProofStore;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Notification;
use Aws\S3\S3Client;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Facades\Image;

class RecordsBaseController extends Controller
{
    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.records.create');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(Client $client, Entity $entity, Round $round, Job $job, Record $record)
    {
        $record->load('vendor.user');
        
        $review = Review::where('record_id', $record->id)->first();

        $vendors = Vendor::with(['user'])->where('is_active',1)->get();
        
        if (isset($review)) $review->user = $review->reviewer->user;

        return view('admin.records.show', compact('client', 'entity', 'round', 'job', 'record', 'review','vendors'));
    }

    public function proofOfWork(Record $record, Request $request)
    {
        
        $referrer = request('referrer');        

        $images = $record->photos()->get();
        
        foreach($images as $image){
            if(in_array($image->url, $record->img_urls)){
                $filterImages[] = $image;
            }            
        }       

        return view('admin.proof_of_works.show', compact('record', 'referrer', 'images', 'filterImages'));
    }

    public function proofImageUpload(Request $request,Record $record)
    {
        # code...
        // echo 123;die;
        $status         = Record::COMPLETE;
        $status_change  = false;
        if($record->status !=$status){

            $input = array();
            $input['status'] = Record::COMPLETE;
            if (!empty($input['status']) && $input['status'] == Record::COMPLETE) $input['date_complete'] = Carbon::now()->toDateString();

            $input['upload_at'] = Carbon::now()->addHours(10)->toDateString();

            $record->fill($input);
            $record->save();
            //
            $overdueRecordService = new CreateOverdueRecordService;
            $overdueRecordService->performed($record);
            //
            if (!empty($input['status']) && $input['status'] == Record::COMPLETE) {
                // if (!$record->job->is_credit_note && !(bool) request('resubmitted'))
                    event(new JobModified($record->job));
            }
            $status_change = true;
        }
        //
        $this->uploadImgs($request, $record, 'record');
        //
           //Send proof email
        if($status_change){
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
        }

        return redirect()->back()->with('message', 'Successfully image uploaded.');
        //
    
    }
        /**
     * Helper function to upload images.
     *
     * @return true
     */
    public function uploadImgs($request, $entity, $entityType)
    {
        //\Log::debug('Inside uploadImage function');
       // //\Log::debug(print_r($request->all(), true));
        //\Log::debug('Before if condition');
        $files = $request->file('img_urls');
        //\Log::debug(print_r($files, true));
        if ($request->hasFile('img_urls')) {
            $files = $request->file('img_urls');
            $imgArray = array();
            $gpsCoordinates = $request->get('gps_coordinates', []);
            //\Log::debug('Before forEach');
            foreach ($files as $index => $file) {
                // store photo into photo upload collection

                // there is DateTimeOriginal and FileDateTime
                // use DateTimeOriginal --> returns date time string
                // UndefinedTag:0x9011 --> string of timezone offset
                $exif = Image::make($file)->exif();

                $fileName = 'public/' . $entityType . '/' . $entity->id . '/img_' . $index . '_' . Carbon::now()->toIso8601String() . '.jpg';
                $img = Image::make($file)
                    ->orientate()
                    ->encode('jpg', 80)
                    ->resize(600, null, function ($constraint) {
                        $constraint->aspectRatio();
                    })->stream();
                

                $path = Storage::put($fileName, $img->__toString(), 'public');
              
                $url = Storage::url($fileName);
              

                // process gps coordinates
                if (!empty($gpsCoordinates) && isset($gpsCoordinates[$index])) {
                    if (gettype($gpsCoordinates[$index]) === 'string')
                        $gpsCoordinates[$index] = json_decode($gpsCoordinates[$index], true);
                }

                $entity->photos()->create([
                    'url' => $url,
                    'key' => $fileName,
                    'taken_at_ts' => isset($exif['DateTimeOriginal']) ? Carbon::parse("{$exif['DateTimeOriginal']}")->timestamp : $exif['FileDateTime'], // include the timezone offset
                    'taken_at' => isset($exif['DateTimeOriginal']) ?  $exif['DateTimeOriginal'] : Carbon::createFromTimestamp($exif['FileDateTime'])->toDateTimeString(),
                    'exif' => json_encode($exif),
                    'version' => isset($exif['DateTimeOriginal']) ? 2 : null,
                    // new gps data
                    'gps_coordinates' => isset($gpsCoordinates[$index]) ? json_encode($gpsCoordinates[$index]) : null,
                    'latitude' => isset($gpsCoordinates[$index]) ? $gpsCoordinates[$index]['latitude'] : null,
                    'longitude' => isset($gpsCoordinates[$index]) ? $gpsCoordinates[$index]['longitude'] : null,
                ]);
                array_push($imgArray, $url);
            }
            $entity->img_urls = serialize($imgArray);
            $entity->save();
            return true;
        }
        //\Log::debug('After if  over');
        return false;
    }
    /**
     * 
     * @ Record Data Updated.
     */
    public function updateData(Request $request,Record $record)
    {
        # code...
        Record::where('id',$record->id)->update([
            'due_date'=>Carbon::parse($request->due_date)->toDateTimeString(),
            'price'=>$request->price,
        ]);
        return redirect()->back()->with('message', 'Successfully update record data.');

    }
    /**
     * 
     * @ Record Vendor Updated.
     */
    public function updateVendorData(Request $request,Record $record)
    {
        # code...
        Record::where('id',$record->id)->update([
            'vendor_id'=>$request->vendor_id
        ]);
        return redirect()->back()->with('message', 'Successfully update record data.');

    }
}
