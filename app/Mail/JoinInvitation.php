<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;
use App\Models\Invite;
use App\Models\User;

class JoinInvitation extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * An invite instance
     *
     * @var App\Models\Invite
     */
    public $invite;

    /**
     * A user instance
     *
     * @var App\Models\User
     */
    public $user;

    /**
     * The join route
     *
     * @var string
     */
    public $route;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct(Invite $invite, User $user)
    {
        $this->invite = $invite;
        $this->user = $user;
        // Attempt to find an organisation
        $organisation = $invite->organisation->first();
        // Attempt to find a company
        $company = $invite->company()->with('organisation')->first();
        // Build the join route
        if ($company) {
            $this->route = route('admin.companies.users.join', [
                'organisationId' => $company->organisation->id,
                'companyId'      => $company->id,
                'userId'         => $user->id,
                'token'          => $invite->token
            ]);
        } else if ($organisation) {
            $this->route = route('admin.organisations.users.join', [
                'organisationId' => $organisation->id,
                'userId'         => $user->id,
                'token'          => $invite->token
            ]);
        }

    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this//->from('admin@captya.com.au')
                    ->view('emails.joinInvitation')
                    ->with('route', $this->route);
    }
}
