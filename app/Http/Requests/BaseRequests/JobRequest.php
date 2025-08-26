<?php

namespace App\Http\Requests\BaseRequests;

use App\Http\Requests\BaseRequests\BaseRequest;
use App\Models\Address;
use App\Models\Job;

class JobRequest extends BaseRequest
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
        // The validation rules
        $this->rules = $job->rules() + $address->rules();
        // The validation messages
        $this->messages = $job->messages() + $address->messages();
    }
}
