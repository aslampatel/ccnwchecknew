<?php

namespace App\Http\Requests\BaseRequests;

use App\Http\Requests\BaseRequests\BaseRequest;
use App\Models\Entity;
Use App\Models\Address;

class EntityRequest extends BaseRequest
{
    /**
     * Create a new request instance.
     *
     * @param  App\Models\Company
     * @param  App\Models\Address
     * @return void
     */
    public function __construct(Entity $entity, Address $address)
    {
        // The validation rules
        $this->rules = $entity->rules() + $address->rules();
        // The validation messages
        $this->messages = $entity->messages() + $address->messages();
    }
}
