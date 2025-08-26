<?php

namespace App\Http\Requests\BaseRequests;

use App\Http\Requests\BaseRequests\BaseRequest;
use App\Models\Offer;

class OfferRequest extends BaseRequest
{
    /**
     * Create a new request instance.
     *
     * @param  App\Models\Company
     * @param  App\Models\Address
     * @return void
     */
    public function __construct(Offer $offer)
    {
        // The validation rules
        $this->rules = $offer->rules();
        // The validation messages
        $this->messages = $offer->messages();
    }
}
