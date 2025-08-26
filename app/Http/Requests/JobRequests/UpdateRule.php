<?php

namespace App\Http\Requests\JobRequests;

use App\Models\Job;
use Illuminate\Http\Request;
use App\Http\Requests\BaseRequests\BaseRequest;
use App\Models\FrequencyRuleJob;

class UpdateRule extends BaseRequest
{
    /**
     * The date the rule will become effective
     *
     * @param string
     */
    protected $effectiveFrom;

    /**
     * The id of the schedule item containing the rule
     *
     * @var int
     */
    protected $id;

    /**
     * Instantiate the AttachRule request
     *
     * @param Illuminate\Http\Request  $request
     * @return void
     */
    public function __construct(Request $request)
    {
        // The job we are attaching the rule to
        $this->job = $request->job;

        // The id of this particular schedule item
        $this->id = $request->id;

        // The effective date of the rule
        $this->effectiveFrom = $request->input('effective_from');
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'effective_from' => 'required|date',
        ];
    }

    /**
     * Get the validation messages.
     *
     * @return array
     */
    public function messages()
    {
        return [
            'effective_from.required' => 'Please choose when you want the rule to take effect',
            'effective_from.date' => 'Please select a valid date',
        ];
    }

    /**
     * Configure the validator instance.
     *
     * @param  \Illuminate\Validation\Validator  $validator
     * @return void
     */
    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            if ($this->dateIsTaken()) {
                $validator->errors()->add('error', 'You already have a rule starting on this date');
            }
        });
    }

    /**
     * Check if there is another rule attached to the job that starts on the same date.
     *
     * @return boolean
     */
    public function dateIsTaken()
    {

        // Attempt to find other rule with the same effective date
        $rules = $this->job->frequencyRules()
            ->wherePivot('effective_from', $this->effectiveFrom)
            ->whereNotIn('frequency_rule_job.id', [$this->id])
            ->wherePivot('is_active', FrequencyRuleJob::ACTIVATED)
            ->get();

        return $rules->isNotEmpty();
    }
}
