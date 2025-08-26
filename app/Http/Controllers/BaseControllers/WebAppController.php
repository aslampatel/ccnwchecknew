<?php

namespace App\Http\Controllers\BaseControllers;

use App\Http\Controllers\Controller;

abstract class WebAppController extends Controller
{
    /**
     * Create a new controller instance
     *
     * @return void
     */
    public function __construct()
    {
        // Check that the user is authorised, active, and has selected a company
        $this->middleware(['auth', 'isActive', 'choice', 'userIsActive']);
    }

    /**
     * Builds the full route name that will be used in redirection.
     *
     * @param  string $subroute
     * @return string
     */
    protected function getFullRouteName($subroute) : string
    {
        // Get the user role
        $userRole = $this->userRole();
        // Get the resource name
        $resourceName = $this->resourceName();
        // Build the full route name
        return "{$userRole}.{$resourceName}.{$subroute}";
    }

    /**
     * The name of the resource
     *
     * @return string
     */
    abstract protected function resourceName() : string;

    /**
     * The role of the user using the controller
     *
     * @return string
     */
    abstract protected function userRole() : string;
}
