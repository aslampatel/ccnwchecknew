<?php

namespace App\Http\Controllers\Admin\v2\VendorQueue;

use App\Http\Controllers\Controller;
use App\Http\Requests\v2\VendorQueue\CreateVendorQueueRequest;
use App\Http\Requests\v2\VendorQueue\ManageVendorQueueRequest;
use App\Models\Company;
use App\Models\VendorQueue;
use App\Models\Vendor;
use App\Repositories\Backend\VendorQueueRepository;
use Illuminate\Http\Request;


class VendorQueueController extends Controller
{
    /**
     * Store an instance of the currency service
     *
     * @var App\Repositories\Backend\VendorQueueRepository
     */
    private $vendorQueueRepository;

    /**
     * Create a new controller instance
     *
     * @return void
     */
    public function __construct(VendorQueueRepository $vendorQueueRepository)
    {
        // Check that the user is authorised, active, and has selected a company
        $this->vendorQueueRepository = $vendorQueueRepository;
    }
    /**
     * Show all of the specified resource in storage.
     *
     * @return view
     */
    public function index(ManageVendorQueueRequest $request, Company $company)
    {
        $vendorQueues = VendorQueue::whereHas('newVendor', function ($q) use ($company) {
            $q->where('company_id', $company->id);
        })->whereHas('currentVendor', function ($q) use ($company) {
            $q->where('company_id', $company->id);
        })
            ->get();

        return view('admin.vendorQueue.index', compact('vendorQueues', 'company'));
    }


    /**
     * Show the specified resource in storage.
     *
     * @return view
     */
    public function create(ManageVendorQueueRequest $request, Company $company)
    {
        $vendors = Vendor::where('company_id', $company->id)->get();

        return view('admin.vendorQueue.create', compact('vendors', 'company'));
    }

    /**
     * Store a newly created Vendor Queue in storage.
     
     * @param  \App\Requests\VendorQueueRequest\CreateVendorQueue $request
     * @return \Illuminate\Http\Response
     */
    public function store(CreateVendorQueueRequest $request, Company $company)
    {
        $vendorQueue = $this->vendorQueueRepository->create($request->only(
            'new_vendor_id',
            'current_vendor_id',
            'apply_from'
        ));

        return redirect()->route('admin.v2.companies.vendor_queues.index', ['company' => $company])
            ->with('success', trans('messages.vendorQueues.created'));
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function destroy(ManageVendorQueueRequest $request, Company $company, VendorQueue $vendorQueue)
    {
        $vendorQueue->delete();

        return redirect()->route('admin.v2.companies.vendor_queues.index', ['company' => $company])
            ->with('success', trans('messages.vendorQueues.deleted'));
    }
}
