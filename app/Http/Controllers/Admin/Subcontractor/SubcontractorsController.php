<?php

namespace App\Http\Controllers\Admin\Subcontractor;

use App\Http\Controllers\BaseControllers\SubcontractorsBaseController;

class SubcontractorsController extends SubcontractorsBaseController
{
    /**
     * The name of the resource
     *
     * @return string
     */
    protected function resourceName() : string
    {
        return 'subcontractors';
    }

    /**
     * The role of the user using the controller
     *
     * @return string
     */
    protected function userRole() : string
    {
        return 'admin';
    }
}
