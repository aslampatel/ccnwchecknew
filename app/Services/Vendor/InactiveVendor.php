<?php

namespace App\Services\Vendor;

use App\Jobs\Vendor\ActivateVendor;
use App\Jobs\Vendor\DeactivateVendor;
use App\Models\Vendor;

class InactiveVendor
{
    protected $vendor;

    public function __construct(Vendor $vendor)
    {
        $this->vendor = $vendor;
    }


    public function deactivate()
    {
        dispatch((new DeactivateVendor($this->vendor))->onConnection('redis'));
    }


    public function activate()
    {
        dispatch((new ActivateVendor($this->vendor))->onConnection('redis'));
    }
}
