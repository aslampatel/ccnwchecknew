<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\Role;
use App\Models\User;
use App\Models\Company;
use App\Models\Organisation;
use Auth;

class Invite extends Model
{
    use SoftDeletes;

    /**
     *
     *
     */
    private $owner = 1;

    /**
     *
     */
    private $admin = 2;

    /**
     *
     */
    private $manager = 3;

    /**
     *
     */
    private $vendor = 4;

    /**
     *
     */
    private $subcontractor = 5;

    /**
     *
     */
    private $clientAdmin = 6;

    /**
     *
     */
    private $clientReviewer= 7;


    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'invites';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'token',
        'role_id',
        'user_id',
        'inviter_id',
        'email',
        'message',
        'accepted_at',
    ];

    /**
     * Invite validation rules
     *
     * @return array
     */
    public function rules()
    {
        // Get all the role ids in the database
        $roles = Role::all()->pluck('id')->toArray();
        return [
            'email'   => 'required|email|self_invite|max:255',
            'message' => 'nullable|string|max:255',
            'role_id' => ['required', Rule::in($roles)],
        ];
    }

    /**
     * Invite validation messages
     *
     * @return array
     */
    public function messages()
    {
        return [
            'email.required'    => 'Please fill the email field',
            'email.email'       => 'Please make sure the email is valid',
            'email.self_invite' => 'You can not send an invitation to your self',
            'message.string'    => 'Please make sure the message is a valid string',
            'message.max'       => 'The message can not be more than 255 characters',
            'role_id.required'  => 'Please select a role',
            'role_id.in'        => 'Please select a valid role from the list',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Eloquent Relationships
    |--------------------------------------------------------------------------
    */

    /**
     * Get the role that this invite belongs to
     *
     * @return Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function role()
    {
        return $this->belongsTo('App\Models\Role');
    }

    /**
     * Get the user who this invitation was sent to
     *
     * @return Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function user()
    {
        return $this->belongsTo('App\Models\User');
    }

    /**
     * Get the organisation that this invitation belongs to
     *
     * @return Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function organisation()
    {
        return $this->belongsToMany('App\Models\Organisation');
    }

    /**
     * Get the company that this invitation belongs to
     *
     * @return Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function company()
    {
        return $this->belongsToMany('App\Models\Company');
    }

    /**
     * Get the client that this invitation belongs to
     *
     * @return Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function client()
    {
        return $this->belongsToMany('App\Models\Client');
    }

    /*
    |--------------------------------------------------------------------------
    | Accessors & Mutators
    |--------------------------------------------------------------------------
    */

    /**
     * Get the invite's status from the created_at field
     *
     * @param  string  $value
     * @return string
     */
    public function getAcceptedAtAttribute($value)
    {
        return $value ? 'Accepted' : 'Pending';
    }

    /*
    |--------------------------------------------------------------------------
    | Static & Helper Methods
    |--------------------------------------------------------------------------
    */

    /**
     * Returns an instance of the invite
     *
     * @param  Illuminate\Http\Request  $request
     * @return App\Models\Invite  $invite
     */
    public static function getInstance(array $data)
    {
        // Create the invite
        $invite = Invite::create([
            'token'   => sha1(uniqid((string)mt_rand(), TRUE)),
            'email'   => $data['email'],
            'message' => isset($data['message']) ? $data['message'] : null,
            'role_id' => $data['role_id'],
            'inviter_id' => Auth::id(),
        ]);

        return $invite;
    }

    /**
     * Assigns the invite to the right organisation, company, client ...
     *
     * @param  Illuminate\Http\Request  $request
     * @return void
     */
    public function attachToParent(Request $request)
    {
        // A manager being invited to company
        if ($request->companyId && ($this->role_id == $this->manager)) {
            Company::find($request->companyId)
                   ->invites()
                   ->attach($this->id);
        }

        // An admin being invited to an organisation
        if ($request->organisationId && ($this->role_id == $this->admin)) {
            Organisation::find($request->organisationId)
                        ->invites()
                        ->attach($this->id);
        }

        if ($companyChoice = $request->user()->companyChoice) {
            if ($companyChoice->company_id != $request->companyId) {
                Company::find($companyChoice->company_id)
                        ->invites()
                        ->attach($this->id);
            }
        }

        // A subcontractor being invited to the vendor's company by a vendor
        if ($request->user()->hasRole('vendor') && ($this->role_id == $this->subcontractor)) {
            Company::find($request->user()->vendor->company_id)
                   ->invites()
                   ->attach($this->id);
        }

        // A client admin being invited by an owner, admin, or manager
        if ($request->client && $request->user()->hasRole(['owner', 'admin', 'manager']) && ($this->role_id == $this->clientAdmin)) {
            $request->client
                    ->invites()
                    ->attach($this->id);
        }

        return $this;
    }


    /**
     * Assigns the invite to the right organisation, company ...
     *
     * @param  Illuminate\Http\Request  $request
     * @return void
     */
    public function detachFromParent(Request $request)
    {
        if ($request->companyId && ($this->role_id ==$this->manager)) {
            Company::find($request->companyId)
                   ->invites()
                   ->detach($this->id);
        } else if ($request->organisationId && ($this->role_id == $this->admin)) {
            Organisation::find($request->organisationId)
                        ->invites()
                        ->detach($this->id);
        } else if ($companyChoice = $request->user()->companyChoice) {
            Company::find($companyChoice->company_id)
                   ->invites()
                   ->detach($this->id);
         } else if($request->user()->hasRole('vendor') && ($this->role_id == $this->subcontractor)) {
            Company::find($request->user()->vendor->company_id)
                   ->invites()
                   ->detach($this->id);
        }

        return $this;
    }
}
