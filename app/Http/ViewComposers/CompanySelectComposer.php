<?php

namespace App\Http\ViewComposers;

use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Models\CompanyChoice;
use Auth;

class CompanySelectComposer
{
    /**
     * The user making the request
     *
     * @var App\Models\User
     */
    private $user;

    /**
     * The role of the user making the request
     *
     * @var App\Models\Role
     */
    private $role;

    /**
     * Create a new view composer instance.
     *
     * @param  Illuminate\Http\Request $request
     * @return void
     */
    public function __construct(Request $request)
    {
        $this->user = $request->user();
        $this->role = $request->user()->roles->first();
    }

    /**
     * Bind data to the view
     *
     * @param View $view
     * @return void
     */
    public function compose(View $view)
    {
        // Get the data to be sent to the views
        $data = $this->getViewData();
        // Send the data to the view
        $view->with($data);
    }

    /**
     * Get the data to be sent to the view based on the
     * current route name.
     *
     * @param  string $routeName
     * @return Illuminate\Database\Eloquent\Builder
     */
    protected function getViewData(string $routeName = null)
    {
        // If the user is a manager
        if ($this->role->name === 'manager') {
            // Load the active organisation that have the manager as an
            // active user. Get the companies, within this organisation
            // that are active and have the manager as an active user
            $user = $this->user->load(['organisations' => function($query) {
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

        if ($this->role->name === 'admin') {
            // Load the active organisation that have the admin as an
            // active user. Get all the companies, within this organisation
            // regardless of the status
            $user = $this->user->load(['organisations' => function($query) {
                $query->where('organisations.is_active', TRUE)
                      ->where('organisation_user.is_active', TRUE)
                      ->with('companies');
            }]);
        }

        if ($this->role->name === 'owner') {
            // Load all the organisation that are owned by the owner.
            // Get all the companies, within these organisations regardless
            // of the status
            $user = $this->user->load(['organisations' => function($query) {
                $query->with('companies');
            }]);
        }

        if ($this->role->name === 'vendor') {
            $user = $this->user->load(['vendor.company']);
            $company = $user->vendor->company;
            return compact('company');
        }

        if ($this->role->name === 'subcontractor') {
            $user = $this->user->load(['subcontractor.vendor.company']);
            $company = $user->subcontractor->vendor->company;
            return compact('company');
        }

        if ($this->role->name === 'client-admin') {
            $user = $this->user->load(['clientUser.company']);
            $company = $user->clientUser->company;
            return compact('company');
        }

        // Get the user's company choice if they made one
        $companyChoice = Auth::user()->companychoice;

        $companyId = $companyChoice ? $companyChoice->company_id : null;

        return compact('companyId');
    }
}
