<?php

namespace App\Http\Requests\v1\Job;

use App\Rules\Address\CountryRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreJobRequest extends FormRequest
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
            'job.name'               => ['required', 'max:255'],
            'job.first_service_date' => ['required', 'date'],
            'job.last_service_date'  => ['nullable', 'date'],
            'job.type_code.primary'  => ['required', 'max:255'],
            'job.price'              => ['required', 'numeric'],
            'rule.rule_id.primary'   => ['required_unless:job.type_code.primary,227'],
            'rule.effective_from'    => ['required_unless:job.type_code.primary,227'],
            'job.is_credit_note'     => ['nullable',],
            // 'job.email'              => ['required','email'],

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