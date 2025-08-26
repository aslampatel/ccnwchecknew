<?php

namespace App\Http\Requests\CompanyRequests;

use App\Http\Requests\BaseRequests\BaseRequest;
use App\Models\Company;
use App\Models\Address;

class CompanyUpdate extends BaseRequest
{
    /**
     * Create a new request instance.
     *
     * @param  App\Models\Company
     * @param  App\Models\Address
     * @return void
     */
    public function __construct(Company $company, Address $address)
    {
        // The validation rules
        $this->rules = $company->rules() + $address->rules();
        // The validation messages
        $this->messages = $company->messages() + $company->messages();
    }
}
