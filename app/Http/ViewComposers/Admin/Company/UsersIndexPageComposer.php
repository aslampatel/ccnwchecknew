<?php

namespace App\Http\ViewComposers\Admin\Company;

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Models\Company;
use App\Models\Role;
use Illuminate\View\View;
use App\Models\User;
use Auth;

class UsersIndexPageComposer
{
    /**
     * Store the company instance
     *
     * @var App\Models\Organisation
     */
    private $company;

    /**
     * Store the roles collection
     *
     * @var Illuminate\Database\Eloquent\Collection
     */
    private $roles;

    /**
     * Create a new view composer instance.
     *
     * @param  Illuminate\Http\Request $request
     * @return void
     */
    public function __construct(Request $request)
    {
        // Get the organisation with admin users
        $this->company = Company::where('id', $request->companyId)
                                ->with(['organisation' => function($query) {
                                    $query->withTrashed();
                                }])
                                ->with(['invites' => function($query) {
                                    return $query->whereRoleId(Role::whereName('manager')->first()->id);
                                }])
                                ->withUsersByRole(['manager'])
                                ->first();
        // Get a collection of roles to be used in the form
        $this->roles = Role::whereIn('name', ['manager'])->get();
    }

    /**
     * Bind data to the view
     *
     * @param View $view
     * @return void
     */
    public function compose(View $view)
    {
        // Get the current route name
        $currentRoute = Route::currentRouteName();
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
        // The company
        $company = $this->company;
        // The organisation
        $organisation = $company->organisation;
        // The company managers
        $users = $company->users;
        // The owner
        $managers = $company->users;
        // The invites
        $invites = $company->invites;
        // The roles to choose from
        $roles = $this->roles;
        // Send all the data to the view
        return compact(
            'company',
            'organisation',
            'users',
            'managers',
            'invites',
            'roles'
        );
    }
}
