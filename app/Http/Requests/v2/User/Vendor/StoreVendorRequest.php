<?php

namespace App\Http\Requests\v2\User\Vendor;

use Illuminate\Foundation\Http\FormRequest;

class StoreVendorRequest extends FormRequest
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
            'vendor_name' => ['required'],
            'address.address_line_1' => ['required'],
            'address.address_line_2' => ['nullable',],
            'address.postcode' => ['required',],
            'address.state' => ['required',],
            'address.country_code' => ['required',],
        ];
    }
}
