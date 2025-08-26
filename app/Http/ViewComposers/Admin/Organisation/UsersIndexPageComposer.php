<?php

namespace App\Http\ViewComposers\Admin\Organisation;

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Models\Organisation;
use App\Models\Role;
use Illuminate\View\View;
use App\Models\User;
use Auth;

class UsersIndexPageComposer
{
    /**
     * Store the organisation instance
     *
     * @var App\Models\Organisation
     */
    private $organisation;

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
        $this->organisation = Organisation::where('id', $request->organisationId)
                                          ->withUsersByRole(['owner','admin'])
                                          ->with(['invites' => function($query) {
                                              return $query->whereRoleId(Role::whereName('admin')->first()->id);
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
        // The organisation
        $organisation = $this->organisation;
        // The owners and admins
        $users = $organisation->users;
        // The invites
        $invites = $organisation->invites;
        // The roles to choose from
        $roles = $this->roles;
        // Check if items are editable
        $editable = $organisation->getOriginal('is_active');
        // Send all the data to the view
        return compact('organisation', 'users', 'invites', 'roles', 'editable');
    }
}
