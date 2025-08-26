<?php

namespace App\Models;

use App\Models\Role;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use Illuminate\Notifications\Notifiable;
use Zizaco\Entrust\Traits\EntrustUserTrait;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Passport\HasApiTokens;
use Auth;
use App\Notifications\PasswordReset;

class User extends Authenticatable
{
    use Notifiable, SoftDeletes, HasApiTokens;
    use EntrustUserTrait {
        EntrustUserTrait::restore insteadof SoftDeletes;
    }

    /**
     * The attributes that are mass assignable
     *
     * @var array
     */
    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'phone',
        'password',
        'is_active',
        'fcm_token',
        'org_id',
    ];

    /**
     * The attributes that should be hidden for arrays
     *
     * @var array
     */
    protected $hidden = [
        'password',
        'remember_token',
        'fcm_token',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * The attributes that should be mutated to dates.
     *
     * @var array
     */
    protected $dates = ['deleted_at'];

    /**
     * User validation rules
     *
     * @return array
     */
    public function rules($id = null)
    {
        // Get all the role ids in the database
        return [
            'user.first_name' => 'required|max:255',
            'user.last_name'  => 'required|max:255',
            'user.email'      => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->where(function ($query) use ($id) {
                    $q = $query->whereNull('deleted_at');
                    if ($id) $q = $q->where('id', '!=', $id);
                    return $q;
                })
            ],
            'user.phone'      => 'required|string|max:255',
            'role_id'         => ['required', 'exists:roles,id'],
        ];
    }

    /**
     * User validation messages
     *
     * @return array
     */
    public function messages()
    {
        return [
            'user.first_name.required' => 'Please fill the first name field',
            'user.first_name.max'      => 'The first name can\'t exceed 255 characters',
            'user.last_name.required'  => 'Please fill the last name field',
            'user.last_name.max'       => 'The last name can\'t exceed 255 characters',
            'user.email.required'      => 'Please fill the email field',
            'user.email.email'         => 'Please make sure the email you provided is a valid email',
            'user.email.max'           => 'The email can\'t exceed 255 characters',
            'user.email.unique'        => 'This email has already been registered',
            'user.phone.required'      => 'Please fill the phone  field',
            'user.phone.string'        => 'Please make sure the phone is a valid string',
            'user.phone.max'           => 'The phone can\'t exceed 255 characters',
            'role_id.required'         => 'Please select a role for your user',
            'role_id.in'               => 'Please select a role from the list',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Eloquent Relationships
    |--------------------------------------------------------------------------
    */

    /**
     * Get the organisations that this user belongs to
     *
     * @return Illuminate\Database\Eloquent\Relations\BelongTo
     */
    public function full_name()
    {
        return $this->first_name . ' ' . $this->last_name;
    }

    /**
     * Get the organisations that this user belongs to
     *
     * @return Illuminate\Database\Eloquent\Relations\BelongTo
     */
    public function organisations()
    {
        return $this->belongsToMany('App\Models\Organisation')->withPivot('is_active');
    }

    /**
     * Get the organisations that this user belongs to
     *
     * @return Illuminate\Database\Eloquent\Relations\BelongTo
     */
    public function organisation()
    {
        return $this->hasOne('App\Models\Organisation', 'id', 'org_id');
    }

    /**
     * Get the companies this user belongs to
     *
     * @return Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function companies()
    {
        return $this->belongsToMany('App\Models\Company')->withPivot('is_active');
    }


    /**
     * Get the last selected company choice of the user
     *
     * @return Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function companyChoice()
    {
        return $this->hasOne('App\Models\CompanyChoice');
    }

    /**
     * Get the invites sent to this user
     *
     * @return Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function invites()
    {
        return $this->hasMany('App\Models\Invite');
    }

    /**
     * Get the client user related to this user account
     *
     * @return Illuminate\Database\Eloquent\Relations\BelongTo
     */
    public function clientUser()
    {
        return $this->hasOne('App\Models\ClientUser');
    }

    /**
     * Get the vendor related to this user account
     *
     * @return Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function vendor()
    {
        return $this->hasOne('App\Models\Vendor');
    }

    /**
     * Get the subcontractor related to this user account
     *
     * @return Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function subcontractor()
    {
        return $this->hasOne('App\Models\Subcontractor');
    }

    /**
     * Get the reviewer related to this user account
     *
     * @return Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function reviewer()
    {
        return $this->hasOne('App\Models\Reviewer');
    }

    /*
    |--------------------------------------------------------------------------
    | Local Scopes
    |--------------------------------------------------------------------------
    */



    /*
    |--------------------------------------------------------------------------
    | Accessors & Mutators
    |--------------------------------------------------------------------------
    */




    /*
    |--------------------------------------------------------------------------
    | Static & Helper Methods
    |--------------------------------------------------------------------------
    */

    /**
     * Returns an instance of the user
     *
     * @param  Illuminate\Http\Request  $request
     * @return App\Models\Invite  $invite
     */
    public static function getInstance(array $data)
    {
        // Create the new user
        $user = User::create([
            'first_name'      => $data['first_name'],
            'last_name'       => $data['last_name'],
            'email'           => $data['email'],
            'password'        => bcrypt($data['password']),
            'phone'           => $data['phone'],
            'is_active'       => true,
        ]);

        return $user;
    }

    /**
     * String or Null
     *
     * @return String or null
     */
    public function fcmToken()
    {
        return $this->fcm_token;
    }


    public function sendPasswordResetNotification($token)
    {
        $this->notify(new PasswordReset($token));
    }
}
