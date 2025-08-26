<?php

namespace App\Models;

use App\Models\Traits\VendorForecast;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Venturecraft\Revisionable\RevisionableTrait;

class Vendor extends Model
{
    use SoftDeletes, RevisionableTrait, VendorForecast;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'vendors';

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
        'company_id',
        'user_id',
        'address_id',
        'abn',
        'is_active',
        'rate',
        'rate_plus',
        'gst',
        'aworka_slug',
        "auto_accept",
        'business_name',
        'tax_rate',
        'aworka_json',
        'vendor_name',
        'fixed_rate',
        'use_fixed_rate',
        'xero_contact_id',
        'is_using_app'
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
     * Client validation rules
     *
     * @return array
     */
    public function rules()
    {
        return [
            'vendor.abn' => 'required|string|max:255',
            'vendor.xero_contact_id' => ['nullable', 'string'],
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
            'vendor.abn.required' => 'Please provide an ABN number for the client',
            'vendor.abn.max' => 'The vendor ABN can\'t exceed 255 characters',
            'vendor.use_fixed_rate'  => ['nullable',],
            'vendor.fixed_rate'      => ['nullable', 'numeric']
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Eloquent Relationships
    |--------------------------------------------------------------------------
    */

    /**
     * Get the address of this vendor
     *
     * @return Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function address()
    {
        return $this->belongsTo('App\Models\Address');
    }

    /**
     * Get the user belonging to this vendor
     *
     * @return Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function user()
    {
        return $this->belongsTo('App\Models\User');
    }

    /**
     * Get the company of this vendor
     *
     * @return Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function company()
    {
        return $this->belongsTo('App\Models\Company');
    }

    /**
     * Get the rounds that this vendor owns
     *
     * @return Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function rounds()
    {
        return $this->hasMany('App\Models\Round');
    }

    /**
     * Get the vendorInvoices that this vendor owns
     *
     * @return Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function vendorInvoices()
    {
        return $this->hasMany('App\Models\VendorInvoice');
    }

    /**
     * Get the jobs that this vendor owns
     *
     * @return Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function jobs()
    {
        return $this->hasMany('App\Models\Job');
    }

    /**
     * Get the offers that this vendor has
     *
     * @return Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function offers()
    {
        return $this->hasMany('App\Models\Offer');
    }

    /**
     * Get all of the vendor's uploads
     */
    public function attachments()
    {
        return $this->morphMany('App\Models\Attachment', 'attachable');
    }

    /**
     * Get the subcontractor hired by this vendor
     *
     * @return Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function subcontractors()
    {
        return $this->hasMany('App\Models\Subcontractor');
    }


    public function chargeRates()
    {
        return $this->hasMany(ChargeRate::class)->latest();
    }


    public function chargeRateValues()
    {
        return $this->hasMany(ChargeRateValue::class);
    }


    public function nextMonthForecasts()
    {
        return $this->hasMany(NextMonthForecast::class);
    }


    public function forecasts()
    {
        return $this->hasMany(Forecast::class);
    }


    public function records()
    {
        return $this->hasMany(Record::class);
    }


    public function jobDates()
    {
        return $this->hasMany(JobDate::class);
    }

    /*
    |--------------------------------------------------------------------------
    | Accessors & Mutators
    |--------------------------------------------------------------------------
    */

    /**
     * Get the vendor's status.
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
     * Activate this Vendor
     *
     * @return boolean
     */
    public function activate()
    {
        return $this->fill(['is_active' => true])->save();
    }

    /**
     * Cancel this Vendor
     *
     * @return boolean
     */
    public function deactivate()
    {
        return $this->fill(['is_active' => false])->save();
    }
}
