<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Model;
use App\Http\Services\CurrencyService;
use App\Http\Services\CountryService;
use Illuminate\Validation\Rule;
use App\Models\Organisation;
use App\Models\Address;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;

class Company extends Model
{
    use SoftDeletes;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'companies';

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
        'organisation_id',
        'address_id',
        'name',
        'country',
        'currency',
        'abn',
        'is_active',
        'logo',
        'tax',
        'acc_no',
        'xero_consumer_key',
        'xero_consumer_secret',
        'website',
        'contact_email',
        'phone',
        'fax',
        'bank_bsb',
        'bank_acc_no',
        'logo_filepath',
        'swift_code',
        'xero_tenant_id',
    ];

    protected $appends = ['logo_filepath_url'];

    /**
     * Company validation rules
     *
     * @return array
     */
    public function rules()
    {
        // services
        $currencyService = new CurrencyService();
        $countryService = new CountryService();
        // Get all values
        $currencyCodes = array_keys($currencyService->getCurrencies());
        $countryCodes = array_keys($countryService->getCountries());
        // Return all the validation rules
        return [
            'company.name'     => 'required|string|max:255',
            'company.xero_tenant_id' => ['nullable', 'exists:xero_tenants,id'],
            'company.country'  => ['required', Rule::in($countryCodes)],
            'company.currency' => ['required', Rule::in($currencyCodes)],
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
            'company.name.required'     => 'Please give your company a name',
            'company.name.unique'       => 'A company with the same name already exists in this organisation',
            'company.name.string'       => 'Please make sure the company name is a valid string.',
            'company.name.max'          => 'The company name can\'t exceed 255 characters.',
            'company.country.required'  => 'Please select a country for your company.',
            'company.country.in'        => 'Please select a valid country of operation from the list.',
            'company.currency.required' => 'Please select a currency for your company.',
            'company.currency.in'       => 'Please select a valid currency from the list.',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Eloquent Relationships
    |--------------------------------------------------------------------------
    */

    /**
     * Get the all the users that are part of this company
     *
     * @return Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function users()
    {
        return $this->belongsToMany('App\Models\User')->withPivot('is_active');
    }

    /**
     * Get the organization that owns the company
     *
     * @return Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function organisation()
    {
        return $this->belongsTo('App\Models\Organisation');
    }

    /**
     * Get the address of this company
     *
     * @return Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function address()
    {
        return $this->belongsTo('App\Models\Address');
    }

    /**
     * Get the invitations sent out from this company
     *
     * @return Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function invites()
    {
        return $this->belongsToMany('App\Models\Invite');
    }

    /**
     * Get the clients belonging to this company
     *
     * @return Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function clients()
    {
        return $this->hasMany('App\Models\Client');
    }

    /**
     * Get all the choices that have this company selected
     *
     * @return Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function choices()
    {
        return $this->hasMany('App\Models\CompanyChoice');
    }

    /**
     * Get all the jobs that belong to this company
     *
     * @return Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function jobs()
    {
        return $this->hasMany('App\Models\Job');
    }

    /**
     * Get all the job frequencies that belong to this company
     *
     * @return Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function frequencyRules()
    {
        return $this->hasMany('App\Models\FrequencyRule');
    }

    /**
     * Get all the rounds belonging to this company
     *
     * @return Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function rounds()
    {
        return $this->hasMany('App\Models\Round');
    }

    /**
     * Get all the vendors belonging to this company
     *
     * @return Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function vendors()
    {
        return $this->hasMany('App\Models\Vendor');
    }

    /**
     * Get all the subcontractors belonging to this company
     *
     * @return Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function subcontractors()
    {
        return $this->hasMany('App\Models\Subcontractor');
    }

    /**
     * Get all of the company's uploads
     */
    public function attachments()
    {
        return $this->morphMany('App\Models\Attachment', 'attachable');
    }

    /**
     *  Get all the job types the company has added
     *
     */
    public function jobtypes()
    {
        return $this->hasMany('App\Models\JobType');
    }

    /*
    |--------------------------------------------------------------------------
    | Local Scopes
    |--------------------------------------------------------------------------
    */

    /**
     * Get the users associated with this company based on a role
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

    /**
     * Get the clients associated with this company based on a specified ID
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param  Array $ids
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeWithClientsById($query, array $ids)
    {
        $query->with(['clients' => function ($query) use ($ids) {
            $query->whereIn('id', $ids);
        }]);
    }

    /**
     * Get the frequency rules associated with this company based on a specified ID
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param  Array $ids
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeWithRulesById($query, array $ids)
    {
        $query->with(['frequencyRules' => function ($query) use ($ids) {
            $query->whereIn('id', $ids);
        }]);
    }

    /**
     * Get the vendors associated with this company based on a specified ID
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param  Array $ids
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeWithVendorsById($query, array $ids)
    {
        $query->with(['vendors' => function ($query) use ($ids) {
            $query->whereIn('id', $ids);
        }]);
    }

    /**
     * Get the rounds associated with this company based on a specified ID
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param  Array $ids
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeWithRoundsById($query, array $ids)
    {
        $query->with(['rounds' => function ($query) use ($ids) {
            $query->whereIn('id', $ids);
        }]);
    }

    /*
    |--------------------------------------------------------------------------
    | Accessors & Mutators
    |--------------------------------------------------------------------------
    */

    /**
     * Get the company's country name
     *
     * @param  string  $value
     * @return string
     */
    public function getCountryAttribute($value)
    {
        // Create a new instance of the country service
        $countryService = new CountryService();
        // Return the country name
        return $countryService->getCountryByCode($value);
    }

    /**
     * Get the company's currency
     *
     * @param  string  $value
     * @return string
     */
    public function getCurrencyAttribute($value)
    {
        // Create a new instance of the currency service
        $currencyService = new CurrencyService();
        // Return the country name
        return $currencyService->getCurrencyByCode($value);
    }

    /**
     * Get the company's status.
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
     * Activate this company
     *
     * @return boolean
     */
    public function activate()
    {
        return $this->fill(['is_active' => TRUE])->save();
    }

    /**
     * Deactivate this company
     *
     * @return boolean
     */
    public function deactivate()
    {
        return $this->fill(['is_active' => FALSE])->save();
    }


    public function getLogoFilepathUrlAttribute()
    {
        if (!empty($this->logo_filepath)) return Storage::disk('s3')->temporaryUrl($this->logo_filepath, Carbon::now()->addMinutes(10));
        else return null;
    }

    public function xeroTenant()
    {
        return $this->belongsTo(XeroTenant::class);
    }
}
