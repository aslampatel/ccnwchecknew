<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;
use Auth;
use Illuminate\Database\Eloquent\SoftDeletes;

class Offer extends Model
{
    use SoftDeletes;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'offers';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'round_id',
        'vendor_id',
        'status',
        'notes',
        'reject_reason'
    ];

    /**
     * Offer validation rules
     *
     * @return array
     */
    public function rules()
    {
        // Get the vendors in the selected user's company
        $vendors = Vendor::where('company_id', Auth::user()->companyChoice->company_id)
            ->where('is_active', true)
            ->pluck('id')
            ->toArray();

        return [
            'offer.vendor_ids' => 'required',
            'offer.vendor_ids.*' => ['required', Rule::in($vendors)],
        ];
    }

    /**
     * Client validation messages
     *
     * @return array
     */
    public function messages()
    {
        return [
            'offer.vendor_ids.required' => 'Please select a vendor to make the offer to',
            'offer.vendor_ids.*.in'     => 'Please select a vendor from the list',
            'offer.vendor_ids.*.unique' => 'You have already made this offer to some of the users',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Eloquent Relationships
    |--------------------------------------------------------------------------
    */

    /**
     * Get the job that this offer belongs to
     *
     * @return Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function job()
    {
        return $this->belongsTo('App\Models\Job');
    }

    /**
     * Get the round that this offer belongs to
     *
     * @return Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function round()
    {
        return $this->belongsTo('App\Models\Round');
    }

    /**
     * Get the vendors that have been offered this offer
     *
     * @return Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function vendor()
    {
        return $this->belongsTo('App\Models\Vendor');
    }

    /*
    |--------------------------------------------------------------------------
    | Accessors & Mutators
    |--------------------------------------------------------------------------
    */

    /**
     * Get the offers's accepted status.
     *
     * @return boolean
     */
    public function getIsAcceptedAttribute()
    {
        return $this->status == 'accepted' ? true : false;
    }


    /**
     * Get the offers's pending status.
     *
     * @return boolean
     */
    public function getIsPendingAttribute()
    {
        return $this->status == 'pending' ? true : false;
    }

    /**
     * Get the offers's assigned status.
     *
     * @return boolean
     */
    public function getIsAssignedAttribute()
    {
        return $this->status == 'assigned' ? true : false;
    }

    /*
    |--------------------------------------------------------------------------
    | Static & Helper Methods
    |--------------------------------------------------------------------------
    */

    /**
     * Reject this Offer
     *
     * @return boolean
     */
    public function reject()
    {
        return $this->fill(['status' => 'rejected'])->save();
    }

    /**
     * Accept this Offer
     *
     * @return boolean
     */
    public function accept()
    {
        return $this->fill(['status' => 'accepted'])->save();
    }

    /**
     * Assign this Offer
     *
     * @return boolean
     */
    public function assign()
    {
        return $this->fill(['status' => 'assigned'])->save();
    }
}
