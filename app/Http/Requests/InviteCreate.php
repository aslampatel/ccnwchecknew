<?php

namespace App\Http\Requests;

use App\Http\Requests\BaseRequests\BaseRequest;
use Illuminate\Http\Request;
use App\Models\Invite;
use App\Models\User;

class InviteCreate extends BaseRequest
{
    /**
     * The email we are sending the invitation to
     *
     * @var string
     */
    private $email;

    /**
     * The id of the role we are inviting the user to
     *
     * @var string
     */
    private $roleId;

    /**
     * The id of the organisation we are inviting the user to
     *
     * @var string
     */
    private $organisationId;

    /**
     * The id of the company we are inviting the user to
     *
     * @var string
     */
    protected $companyId;

    /**
     * Create a new request instance.
     *
     * @return void
     */
    public function __construct(Request $request, Invite $invite)
    {
        // The email we are sending the invite to
        $this->email = $request->input('email');
        // The ID of the role the user is invited to
        $this->roleId = $request->input('role_id');
        // The organisation the user is being invited to
        $this->organisationId = $request->organisationId;
        // The company the user is being invited to
        $this->companyId = $request->companyId;
        // The validation rules
        $this->rules = $invite->rules();
        // The validation messages
        $this->messages = $invite->messages();
    }

    /**
     * Configure the validator instance.
     *
     * @param  \Illuminate\Validation\Validator  $validator
     * @return void
     */
    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            if ($this->userInvited() && !$this->userJoined()) {
                $validator->errors()
                          ->add('fail', 'You have already sent an invitation to this email.
                                  Try to resend the invitation again.');
            }
            if ($this->userJoined()) {
                $validator->errors()
                          ->add('fail', 'This user has already joined.');
            }
        });
    }

    /**
     * Check if an invitation was sent to this email
     *
     * @return boolean
     */
    private function userInvited()
    {
        // Attempt to find an invite by user email (without trashed)
        $invite = Invite::where('email', $this->email)
                        ->where('role_id', $this->roleId)
                        ->whereNull('accepted_at')
                        ->when($this->companyId, function($query) {
                            return $query->whereHas('company', function($query) {
                                $query->where('company_id', $this->companyId);
                            });
                        })
                        ->when($this->organisationId, function($query) {
                            return $query->whereHas('organisation', function($query) {
                                $query->where('organisation_id', $this->organisationId);
                            });
                        })
                        ->first();
        return $invite or false;
    }

    /**
     * Check if the user has already joined the organisation or company
     *
     * @return boolean
     */
    public function userJoined()
    {
        // Attempt to find the user in the organisation or company
        $user = User::when($this->companyId, function($query) {
                        return $query->whereHas('companies', function($query) {
                            $query->where('companies.id', $this->companyId);
                        });
                     })
                    ->when($this->organisationId, function($query) {
                        return $query->whereHas('organisations', function($query) {
                            $query->where('organisations.id', $this->organisationId);
                        });
                    })
                    ->where('email', $this->email)
                    ->first();
        return $user or false;
    }
}
