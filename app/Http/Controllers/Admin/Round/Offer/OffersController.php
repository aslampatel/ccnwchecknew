<?php

namespace App\Http\Controllers\Admin\Round\Offer;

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
        return 'rounds.offers';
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
