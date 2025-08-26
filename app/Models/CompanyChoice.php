<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Company;
use Illuminate\Validation\Rule;
use Auth;

class CompanyChoice extends Model
{
    /**
     * The attributes that are mass assignable
     *
     * @var array
     */
    protected $fillable = [
        'user_id',
        'company_id',
    ];

    /**
     * Choice validation rules
     *
     * @return array
     */
    public function rules()
    {
        // Get an instance of the user
        $user = Auth::user();
        // Get the user Role
        $role = $user->roles->first();
        // If the user is a manager
        if ($role->name == 'manager') {
            // Load the active organisation that have the manager as an
            // active user. Get the companies, within this organisation
            // that are active and have the manager as an active user
            $user = $user->load(['organisations' => function($query) {
                $query->where('organisations.is_active', TRUE)
                      ->where('organisation_user.is_active', TRUE)
                      ->with(['companies' => function($query) {
                          $query->where('companies.is_active', TRUE)
                                ->whereHas('users', function($query) {
                                    $query->where('users.id', Auth::id())
                                          ->where('company_user.is_active', TRUE);
                                });
                      }]);
            }]);
        }

        if ($role->name == 'admin') {
            // Load the active organisation that have the admin as an
            // active user. Get all the companies, within this organisation
            // regardless of the status
            $user = $user->load(['organisations' => function($query) {
                $query->where('organisations.is_active', TRUE)
                      ->where('organisation_user.is_active', TRUE)
                      ->with('companies');
            }]);
        }

        if ($role->name == 'owner') {
            // Load all the organisation that are owned by the owner.
            // Get all the companies, within these organisations regardless
            // of the status
            $user = $user->load(['organisations' => function($query) {
                $query->with('companies');
            }]);
        }

        // Get the company Ids to be validated
        $companyIds = $user->organisations->pluck('companies')->flatten()->pluck('id')->toArray();

        return [
            'company_id' => ['required', Rule::in($companyIds)],
        ];
    }

    /**
     * User validation messages
     *
     * @return array
     */
    public function messages()
    {
        return [
            'company_id.required' => 'Please select a company from the list',
            'company_id.in'       => 'Please select a valid company from the list',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Eloquent Relationships
    |--------------------------------------------------------------------------
    */

    /**
     * Get the organisations that this user belongs to
     *
     * @return Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function organisations()
    {
        return $this->belongsToMany('App\Models\Organisation')->withPivot('is_active');
    }

    /**
     * Get the user who made this company choice
     *
     * @return Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function user()
    {
        return $this->belongsTo('App\Models\User');
    }

    /**
     * Get the user who made this company choice
     *
     * @return Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function company()
    {
        return $this->belongsTo('App\Models\Company');
    }
}
