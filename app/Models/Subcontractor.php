<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Venturecraft\Revisionable\RevisionableTrait;

class Subcontractor extends Model
{
    use SoftDeletes, RevisionableTrait;
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'subcontractors';

    /**
     * The attributes that are mass assignable
     *
     * @var array
     */
    protected $fillable = [
        'user_id',
        'vendor_id',
        'is_active',
    ];

    /*
    |--------------------------------------------------------------------------
    | Eloquent Relationships
    |--------------------------------------------------------------------------
    */

    /**
     * Get the vendor that this subcontractor belongs to
     *
     * @return Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function vendor()
    {
        return $this->belongsTo('App\Models\Vendor');
    }

    /**
     * Get the user belonging to this subcontractor
     *
     * @return Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function user()
    {
        return $this->belongsTo('App\Models\User');
    }

    /**
     * Get the rounds that this subcontractor is assigned to
     *
     * @return Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function rounds()
    {
        return $this->hasMany('App\Models\Round');
    }

    /**
     * Get the jobs assigned to this subcontractor. The jobs
     * are all those under the rounds assigned to the subcontractor.
     *
     * @return Illuminate\Database\Eloquent\Relations\HasManyThrough
     */
    public function jobs()
    {
        return $this->hasManyThrough('App\Models\Job', 'App\Models\Round');
    }

    /**
     * Get the subcontractor's status.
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
     * Activate this Subcontractor
     *
     * @return boolean
     */
    public function activate()
    {
        return $this->fill(['is_active' => true])->save();
    }

    /**
     * Cancel this Subcontractor
     *
     * @return boolean
     */
    public function deactivate()
    {
        return $this->fill(['is_active' => false])->save();
    }
}
