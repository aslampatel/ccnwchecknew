<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Record;
use Carbon\Carbon;
use App\Events\JobModified;
use App\Jobs\CreateRecordQueue;

class CompleteJob extends Command
{

    protected $signature = 'complete:job';


    protected $description = 'complete job for auto complete jobs';


    public function __construct()
    {
        parent::__construct();
    }


    public function handle()
    {
        // Set records as overdue
        $records = Record::where('status', 'uploaded')
            ->whereDate('upload_at', '<', Carbon::now())->whereHas('job', function ($q) {
                $q->where('auto_complete', 1);
            })->get();

        foreach ($records as $record) {
            // $record->date_complete = Carbon::now()->toDateString();
            // $record->status = 'complete';
            // $record->save();

            // TODO: change to record queue
            dispatch((new CreateRecordQueue($record))->onConnection('redis'));
            // event(new JobModified($record->job));
        }
    }
}
