<?php

namespace App\Http\Requests\v2\Job;

use Illuminate\Foundation\Http\FormRequest;

class BulkUpdateJobRequest extends FormRequest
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
            'job.first_service_date' => ['nullable', 'date'],
            'job.last_service_date' => ['nullable', 'date'],
            'job.effective_from' => ['required_unless:job.frequency_rule_id,null', 'date'],
            'job.frequency_rule_id' => ['nullable', 'exists:frequency_rules,id'],
        ];
    }
}
