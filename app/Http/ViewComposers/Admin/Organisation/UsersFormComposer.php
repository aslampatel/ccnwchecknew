<?php

namespace App\Http\ViewComposers\Admin\Organisation;

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Models\Organisation;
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
    private $organisation;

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
        // Store the admin Id
        $userId = $request->userId;
        // Get the organisation with the admin user to be edited and their role
        $this->organisation = Organisation::where('id', $request->organisationId)
            ->with(['users' => function ($query) use ($userId) {
                $query->where('users.id', $userId)
                    ->with('roles');
            }])
            ->first();
        // Get a collection of roles to be used in the form
        $this->roles = Role::whereIn('name', ['admin'])->get();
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
        // The organisation
        $organisation = $this->organisation;
        // The user being edited
        $user = $this->organisation->users->first();

        if ($user) $user->load('companies');
        // The roles
        $roles = $this->roles;

        switch ($routeName) {
            case 'admin.organisations.users.edit':
                // The user's role
                $userRole = $user->roles->first();
                return compact('organisation', 'roles', 'user', 'userRole');
            case 'admin.organisations.users.show':
                // The user's role
                $userRole = $user->roles->first();
                // Check if the user is editable
                $editable = $organisation->getOriginal('is_active')
                    && $user->getOriginal('is_active');
                return compact('organisation', 'user', 'userRole', 'editable');
        }
    }
}
