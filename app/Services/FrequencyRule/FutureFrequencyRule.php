<?php

namespace App\Services\FrequencyRule;

use App\Models\FrequencyRule;
use App\Models\FrequencyRuleJob;
use App\Models\Job;

class FutureFrequencyRule
{
    protected $job;

    public function __construct(Job $job)
    {
        $this->job = $job;
    }

    public function findFutureRule(FrequencyRule $currentFrequencyRule)
    {
        $futureFrj = FrequencyRuleJob::where('job_id', $this->job->id)
            ->where('frequency_rule_id', '!=', $currentFrequencyRule->id)
            ->where('is_active', FrequencyRuleJob::PENDING_ACTIVATION)
            ->whereNull('deleted_at')
            ->has('frequencyRule')
            ->orderBy('effective_from', 'desc')
            ->with('frequencyRule')
            ->first();

        return $futureFrj;
    }


    public function normaliseNextRule(FrequencyRule $nextFrequencyRule): FrequencyRule
    {
        $frequencyRule = $this->job->frequencyRules()
            ->where('frequency_rules.id', $nextFrequencyRule->id)
            ->orderBy('frequency_rule_job.effective_from', 'desc') // add ordering to get the latest
            ->first();

        return $frequencyRule;
    }
}
