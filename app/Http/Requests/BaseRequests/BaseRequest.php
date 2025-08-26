<?php

namespace App\Http\Requests\BaseRequests;

use Illuminate\Foundation\Http\FormRequest;

class BaseRequest extends FormRequest
{
    /**
     * The rules
     *
     * @var Illuminate\Database\Eloquent\Model
     */
    protected $rules;

    /**
     * The messages
     *
     * @var Illuminate\Database\Eloquent\Model
     */
    protected $messages;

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
        return $this->rules ?: [];
    }

    /**
     * Get the validation messages.
     *
     * @return array
     */
    public function messages()
    {
        return $this->messages ?: [];
    }
}
