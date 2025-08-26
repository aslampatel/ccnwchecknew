<?php

namespace App\Http\Requests\v2\Client;

use Illuminate\Foundation\Http\FormRequest;

class StoreClientRequest extends FormRequest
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
            'address.address_line_1' => ['required',],
            'address.address_line_2' => ['nullable', 'string'],
            'address.postcode' => ['required',],
            'address.suburb' => ['required'],
            'address.state' => ['required'],
            'address.country_code' => ['required', 'string'],


            'client.name' => ['required'],
            'client.abn' => ['nullable',],
            'client.is_active' => ['nullable'],
            'client.acc_email' => ['required'],
            'client.invoice_terms' => ['nullable', 'integer'],
            'client.pos' => ['nullable'],
            'client.auto_invoice' => ['nullable',],
            'client.has_seperate_invoice' => ['nullable'],
            'client.send_pdf' => ['nullable', 'boolean'],
            'client.send_csv' => ['nullable', 'boolean'],
        ];
    }
}
