<?php

namespace App\Http\Requests\JobRequests;

use Illuminate\Foundation\Http\FormRequest;

class PausedJobRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'comments' => ['required'],
            'start_at' => ['required'],
        ];
    }
}
