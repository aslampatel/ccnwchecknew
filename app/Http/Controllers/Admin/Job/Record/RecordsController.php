<?php

namespace App\Http\Controllers\Admin\Job\Record;

use App\Http\Controllers\BaseControllers\RecordsBaseController;

class RecordsController extends RecordsBaseController
{
    /**
     * The name of the resource
     *
     * @return string
     */
    protected function resourceName() : string
    {
        return 'jobs.records';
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
