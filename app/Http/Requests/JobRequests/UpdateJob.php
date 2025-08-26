<?php

namespace App\Http\Requests\JobRequests;

use App\Models\Job;
use App\Models\Address;
use App\Http\Requests\BaseRequests\JobRequest;

class UpdateJob extends JobRequest
{
    /**
     * Create a new request instance.
     *
     * @param  App\Models\Job
     * @param  App\Models\Address
     * @return void
     */
    public function __construct(Job $job, Address $address)
    {
        $rules = $job->rules();

        // complete shit show
        array_forget($rules, ['rule.rule_id.primary', 'rule.effective_from']);

        // The validation rules
        $this->rules = $rules + $address->rules();
        // The validation messages
        $this->messages = $job->messages() + $address->messages();
    }
}
