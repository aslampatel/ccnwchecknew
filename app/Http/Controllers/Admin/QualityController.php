<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Company;
use App\Models\Invite;
use App\Models\Job;
use App\Models\User;
use App\Models\ChatMessage;
use App\Models\ClientUser;
use App\Models\Role;
use App\Models\Reviewer;
use App\Models\Review;
use App\Models\Record;
use Carbon\Carbon;
use Auth;
use App\Http\Requests\InviteCreate;
use App\Events\InviteCreated;

class QualityController extends Controller
{
    /**
     * Create a new controller instance
     *
     * @return void
     */
    public function __construct()
    {
        // Check that the user is authorised, active, and has selected a company
        $this->middleware('auth');
    }
    /**
     * Update the specified resource in storage.
     *
     * @param  App\Http\Requests\UserUpdate;
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $user = Auth::user();

        if ($user->hasRole(['vendor', 'subcontractor', 'client-reviewer'])) return redirect('/');

        $user->hasRole(['owner', 'admin', 'manager']) ? $access = 'all' : $access = 'limited';

        if ($access == 'all') {
            $problemRecords = array();

            // Getting bad reviewed records
            $reviews = Review::where('rating', '<=', 2)->get();
            $reviewRecordIds = collect(collect($reviews)->pluck('record_id')->all())->unique()->values();
            foreach ($reviews as $review) array_push($problemRecords, $review->record);

            // Getting chat records
            $chatRecordIds = collect(collect(ChatMessage::get())->pluck('record_id')->all())->unique()->values();
            $diffRecordIds = collect($chatRecordIds)->diff($reviewRecordIds)->values();
            $chatRecords = Record::where('complaint_status', 'raised')->whereIn('id', $diffRecordIds)->get();
            foreach ($chatRecords as $record) array_push($problemRecords, $record);

            // Loading up records with extra info.
            foreach ($problemRecords as $record) {
                $record->job->load('activeRule');
                $record->job->address;
            }

            return view('admin.qualities.index', compact('problemRecords'));
        }

        // return view('admin.qualities.index', compact('users', 'roles', 'jobs'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  App\Http\Requests\UserUpdate;
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Record $record)
    {
        $user = Auth::user();

        $input = $request->only(
            'issues',
            'safety_status'
        );

        $record->fill($input)->save();

        return response()->json($record, 201);
    }
}
