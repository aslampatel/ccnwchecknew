<?php

namespace App\Http\Requests\BaseRequests;

use App\Http\Requests\BaseRequests\BaseRequest;
use App\Models\Round;
Use App\Models\Address;

class RoundRequest extends BaseRequest
{
    /**
     * Create a new request instance.
     *
     * @param  App\Models\Company
     * @param  App\Models\Address
     * @return void
     */
    public function __construct(Round $round, Address $address)
    {
        // The validation rules
        $this->rules = $round->rules() + $address->rules();
        // The validation messages
        $this->messages = $round->messages() + $address->messages();
    }
}
