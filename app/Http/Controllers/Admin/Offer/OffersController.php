<?php

namespace App\Http\Controllers\Admin\Offer;

use App\Http\Controllers\BaseControllers\OffersBaseController;

class OffersController extends OffersBaseController
{
    /**
     * The name of the resource
     *
     * @return string
     */
    protected function resourceName() : string
    {
        return 'offers';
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
