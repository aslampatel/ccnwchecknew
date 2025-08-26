<?php

namespace App\Http\Controllers\Admin\v2\Vendor\Subcontractor;


use App\Http\Controllers\Controller;
use App\Models\Vendor;
use App\Repositories\Backend\SubcontractorRepository;
use App\Repositories\Backend\VendorRepository;
use Request;
use Yajra\DataTables\DataTables;

class SubcontractorController extends Controller
{
    private $vendorRepository;
    private $subcontractorRepository;

    public function __construct(VendorRepository $vendorRepository, SubcontractorRepository $subcontractorRepository)
    {
        $this->subcontractorRepository = $subcontractorRepository;
        $this->vendorRepository = $vendorRepository;
    }


    public function index(Request $request, Vendor $vendor)
    {
        return DataTables::of($vendor->subcontractors()
            ->with(['user']))
            ->toJson();
    }
}
