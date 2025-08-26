<?php

namespace App\Http\Controllers\Admin\Client\Entity;

use App\Http\Controllers\BaseControllers\EntitiesBaseController;

class EntitiesController extends EntitiesBaseController
{
    /**
     * The name of the resource
     *
     * @return string
     */
    protected function resourceName() : string
    {
        return 'clients.entities';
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
