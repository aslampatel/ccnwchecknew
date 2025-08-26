<?php

namespace App\Services\MissedJobs\Modules;

use App\Models\Job;
use App\Models\Record;
use App\Models\Vendor;
use App\Services\MissedJobs\Models\MissedJob;
use Carbon\Carbon;

class MakeCsvRows
{
    protected $vendor;

    public function __construct(Vendor $vendor)
    {
        $this->vendor = $vendor;
    }


    public function makeRows(): array
    {
        $jobs = $this->vendor->jobs()
            ->where('status', Job::ACTIVE)
            ->whereHas('records', function ($q) {
                $q->where('status', Record::MISSED);
                $q->where('due_date', '>=', Carbon::today()->subMonth()->startOfMonth());
            })
            ->has('missedJobs.record')
            ->with('missedJobs.record')
            ->get();

        $rows = collect();
        foreach ($jobs as $job) {
            foreach ($job->missedJobs as $missedJob) {
                // missed jobs of the jobs
                if (!$missedJob->record) continue;

                $csvMissedJob = new MissedJob;
                $csvMissedJob->setRecordId($missedJob->record_id);
                $csvMissedJob->setJobId($missedJob->job_id);

                $csvMissedJob->setJobName($missedJob->job->name);
                $csvMissedJob->setJobType($missedJob->job->type);
                $csvMissedJob->setRoundName($missedJob->job->round->name);
                $csvMissedJob->setExpectedDate(Carbon::parse($missedJob->record->due_date)->toDateString());
                $rows->push($csvMissedJob);
            }
        }

        return $rows->toArray();
    }
}
