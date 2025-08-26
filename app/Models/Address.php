<?php

namespace App\Models;

use Illuminate\Validation\Rule;
use App\Http\Services\CountryService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Venturecraft\Revisionable\RevisionableTrait;

class Address extends Model
{
    use SoftDeletes, RevisionableTrait;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'addresses';

    /**
     * Enable the storing of model creation as revision
     *
     * @var boolean
     */
    protected $revisionCreationsEnabled = false;

    /**
     * The attributes that should be mutated to dates.
     *
     * @var array
     */
    protected $dates = ['deleted_at'];

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'address_line_1',
        'address_line_2',
        'suburb',
        'postcode',
        'state',
        'country_code',
        'lat',
        'lng',
        'address_payload',
        'google_address_payload',
        'address_hash_id',
    ];

    protected $appends = ['full_address', 'address_payload_constructed'];

    /**
     * Address validation rules
     *
     * @return array
     */
    public function rules()
    {
        // Create a new instance of the country service
        $countryService = new CountryService();
        // Get all the country codes
        $countryCodes = array_keys($countryService->getCountries());
        // Return all the validation rules
        return [
            'address.address_line_1'  => 'nullable|max:255',
            'address.address_line_2'  => 'nullable|sometimes|max:255',
            'address.suburb'          => 'nullable|max:255',
            'address.postcode'        => 'nullable|max:255',
            'address.state'           => 'nullable|max:255',
            'address.country_code'    => ['nullable', Rule::in($countryCodes)],
        ];
    }

    /**
     * Address validation messages
     *
     * @return array
     */
    public function messages()
    {
        return [
            'address.address_line_1.max'       => 'The address line 1 can\'t exceed 255 characters.',
            'address.address_line_2.max'       => 'The address line 2 can\'t exceed 255 characters.',
            'address.suburb.max'               => 'The suburb can\'t exceed 255 characters.',
            'address.postcode.max'             => 'The postcode can\'t exceed 255 characters.',
            'address.state.max'                => 'The state can\'t exceed 255 characters.',
            'address.country_code.required'    => 'Please specify a country',
            'address.country_code.in'          => 'Please select a valid country from the list.',
        ];
    }


    protected function getFullAddressAttribute()
    {
        return $this->getAddressString();
    }

    /*
    |--------------------------------------------------------------------------
    | Eloquent Relationships
    |--------------------------------------------------------------------------
    */

    /**
     * Get the company that belongs to this address
     *
     * @return Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function company()
    {
        return $this->hasOne('App\Models\Company');
    }

    /**
     * Get the client that belongs to this address
     *
     * @return Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function client()
    {
        return $this->hasOne('App\Models\Client');
    }

    /**
     * Get the entity that belongs to this address
     *
     * @return Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function entity()
    {
        return $this->hasOne('App\Models\Entity');
    }

    /**
     * Get the vendor that belongs to this address
     *
     * @return Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function vendor()
    {
        return $this->hasOne('App\Models\Vendor');
    }

    /**
     * Get the round that belongs to this address
     *
     * @return Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function round()
    {
        return $this->hasOne('App\Models\Round');
    }

    /**
     * Get the job that belongs to this address
     *
     * @return Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function job()
    {
        return $this->hasOne('App\Models\Job');
    }

    /*
    |--------------------------------------------------------------------------
    | Accessors & Mutators
    |--------------------------------------------------------------------------
    */

    public function getCountryAttribute()
    {
        // Create a new instance of the country service
        $countryService = new CountryService();
        // Return the country name
        return $countryService->getCountryByCode($this->country_code);
    }

    public function getAddressString()
    {
        $addStr = (!empty($this->address_line_1) ? "{$this->address_line_1}, " : '') . (!empty($this->address_line_2) ? "{$this->address_line_2}, " : '');
        if (!empty($this->suburb)) $addStr = $addStr . "{$this->suburb}, ";
        if (!empty($this->postcode)) $addStr = $addStr .  "{$this->postcode}, ";
        if (!empty($this->state)) $addStr = $addStr .  "{$this->state}, ";
        $addStr = $addStr . "{$this->getCountryAttribute()}";
        return $addStr;
    }


    public function getAddressPayloadConstructedAttribute(): string
    {
        if (!empty($this->address_payload)) return implode(' ', json_decode($this->address_payload, true));
        return '';
    }
}
