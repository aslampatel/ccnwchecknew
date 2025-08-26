<?php


namespace App\Http\Controllers\Admin\v2\Vendor;

use App\Http\Controllers\Controller;
use App\Http\Requests\v2\Vendor\ManageVendorRequest;
use App\Models\Vendor;

class VendorController extends Controller
{

    public function show(ManageVendorRequest $request, Vendor $vendor)
    {
        return $vendor->load('user');
    }
}
