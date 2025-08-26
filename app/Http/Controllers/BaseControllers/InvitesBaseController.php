<?php

namespace App\Http\Controllers\BaseControllers;

use App\Http\Requests\InviteCreate;
use Illuminate\Http\Request;
use App\Models\Organisation;
use App\Models\Invite;
use App\Events\InviteCreated;

abstract class InvitesBaseController extends WebAppController
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        // Check that the user is authorised, active, and has selected a company
        $this->middleware(['auth', 'isActive']);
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
        return back()->with('success', trans('messages.invites.sent'));
    }

    /**
     * Resend a previously created invite. This method soft deletes
     * the old invite instance and creates a new one.
     *
     * @param  Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function resend(Request $request)
    {
        // Get an instance of the original Invite
        $oldInvite = Invite::findOrFail($request->inviteId);

        // Create a new invite instance
        $newInvite = Invite::getInstance($oldInvite->getAttributes());

        // Delete the old invite
        $oldInvite->forceDelete();

        // Attach the new invite to the right organisation, company...
        $newInvite->attachToParent($request);

        // Dispatch the mailing event
        event(new InviteCreated($newInvite));

        // If the invitation email delivery failed, delete invite and show message
        if ($newInvite->error){
            $newInvite->forceDelete();
            return back()->withErrors($newInvite->errorMessage);
        }

        // Flash the success message
        return back()->with('success', trans('messages.invites.resend'));
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request)
    {
        // Get an instance of the invite, detach, and then delete
        $invite = Invite::findOrFail($request->inviteId)->forceDelete();

        // Flash the success message
        return back()->with('success', trans('messages.invites.deleted'));
    }
}
