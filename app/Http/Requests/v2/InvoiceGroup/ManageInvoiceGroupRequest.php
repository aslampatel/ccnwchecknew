<?php

namespace App\Http\Requests\v2\InvoiceGroup;

use Illuminate\Foundation\Http\FormRequest;

class ManageInvoiceGroupRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return $this->user()->hasRole(['owner', 'admin', 'manager']);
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
            'max_date' => ['required', 'date', 'after_or_equal:2020-06-01']
        ];
    }
}
