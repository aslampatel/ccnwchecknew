<?php

namespace App\Http\Controllers\Admin\v2\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\v2\User\Vendor\StoreVendorRequest;
use App\Models\Company;
use App\Models\Role;
use App\Models\User;
use App\Repositories\Backend\AddressRepository;
use App\Repositories\Backend\RoundRepository;
use App\Repositories\Backend\SubcontractorRepository;
use App\Repositories\Backend\VendorRepository;

class VendorController extends Controller
{
    //
    private $vendorRepository;
    private $addressRepository;
    private $subcontractorRepository;
    private $roundRepository;

    public function __construct(VendorRepository $vendorRepository, AddressRepository $addressRepository, SubcontractorRepository $subcontractorRepository, RoundRepository $roundRepository)
    {
        $this->vendorRepository = $vendorRepository;
        $this->addressRepository = $addressRepository;
        $this->subcontractorRepository = $subcontractorRepository;
        $this->roundRepository = $roundRepository;
    }

    public function store(StoreVendorRequest $request, Company $company, User $user)
    {
        $vendor = $this->vendorRepository->createForUser([
            'rate' => 95,
            'vendor_name' => $request->get('vendor_name'),
            'address' => request('address'),
        ], $company, $user);

        // detach from all rounds 
        foreach ($user->subcontractor->rounds as $round) {
            $this->roundRepository->update($round, [
                'subcontractor_id' => null,
                'subcontractor_share' => null,
                // 'subcontractor_sort_id' => null,
            ]);
        }
        // remove the subcontractor of the user
        $this->subcontractorRepository->deleteById($user->subcontractor->id);

        // set user role to vendor
        $user->roles()->sync(Role::where('name', 'vendor')->first()->id);

        return response()->json($vendor, 201);
    }
}
