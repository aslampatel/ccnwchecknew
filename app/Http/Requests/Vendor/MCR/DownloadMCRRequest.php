<?php

namespace App\Http\Requests\Vendor\MCR;

use Illuminate\Foundation\Http\FormRequest;

class DownloadMCRRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return $this->user()->hasRole(['vendor']);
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
            'period_date' => ['required', 'date']
        ];
    }
}
