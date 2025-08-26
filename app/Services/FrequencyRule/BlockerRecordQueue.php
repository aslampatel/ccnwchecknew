<?php


namespace App\Services\FrequencyRule;

use App\Events\JobModified;
use App\Models\Job;
use App\Models\Record;
use Carbon\Carbon;

class BlockerRecordQueue
{
    private $job;

    public function __construct(Job $job)
    {
        $this->job = $job;
    }

    /**
     * to remove the queue objects that are not run
     */
    public function removeQueueObjects()
    {
        $records = $this->job->records()
            ->whereIn('status', [Record::UPCOMING, Record::OVERDUE])
            ->whereHas('recordQueues', function ($q) {
                $q->where('is_run', false);
            })
            ->get();

        /**
         * set all record queues as run
         * and set the status of the records as complete;
         */
        foreach ($records as $record) {
            // make the record queues run
            $record->recordQueues()->update(['is_run' => true]);

            // set the status as completed
            $record->status = Record::COMPLETE;
            $record->date_complete = Carbon::now();
            $record->save();
        }

        return true;
    }


    public function restartSchedule(bool $createNew = true, bool $useStartAsPivot = false)
    {
        // remove recordQueues
        $this->removeQueueObjects();

        /**
         * remove all upcoming records that are not having recordQueues
         * - meaning that is pure jobs in future
         * - also remove the overdue records in here
         **/
        $overdueRecords = $this->job->records()->where('status', Record::OVERDUE)->has('overdueRecords')->get();
        $this->job->records()
            ->whereIn('status', [Record::UPCOMING, Record::OVERDUE])
            ->doesntHave('recordQueues')
            ->delete();


        // remove the overdue records related to this
        foreach ($overdueRecords as $record) {
            $record->overdueRecords()->delete();
        }

        if ($createNew) event(new JobModified($this->job, false, $useStartAsPivot));
    }
}
