<?php

namespace App\Services\VendorSchedule;

use App\Models\FrequencyRuleJob;
use App\Models\Job;
use App\Models\Vendor;
use App\Services\FrequencyRule\CreateJobDateRecord;
use Carbon\Carbon;

class VendorScheduleService
{
    private $vendor;

    public function __construct(Vendor $vendor)
    {
        $this->vendor = $vendor;
    }


    private static function getJobs(Vendor $vendor)
    {
        $jobs = Job::where('vendor_id', $vendor->id)
            ->where('status', Job::ACTIVE)
            ->whereHas('frequencyRules', function ($q) {
                $q->where('frequency_rule_job.is_active', FrequencyRuleJob::ACTIVATED);
            })
            ->get();

        return $jobs;
    }


    public function createJobDates(): void
    {
        $jobs = self::getJobs($this->vendor);

        foreach ($jobs as $job) {
            $frequencyRule = $job->frequencyRules()->wherePivot('is_active', FrequencyRuleJob::ACTIVATED)
                ->orderBy('frequency_rule_job.effective_from', 'desc') // add ordering to get the latest
                ->first();

            if ($frequencyRule) {
                $start = Carbon::parse($job->first_service_date)->gt(Carbon::parse($frequencyRule->pivot->effective_from)) ? $job->first_service_date : $frequencyRule->pivot->effective_from;

                $createRecord = new CreateJobDateRecord($job);
                $createRecord->create($frequencyRule, new Carbon($start));
            }
        }
    }
}
