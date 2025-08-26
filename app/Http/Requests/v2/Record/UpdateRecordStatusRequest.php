<?php

namespace App\Http\Requests\v2\Record;

use Illuminate\Foundation\Http\FormRequest;

class UpdateRecordStatusRequest extends FormRequest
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
            //
            'status' => ['required', 'string']
        ];
    }
}
