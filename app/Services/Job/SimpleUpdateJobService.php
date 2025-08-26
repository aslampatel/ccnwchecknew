<?php

namespace App\Services\Job;

use App\Events\JobModified;
use App\Models\FrequencyRuleJob;
use App\Models\Job;

class SimpleUpdateJobService
{
    protected $job;

    public function __construct(Job $job)
    {
        $this->job = $job;
    }

    public function emit()
    {
        // check if this is a one time only job
        // and check if a job is using one time only
        $frequencyRule = $this->job->frequencyRules()->where('frequency_rule_job.is_active', FrequencyRuleJob::ACTIVATED)
            ->orderBy('frequency_rule_job.effective_from', 'desc')
            ->first();

        if ($frequencyRule && !$frequencyRule->is_one_time && !$this->job->is_credit_note) {
            // if frequency rule exists and not one time rule
            event(new JobModified($this->job));
        }
    }
}
