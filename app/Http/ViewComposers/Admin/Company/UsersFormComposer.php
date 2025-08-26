<?php

namespace App\Http\ViewComposers\Admin\Company;;

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Models\Company;
use Illuminate\View\View;
use App\Models\User;
use App\Models\Role;
use Auth;

class UsersFormComposer
{
    /**
     * Store the organisation instance
     *
     * @var App\Models\Organisation
     */
    private $company;

    /**
     * Store the roles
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
        // Store the manager Id
        $userId = $request->userId;
        // Get the organisation with the manager user to be edited and their role
        $this->company = Company::where('id', $request->companyId)
            ->with(['users' => function ($query) use ($userId) {
                $query->where('users.id', $userId)
                    ->with('roles');
            }])
            ->with('organisation')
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
        $data = $this->getViewData($currentRoute);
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
    protected function getViewData(string $routeName)
    {
        // The company
        $company = $this->company;
        // The organisation
        $organisation = $company->organisation;
        // The user being edited
        $user = $this->company->users->first();

        if ($user) $user->load('companies');
        // The roles
        $roles = $this->roles;

        switch ($routeName) {
                // case 'admin.companies.users.create':
                //     return compact('company', 'organisation', 'roles');
            case 'admin.companies.users.edit':
                // The user's role
                $userRole = $user->roles->first();
                return compact('company', 'organisation', 'roles', 'user', 'userRole');
            case 'admin.companies.users.show':
                // The user's role
                $userRole = $user->roles->first();
                return compact('company', 'organisation', 'userRole', 'user');
        }
    }
}
