<?php

namespace App\Listeners;

use App\Events\JobModified;
use App\Models\FrequencyRuleJob;
use App\Models\Record;
use App\Services\FrequencyRule\CreateRecord;
use Carbon\Carbon;

class CreateNextJobRecord
{
    /**
     * Create the event listener.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     *
     * @param  JobModified  $event
     * @return void
     */
    public function handle(JobModified $event)
    {
        // Get the job
        $job = $event->job;

        // If the job already has an upcoming record, don't do anything
        if ($job->upcomingRecords()->first()) return;

        // The rule used to generate the next job record
        $frequencyRule = $job->frequencyRules()->wherePivot('is_active', FrequencyRuleJob::ACTIVATED)
            ->orderBy('frequency_rule_job.effective_from', 'desc') // add ordering to get the latest
            ->first();

        // If there are no frequency rules set, delete any upcoming records
        if (!$frequencyRule || $job->upcomingRecords()->count() > 0) {
            $job->upcomingRecords()->delete();
            return;
        }
        // One Time Jobs
        if($frequencyRule->is_one_time) {
            // job record already in upcoming or completed not created new record
            $onetimeCompleted = $job->records()->whereIn('status', [Record::COMPLETE,Record::UPCOMING])->first();
            if($onetimeCompleted){
                // echo json_encode($onetimeCompleted);die;
                return ;
            }
        }
        //check yearly next job 
        if(isset($frequencyRule->freq) && $frequencyRule->freq == 'YEARLY') { 
            $yearlyCompleted = $job->records()->whereIn('status', [Record::COMPLETE,Record::UPCOMING])->first();
            if($yearlyCompleted){
                return ;
            }
        }
        // The start date of the rule
        // if job first service date larger than frequency rule pivot effective from; use the job first service date
        $start = Carbon::parse($job->first_service_date)->gt(Carbon::parse($frequencyRule->pivot->effective_from)) ? $job->first_service_date : $frequencyRule->pivot->effective_from;

        $createRecord = new CreateRecord($job, $event->allowSameWeek, $event->useStartAsPivot ?? false);
        $createRecord->createRecord($frequencyRule, new Carbon($start));
    }
}
