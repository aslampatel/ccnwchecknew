<?php

namespace App\Http\Requests\BaseRequests;

use App\Http\Requests\BaseRequests\BaseRequest;
use App\Models\Client;
Use App\Models\Address;

class ClientRequest extends BaseRequest
{
    /**
     * Create a new request instance.
     *
     * @param  App\Models\Company
     * @param  App\Models\Address
     * @return void
     */
    public function __construct(Client $client, Address $address)
    {
        // The validation rules
        $this->rules = $client->rules() + $address->rules();
        // The validation messages
        $this->messages = $client->messages() + $address->messages();
    }
}
