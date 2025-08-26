<?php

namespace App\Http\Requests\v1\Round;

use App\Rules\Address\CountryRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateRoundRequest extends FormRequest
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
            'round.name' => ['required', 'max:255'],
            'round.vendor_id' => ['sometimes', 'nullable'],
            'round.day' => ['required', 'integer'],

            // address
            'address.address_line_1'  => ['nullable', 'max:255'],
            'address.address_line_2'  => ['nullable', 'sometimes', 'max:255'],
            'address.suburb'          => ['nullable', 'max:255'],
            'address.postcode'        => ['nullable', 'max:255'],
            'address.state'           => ['nullable', 'max:255'],
            'address.country_code'    => ['nullable', CountryRule::validCountry()],

        ];
    }
}
