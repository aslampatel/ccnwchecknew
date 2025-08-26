<?php

namespace App\Models;

use Zizaco\Entrust\EntrustRole;

class Role extends EntrustRole
{
    const OWNER = 'owner';
    const ADMIN = 'admin';
    const MANAGER = 'manager';
    const VENDOR = 'vendor';
    const SUBCONTRACTOR = 'subcontractor';
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name',
        'display_name',
        'description'
    ];

    /*
    |--------------------------------------------------------------------------
    | Eloquent Relationships
    |--------------------------------------------------------------------------
    */

    /**
     * Get the invites that belong to this role
     *
     * @return Illuminate\Database\Eloquent\Relations\hasMany
     */
    public function invites()
    {
        return $this->hasMany('App\Models\Invite');
    }

    /**
     * Get the users that belong to this role
     *
     * @return Illuminate\Database\Eloquent\Relations\hasMany
     */
    public function users()
    {
        return $this->belongsToMany('App\Models\User');
    }
}
