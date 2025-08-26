<?php

namespace App\Listeners;

use App\Events\MissedJob as EventsMissedJob;
use App\Models\MissedJob;
use App\Models\Record;

class RecordMissedJob
{
    public function __construct()
    {
    }

    public function handle(EventsMissedJob $event)
    {
        if ($event->record->status == 'Missed') {
            $record = Record::find($event->record->id);
            MissedJob::firstOrCreate([
                'record_id' => $event->record->id,
            ], [
                'user_id'      => auth()->id(),
                'job_id'    => $record->job->id
            ]);
        }
    }
}
