<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\InviteCreate;
use Illuminate\Http\Request;
use App\Models\Organisation;
use App\Models\Invite;
use App\Events\InviteCreated;
use App\Http\Controllers\BaseControllers\InvitesBaseController;

class InvitesController extends InvitesBaseController
{
    /**
     * The name of the resource
     *
     * @return string
     */
    protected function resourceName() : string
    {
        return '';
    }

    /**
     * The role of the user using the controller
     *
     * @return string
     */
    protected function userRole() : string
    {
        return '';
    }
}
