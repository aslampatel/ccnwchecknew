<?php

namespace App\Http\ViewComposers;

use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Models\Role;

class RolesComposer
{
    /**
     * A collection of all the roles in the company
     *
     * @var Illuminate\Database\Eloquent\Collection
     */
    private $roles;

    /**
     * Create a new view composer instance.
     *
     * @param  App\Http\Services\CountryService
     * @return void
     */
    public function __construct(Request $request)
    {
        // Get a collection of roles to be used in the form
        $this->roles = Role::whereIn('name', ['vendor'])->get();
    }

    /**
     * Bind data to the view
     *
     * @param View $view
     * @return void
     */
    public function compose(View $view)
    {
        // Send the data to the view
        $view->with('roles', $this->roles);
    }
}
