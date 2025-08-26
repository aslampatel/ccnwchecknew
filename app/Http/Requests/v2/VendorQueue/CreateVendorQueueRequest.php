<?php

namespace App\Http\Requests\v2\VendorQueue;

use Illuminate\Foundation\Http\FormRequest;
use Carbon\Carbon;

class CreateVendorQueueRequest extends FormRequest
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
        $now = Carbon::yesterday();

        return [
            //
            'current_vendor_id' => ['required', 'integer'],
            'new_vendor_id' => ['required', 'integer', 'different:current_vendor_id'],
            'apply_from' => ['required', 'date', 'after:' . $now],
        ];
    }
}
