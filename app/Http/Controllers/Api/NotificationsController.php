<?php

namespace App\Http\Controllers\Api;

use Auth;
use App\Models\Notification;
use App\Captya\Paginate\Paginate;
use App\Captya\Filters\JobFilter;
use Illuminate\Support\Facades\Input;
use App\Captya\Transformers\JobTransformer;
use App\Http\Requests\JobRequests\UpdateRound;
use App\Http\Requests\JobRequests\CreateRound;
use Illuminate\Http\Request;

class NotificationsController extends ApiController
{
    /**
     * NotificationsController constructor.
     *
     */
    public function __construct()
    {
        $this->middleware('auth:api');
    }

    /**
     * Display a listing of the notifications.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $user = Auth::user();
        $notifications = Notification::where('recipient_id', $user->id)->orderBy('id', 'desc')->get();
        foreach ($notifications as $notification){
            $notification->recipient;
            $notification->refType;
        }

        // Return the paginated response
        return $this->respond(['notifications' => $notifications]);
    }


}
