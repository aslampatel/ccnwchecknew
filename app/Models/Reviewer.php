<?php

namespace App\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class Reviewer extends Model
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'reviewers';

    /**
     * The attributes that are mass assignable
     *
     * @var array
     */
    protected $fillable = [
        'user_id',
        'job_id',
        'client_id',
    ];

    /*
    |--------------------------------------------------------------------------
    | Eloquent Relationships
    |--------------------------------------------------------------------------
    */

    /**
     * Get all the review written by this reviewer
     *
     * @return Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function reviews()
    {
        return $this->hasMany('App\Models\Review');
    }

    /**
     * Get the client entity who assigned the reviewer
     *
     * @return Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function job()
    {
        return $this->belongsTo('App\Models\Job');
    }
    /**
     * Get the client entity who assigned the reviewer
     *
     * @return Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function client()
    {
        return $this->hasOne('App\Models\Client');
    }

    /**
     * Get the user account of this reviewer
     *
     * @return Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function user()
    {
        return $this->belongsTo('App\Models\User');
    }
}
