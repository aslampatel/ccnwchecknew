<?php

namespace App\Http\Controllers\Admin\Client;

use App\Http\Controllers\BaseControllers\ClientsBaseController;

class ClientsController extends ClientsBaseController
{
    /**
     * The name of the resource
     *
     * @return string
     */
    protected function resourceName() : string
    {
        return 'clients';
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
