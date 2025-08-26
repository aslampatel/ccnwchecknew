<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Organisation;
use App\Models\XeroCode;
use App\Services\Xero\Modules\XeroAuthentication;
use Illuminate\Http\Request;

class XeroAuthenticationController extends Controller
{
    //

    public function authenticate(Request $request)
    {

        $data = $request->all();
        // $data['company_id'] = $data['state'];

        $xeroCode = XeroCode::create($data);

        // this will automatically seed the tokens and populate the tenants
        $xeroAuthService = new XeroAuthentication();
        $xeroAuthService->getToken($xeroCode);

        return redirect()->route('admin.companies.edit', ['organisationId' => Organisation::first()->id, 'companyId' => Company::first()->id]);
    }
}
