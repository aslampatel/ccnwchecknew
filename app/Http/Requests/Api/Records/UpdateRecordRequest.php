<?php

namespace App\Http\Requests\Api\Records;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class UpdateRecordRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return $this->user();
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
            'images.*' => ['file'],
            'signature_url' => ['file', 'nullable'],
            'exifs' => ['required', 'array'],

            'gps_coordinates' => ['nullable', 'array'],
            'gps_coordinates.*.latitude' => ['nullable', 'numeric'],
            'gps_coordinates.*.longitude' => ['nullable', 'numeric'],
            'resubmitted' => ['nullable',]
        ];
    }
}
