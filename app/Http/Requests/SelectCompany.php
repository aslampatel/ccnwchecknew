<?php

namespace App\Http\Requests;

use App\Http\Requests\BaseRequests\BaseRequest;
use App\Models\CompanyChoice;

class SelectCompany extends BaseRequest
{
    /**
     * Create a new request instance.
     *
     * @return void
     */
    public function __construct(CompanyChoice $choice)
    {
        // The validation rules
        $this->rules = $choice->rules();
        // The validation messages
        $this->messages = $choice->messages();
    }
}
