<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Model;
use Laravel\Cashier\Billable;

class Organisation extends Model
{
    use Billable;
    use SoftDeletes;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'organisations';

    /**
     * The attributes that should be mutated to dates.
     *
     * @var array
     */
    protected $dates = ['deleted_at'];

    /**
     * The attributes that are mass assignable
     *
     * @var array
     */
    protected $fillable = [
        'name',
        'is_active',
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
     * Organisation validation rules
     *
     * @return array
     */
    public function rules()
    {
        return [
            'organisation.name'   => 'required|string|max:255',
            'organisation'        => 'limit_active',
        ];
    }

    /**
     * Organisation validation messages
     *
     * @return array
     */
    public function messages()
    {
        return [
            'organisation.name.required'   => 'Please give your organisation a name',
            'organisation.name.string'     => 'Please make sure the organisation name is a valid string.',
            'organisation.name.max'        => 'The organisation name can\'t exceed 255 characters.',
            'organisation.limit_active'    => 'You can only have one active organisation',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Eloquent Relationships
    |--------------------------------------------------------------------------
    */

    /**
     * Get the all the users that are part of this organization
     *
     * @return Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function users()
    {
        return $this->belongsToMany('App\Models\User')->withPivot('is_active');
    }

    /**
     * Get the companies owned by this organisation
     *
     * @return Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function companies()
    {
        return $this->hasMany('App\Models\Company');
    }

    /**
     * Get the invitations sent out from this organisation
     *
     * @return Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function invites()
    {
        return $this->belongsToMany('App\Models\Invite');
    }

    /**
     * Get all of the organisation's uploads
     */
    public function attachments()
    {
        return $this->morphMany('App\Models\Attachment', 'attachable');
    }
    /**
     * Get all of the organisation's uploads
     */
    public function regionalReviewQuestions()
    {
        return $this->hasOne('App\Models\RegionalReviewQuestion', 'id', 'org_id');
    }




    /**
     * Get the subscriptions of this organisation.
     *
     * @return Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function subscriptions()
    {
        return $this->hasMany('App\Models\Subscription');
    }


    /*
    |--------------------------------------------------------------------------
    | Local Scopes
    |--------------------------------------------------------------------------
    */

    /**
     * Get the users associated with this organisation based on a role
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param  Array $roleName
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeWithUsersByRole($query, array $roleName)
    {
        $query->with(['users' => function ($query) use ($roleName) {
            $query->with('roles')
                ->whereHas('roles', function ($query) use ($roleName) {
                    $query->whereIn('name', $roleName);
                });
        }]);
    }

    /*
    |--------------------------------------------------------------------------
    | Accessors & Mutators
    |--------------------------------------------------------------------------
    */

    /**
     * Get the organisation's status.
     *
     * @param  string  $value
     * @return string
     */
    public function getIsActiveAttribute($value)
    {
        return $value ? 'Active' : 'Inactive';
    }

    /*
    |--------------------------------------------------------------------------
    | Static & Helper Methods
    |--------------------------------------------------------------------------
    */

    /**
     * Activate this organisation
     *
     * @return boolean
     */
    public function activate()
    {
        return $this->fill(['is_active' => TRUE])->save();
    }

    /**
     * Deactivate this organisation
     *
     * @return boolean
     */
    public function deactivate()
    {
        return $this->fill(['is_active' => FALSE])->save();
    }
}
