<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Venturecraft\Revisionable\RevisionableTrait;

class Entity extends Model
{
    use SoftDeletes, RevisionableTrait;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'entities';

    /**
     * Enable the storing of model creation as revision
     *
     * @var boolean
     */
    protected $revisionCreationsEnabled = true;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'client_id',
        'name',
        'abn',
        'address_id',
        'is_active',
        'has_seperate_invoice',
        'xero_contact_id',
        'email',
    ];

    /**
     * Entity validation rules
     *
     * @return array
     */
    public function rules()
    {
        return [
            'entity.name'            => 'required|string|max:255',
        ];
    }

    /**
     * Entity validation messages
     *
     * @return array
     */
    public function messages()
    {
        return [
            'entity.name.required' => 'Please give your entity a name',
            'entity.name.string'   => 'Please make sure the entity name is a valid string',
            'entity.name.max'      => 'The entity name can\'t exceed 255 characters'
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Eloquent Relationships
    |--------------------------------------------------------------------------
    */

    /**
     * Get the address of this client entity
     *
     * @return Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function address()
    {
        return $this->belongsTo('App\Models\Address');
    }

    /**
     * Get the client that this entity belongs to
     *
     * @return Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function client()
    {
        return $this->belongsTo('App\Models\Client');
    }

    /**
     * Get the jobs that this Client Entity belongs to
     *
     * @return Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function jobs()
    {
        return $this->hasMany('App\Models\Job');
    }

    /**
     * Get all of the entity's uploads
     */
    public function attachments()
    {
        return $this->morphMany('App\Models\Attachment', 'attachable');
    }

    /*
    |--------------------------------------------------------------------------
    | Local Scopes
    |--------------------------------------------------------------------------
    */

    /**
     * Get the jobs associated client entity based on a specified ID
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param  Array $ids
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeWithJobsById($query, array $ids)
    {
        $query->with(['jobs' => function ($query) use ($ids) {
            $query->whereIn('id', $ids);
        }]);
    }

    /*
    |--------------------------------------------------------------------------
    | Accessors & Mutators
    |--------------------------------------------------------------------------
    */

    /**
     * Get the client entity's status.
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
     * Activate this entity
     *
     * @return boolean
     */
    public function activate()
    {
        return $this->fill(['is_active' => TRUE])->save();
    }

    /**
     * Deactivate this entity
     *
     * @return boolean
     */
    public function deactivate()
    {
        return $this->fill(['is_active' => FALSE])->save();
    }
}
