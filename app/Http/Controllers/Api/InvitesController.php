<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\InviteCreate;
use Illuminate\Http\Request;
use App\Models\Organisation;
use App\Models\Invite;
use App\Events\InviteCreated;
use App\Captya\Transformers\InviteTransformer;

class InvitesController extends ApiController
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct(InviteTransformer $transformer)
    {
        // Store an instance of the RoundTransformer
        $this->transformer = $transformer;

        $this->middleware('auth:api');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\InviteCreate  $request
     * @return \Illuminate\Http\Response
     */
    public function store(InviteCreate $request)
    {
        // Create a new invite instance
        $invite = Invite::getInstance($request->all());

        // Attach the invite to the right organisation or company
        $invite->attachToParent($request);

        // Dispatch the mailing event
        event(new InviteCreated($invite));

        // If the invitation email delivery failed, delete invite and show message
        if ($invite->error){
            $invite->forceDelete();
            return back()->withErrors($invite->errorMessage);
        }

        // Redirect back with the success message
        return $this->respondWithTransformer($invite);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request, Invite $invite)
    {
        // Get an instance of the invite, detach, and then delete
        $invite = $invite->forceDelete();

        // Flash the success message
        return $this->respondNoContent();
    }
}
