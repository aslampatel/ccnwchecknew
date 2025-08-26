<?php

namespace App\Http\Requests\BaseRequests;

use App\Http\Requests\BaseRequests\BaseRequest;
use App\Models\Attachment;

class FileRequest extends BaseRequest
{
    /**
     * Create a new request instance.
     *
     * @param  App\Models\Attachment
     * @return void
     */
    public function __construct(Attachment $attachment)
    {
        // The validation rules
        $this->rules = $attachment->rules();
        // The validation messages
        $this->messages = $attachment->messages();
    }
}
