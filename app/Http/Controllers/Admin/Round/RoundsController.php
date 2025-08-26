<?php

namespace App\Http\Controllers\Admin\Round;

use App\Http\Controllers\BaseControllers\RoundsBaseController;
use App\Models\Round;
use App\Models\Vendor;

class RoundsController extends RoundsBaseController
{
    /**
     * The name of the resource
     *
     * @return string
     */
    protected function resourceName(): string
    {
        return 'rounds';
    }

    /**
     * The role of the user using the controller
     *
     * @return string
     */
    protected function userRole(): string
    {
        return 'admin';
    }

    public function showMap()
    {

        $rounds = Round::get();
        $vendors = Vendor::get();

        return view('includes.maps.rounds.map', compact('rounds', 'vendors'));
    }
}
