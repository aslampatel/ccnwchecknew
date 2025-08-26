<?php

namespace App\Console\Commands;

use App\Events\JobModified;
use App\Models\Job;
use App\Models\Record;
use Carbon\Carbon;
use Illuminate\Console\Command;

class MissedJobLimit extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'job:missed:it';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Make not completed jobs after 6pm EOM to missed';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function handle()
    {
        //
        if (Carbon::today()->endOfMonth()->isToday()) {
            // update all auto complete records 
            $this->info('Running auto complete batch');
            $records = Record::whereHas('job', function ($q) {
                $q->where('auto_complete', true);
            })->whereNotIn('status', [Record::COMPLETE, Record::UPLOADED, Record::MISSED])
                ->whereDate('due_date', '>=', Carbon::today()->startOfMonth())
                ->whereDate('due_date', '<=', Carbon::today()->endOfMonth())
                ->get();

            foreach ($records as $record) {
                $record->status = Record::COMPLETE;
                $record->date_complete = Carbon::now()->toDateString();
                $record->save();

                //  need to create next record
                if ($record->job->upcomingRecords()->count() == 0) {
                    // only do this if the upcoming records are null
                    event(new JobModified($record->job));
                }
            }

            $this->info('Running non autocomplete batch');
            $records = Record::whereHas('job', function ($q) {
                $q->where('auto_complete', false);
            })->whereNotIn('status', [Record::COMPLETE, Record::UPLOADED, Record::MISSED])
                ->whereDate('due_date', '>=', Carbon::today()->startOfMonth())
                ->whereDate('due_date', '<=', Carbon::today()->endOfMonth())
                ->get();

            foreach ($records as $record) {
                $record->status = Record::MISSED; // missed
                $record->save();

                //  need to create next record
                if ($record->job->upcomingRecords()->count() == 0) {
                    // only do this if the upcoming records are null
                    event(new JobModified($record->job));
                }
            }
        }
    }
}
