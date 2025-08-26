<?php

namespace App\Http\Requests\BaseRequests;

use App\Http\Requests\BaseRequests\BaseRequest;
use Illuminate\Http\Request;
use App\Models\FrequencyRule;

class FrequencyRequest extends BaseRequest
{
    /**
     * Create a new request instance.
     *
     * @param  App\Models\Frequency
     * @return void
     */
    public function __construct(Request $request, FrequencyRule $rule)
    {
        // The validation rules
        $this->rules = $rule->rules();
        // The validation messages
        $this->messages = $rule->messages();
    }
}
