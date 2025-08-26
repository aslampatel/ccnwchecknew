<?php

namespace App\Http\Requests\JobRequests;

use App\Http\Requests\BaseRequests\BaseRequest;

class DetachRule extends BaseRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'id' => 'required|integer',
        ];
    }

    /**
     * Get the validation messages.
     *
     * @return array
     */
    public function messages()
    {
        return [];
    }
}
