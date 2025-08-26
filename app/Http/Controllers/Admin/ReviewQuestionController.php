<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Company;
use App\Models\Invite;
use App\Models\User;
use App\Models\ClientUser;
use App\Models\RegionalReviewQuestion;
use App\Models\Role;
use Carbon\Carbon;
use Auth;
use App\Http\Requests\InviteCreate;
use App\Events\InviteCreated;

class ReviewQuestionController extends Controller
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
        $questions = RegionalReviewQuestion::where('org_id',$user->org_id)->first();

        if (!isset($questions)) $questions = RegionalReviewQuestion::create(['org_id' => $user->org_id]);

        return view('admin.questions.index', compact('questions'));
    }	

 
    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\InviteCreate  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        // Create an active user account for the new vendor
        $input = $request->all();
        $user = Auth::user();
        $questions = RegionalReviewQuestion::where('org_id',$user->org_id)->first();

        $questions->fill($input);
        $questions->save();

        return back()->with('success', 'Review questions successfully updated.');
    }

 
}
