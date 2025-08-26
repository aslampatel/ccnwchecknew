<?php

namespace App\Http\Requests\OrganisationRequests;

use App\Http\Requests\BaseRequests\BaseRequest;
use App\Models\Organisation;

class OrganisationCreate extends BaseRequest
{
    /**
     * Create a new request instance.
     *
     * @return void
     */
    public function __construct(Organisation $organisation)
    {
        // The validation rules
        $this->rules = $organisation->rules();
        // The validation messages
        $this->messages = $organisation->messages();
    }
}
