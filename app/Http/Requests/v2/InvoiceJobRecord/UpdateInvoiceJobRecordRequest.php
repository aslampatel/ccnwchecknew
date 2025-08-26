<?php

namespace App\Http\Requests\v2\InvoiceJobRecord;

use Illuminate\Foundation\Http\FormRequest;

class UpdateInvoiceJobRecordRequest extends FormRequest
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
            'tax'       => ['required', 'numeric'],
            'subtotal'  => ['required', 'numeric'],
            'total'     => ['required', 'numeric'],
            'notes'     => ['nullable'],
            'completed_at' => ['required', 'date'],
        ];
    }
}
