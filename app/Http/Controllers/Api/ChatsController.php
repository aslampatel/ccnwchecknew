<?php

namespace App\Http\Controllers\Api;

use Auth;
use App\Models\Notification;
use App\Models\ChatMessage;
use App\Models\Reviewer;
use App\Models\Record;
use App\Captya\Paginate\Paginate;
use App\Captya\Filters\JobFilter;
use Illuminate\Support\Facades\Input;
use App\Captya\Transformers\JobTransformer;
use App\Http\Requests\JobRequests\UpdateRound;
use App\Http\Requests\JobRequests\CreateRound;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ChatsController extends ApiController
{
    /**
     * ChatsController constructor.
     *
     */
    public function __construct()
    {
        $this->middleware('auth:api');
    }

    /**
     * Create chat message in db and firebase
     *
     * @return \Illuminate\Http\Response
     */
    public function store($recordId, Request $request)
    {
        $user = Auth::user();
        if ($user->hasRole(['client-reviewer'])) $role = 'client-reviewer';
        if ($user->hasRole(['vendor'])) $role = 'vendor';
        $input = $request->all();

        parent::postValidation($input, ['message']);

        $record = Record::find($recordId);
        $record->complaint_status = 'raised';
        $record->save();
        
        $vendor = $record->vendor;
        $reviewer = Reviewer::where('job_id', $record->job->id)->first();

        if (!isset($reviewer)) return $this->respondNoContent();
        if (!isset($vendor)) return $this->respondNoContent();


        $message = ChatMessage::create([
                        'vendor_user_id' => $vendor->user_id,
                        'vendor_name' => $vendor->user->full_name(),
                        'reviewer_user_id' => $reviewer->user_id,
                        'reviewer_name' => $reviewer->user->full_name(),
                        'sender' => $role,
                        'record_id' => $recordId,
                        'message' => $input['message'],
                        'dateTime' => Carbon::now(),
                    ]);

        if ($role == 'vendor') $message->notifyReviewer();
        if ($role == 'client-reviewer') $message->notifyVendor();

        return $this->respond(['message' => $message]);
    }
    
    /**
     * Resolving issue
     *
     * @return \Illuminate\Http\Response
     */
    public function resolved($recordId)
    {
        $user = Auth::user();

        $record = Record::find($recordId);
        $record->complaint_status = 'resolved';
        $record->save();

        return $this->respond(['record' => $record]);

    }


}