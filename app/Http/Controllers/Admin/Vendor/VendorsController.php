<?php

namespace App\Http\Controllers\Admin\Vendor;

use App\Http\Controllers\BaseControllers\VendorsBaseController;

class VendorsController extends VendorsBaseController
{
    /**
     * The name of the resource
     *
     * @return string
     */
    protected function resourceName() : string
    {
        return 'vendors';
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
