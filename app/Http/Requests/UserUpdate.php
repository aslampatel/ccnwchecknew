<?php

namespace App\Http\Requests;

use App\Http\Requests\BaseRequests\BaseRequest;
use Illuminate\Http\Request;
use App\Models\User;

class UserUpdate extends BaseRequest
{
    /**
     * Create a new request instance.
     *
     * @return void
     */
    public function __construct(Request $request, User $user)
    {
        // The validation rules
        $this->rules = $user->rules($request->userId);
        // The validation messages
        $this->messages = $user->messages();
    }
}
