<?php


namespace App\Http\Controllers\Admin\v2\Company;

use App\Http\Controllers\Controller;
use App\Http\Requests\v2\Vendor\ManageVendorRequest;
use App\Models\Company;
use App\Models\Vendor;

class VendorController extends Controller
{

    public function index(ManageVendorRequest $request, Company $company)
    {
        $vendors = Vendor::where('company_id', $company->id)
            ->has('user')
            ->where(function ($q) use ($request) {
                $q->where('vendor_name', 'like', "%{$request->get('query')}%")
                    ->orWhere('business_name', 'like', "%{$request->get('query')}%")
                    ->orWhere('id', 'like', "%{$request->get('query')}%")
                    ->orWhereHas('user', function ($q1) use ($request) {
                        $q1->where('first_name', "%{$request->get('query')}%")
                            ->orWhere('last_name', "%{$request->get('query')}%")
                            ->orWhere('email', "%{$request->get('query')}%");
                    });
            })
            ->with(['user'])
            ->paginate(50);

        return $vendors;
    }
}
