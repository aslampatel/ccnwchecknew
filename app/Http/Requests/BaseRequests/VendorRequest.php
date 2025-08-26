<?php

namespace App\Http\Requests\BaseRequests;

use App\Http\Requests\BaseRequests\BaseRequest;
use App\Models\Vendor;
use App\Models\Address;
use App\Models\User;
use Illuminate\Http\Request;

class VendorRequest extends BaseRequest
{
    /**
     * Create a new request instance.
     *
     * @param  Illuminate\Http\Request
     * @param  App\Models\User
     * @param  App\Models\Vendor
     * @param  App\Models\Address
     * @return void
     */
    public function __construct(Request $request, User $user, Vendor $vendor, Address $address)
    {
        // The validation rules       
        $userId = $request->get('user_id', null);
        $this->rules = $user->rules($userId) + $vendor->rules() + $address->rules();

        // The validation messages
        $this->messages = $user->messages() + $vendor->messages() + $address->messages();
    }
}
