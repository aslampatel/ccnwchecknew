<?php

namespace App\Models;

use Recurr\Rule;
use App\Models\Subcontractor;
use App\Captya\Filters\Filterable;
use Illuminate\Database\Eloquent\Model;
use Recurr\Transformer\ArrayTransformer;
use Illuminate\Database\Eloquent\SoftDeletes;
use Venturecraft\Revisionable\RevisionableTrait;
use Recurr\Transformer\Constraint\AfterConstraint;

class Round extends Model
{
    use SoftDeletes, Filterable, RevisionableTrait;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'rounds';

    /**
     * Enable the storing of model creation as revision
     *
     * @var boolean
     */
    protected $revisionCreationsEnabled = true;

    /**
     * The attributes that are mass assignable
     *
     * @var array
     */
    protected $fillable = [
        'company_id',
        'address_id',
        'vendor_id',
        'name',
        'status',
        'vendor_sort_id',
        'subcontractor_id',
        'subcontractor_share',
        'subcontractor_sort_id',
        'aworka_slug',
        'day',
    ];


    protected $appends = ['action', 'is_active', 'is_cancelled', 'is_paused', 'is_new'];

    /**
     * Round validation rules
     *
     * @return array
     */
    public function rules()
    {
        return [
            'round.name' => 'required|max:255',
            'round.vendor_id' => 'sometimes|nullable',
        ];
    }

    /**
     * Round validation messages
     *
     * @return array
     */
    public function messages()
    {
        return [
            'round.name.required' => 'Please give your round a name',
            'round.name.max' => 'The round name can\'t be more than 255 characters',
        ];
    }

    protected function getActionAttribute()
    {
        return true;
    }

    protected function getNumberOfJobsAttribute()
    {
        return $this->jobs()->count();
    }

    /*
    |--------------------------------------------------------------------------
    | Eloquent Relationships
    |--------------------------------------------------------------------------
    */

    /**
     * Get the address of this round
     *
     * @return Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function address()
    {
        return $this->belongsTo('App\Models\Address');
    }

    /**
     * Get the company that this round belongs to
     *
     * @return Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function company()
    {
        return $this->belongsTo('App\Models\Company');
    }

    /**
     * Get the jobs belonging to this round
     *
     * @return Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function jobs()
    {
        return $this->hasMany(Job::class);
    }

    /**
     * Get the vendor that this round belongs to
     *
     * @return Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function vendor()
    {
        return $this->belongsTo('App\Models\Vendor');
    }

    /**
     * Get the subcontractor that this round belongs to
     *
     * @return Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function subcontractor()
    {
        return $this->belongsTo('App\Models\Subcontractor');
    }

    /**
     * Get the offers on this round
     *
     * @return Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function offers()
    {
        return $this->hasMany('App\Models\Offer');
    }

    /**
     * Get all of the round's uploads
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
     * Get the jobs associated with the round based on a specified ID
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

    /**
     * Load all required relationships with only necessary content.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeLoadRelations($query, $relations)
    {
        return $query->with($relations);
    }

    /*
    |--------------------------------------------------------------------------
    | Accessors & Mutators
    |--------------------------------------------------------------------------
    */

    /**
     * Get the round's status
     *
     * @return string
     */
    public function getStatusAttribute($value)
    {
        return ucfirst($value);
    }

    /**
     * Get the rounds's canceled status
     *
     * @return string
     */
    public function getIsCancelledAttribute()
    {
        return $this->getOriginal('status') == 'cancelled' ? true : false;
    }

    /**
     * Get the rounds's paused status
     *
     * @return string
     */
    public function getIsPausedAttribute()
    {
        return $this->getOriginal('status') == 'paused' ? true : false;
    }

    /**
     * Get the round's new status
     *
     * @return string
     */
    public function getIsNewAttribute()
    {
        return $this->getOriginal('status') == 'new' ? true : false;
    }

    /**
     * Get the round's active status
     *
     * @return string
     */
    public function getIsActiveAttribute()
    {
        return $this->getOriginal('status') == 'active' ? true : false;
    }

    /*
    |--------------------------------------------------------------------------
    | Static & Helper Methods
    |--------------------------------------------------------------------------
    */

    /**
     * Activate this round
     *
     * @return boolean
     */
    public function activate()
    {
        return $this->fill(['status' => 'active'])->save();
    }

    /**
     * Cancel this round
     *
     * @return boolean
     */
    public function cancel()
    {
        return $this->fill(['status' => 'cancelled'])->save();
    }

    /**
     * Pause this round
     *
     * @return boolean
     */
    public function pause()
    {
        return $this->fill(['status' => 'paused'])->save();
    }

    /**
     * Assign this round
     *
     * @return boolean
     */
    public function assign(Subcontractor $subcontractor)
    {
        return $this->fill(['subcontractor_id' => $subcontractor->id])->save();
    }
}
