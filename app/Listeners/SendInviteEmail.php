<?php

namespace App\Listeners;

use App\Events\InviteCreated;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use App\Models\User;
use App\Mail\UserInvitation;
use App\Mail\JoinInvitation;
use Illuminate\Support\Facades\Mail;

class SendInviteEmail
{
    /**
     * Create the event listener.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     *
     * @param  InviteCreated  $event
     * @return void
     */
    public function handle(InviteCreated $event)
    {
        // Invite instance
        $invite = $event->invite;
        // Attempt to find a user
        $user = User::where('email', $invite->email)->first();
        // If a user is found, send a JOIN email
        if ($user and $invite) {
            Mail::to($invite->email)->send(new JoinInvitation($invite, $user));
        }
        // If a user is not found, send a registration invitation
        if (!$user and $invite) {
            Mail::to($invite->email)->send(new UserInvitation($invite));
        }
        // Check for emailing failure
        if (count(Mail::failures()) > 0) {
            // Add an error message to the invite
            $invite->error = true;
            $invite->errorMessage = 'Mail delivery failed! Please try again later';
        }
    }

    /**
     * Delete the event in case of mail delivery failure
     *
     * @param  InviteCreated  $event
     * @param  $exception
     * @return void
     */
    public function failed(InviteCreated $event, $exception)
    {
        $event->invite->forceDelete();
    }
}
