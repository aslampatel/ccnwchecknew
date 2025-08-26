<?php

namespace App\Http\Requests\v2\FrequencyRule;

use Illuminate\Foundation\Http\FormRequest;

class UpdateFrequencyRuleRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return $this->user()->hasRole(['admin', 'owner', 'manager']);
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
            'effective_from' => ['required', 'date'],
            'is_active' => ['required'],
        ];
    }
}
