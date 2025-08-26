<?php

namespace App\Http\Requests;

use App\Http\Requests\BaseRequests\BaseRequest;
use App\Models\User;

class UserCreate extends BaseRequest
{
    /**
     * Create a new request instance.
     *
     * @return void
     */
    public function __construct(User $user)
    {
        // The validation rules
        $this->rules = $user->rules();
        // The validation messages
        $this->messages = $user->messages();
    }
}
