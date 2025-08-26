<?php

namespace App\Http\Controllers\Admin\Entity\Job;

use App\Http\Controllers\BaseControllers\JobsBaseController;

class JobsController extends JobsBaseController
{
    /**
     * The name of the resource
     *
     * @return string
     */
    protected function resourceName() : string
    {
        return 'entities.jobs';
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
