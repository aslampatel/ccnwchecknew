<?php

namespace App\Console\Commands;

use App\Events\JobModified;
use App\Models\Job;
use App\Models\Record;
use Carbon\Carbon;
use Illuminate\Console\Command;

class JobMissedUpdate extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'jobmissed:update';

    /**
     * The console command description.
     *developed by aslam
     * @var string
     */
    protected $description = 'missed job update month end';
    
    protected $startDate;

    protected $endDate;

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
        // if (Carbon::today()->endOfMonth()->isToday()) {
            // update all auto complete records 
        
        //========= use when create invoice previous month =======================
            $this->startDate = Carbon::now()->subMonth()->startOfMonth();
            $this->endDate   = Carbon::now()->subMonth()->endOfMonth();
            //
            $this->info("Start Date: {$this->startDate}");
            $this->info("End Date: {$this->endDate}");

            $this->info('Running auto complete batch');
            $records = Record::whereHas('job', function ($q) {
                $q->where('auto_complete', 1);
            // })->whereNotIn('status', [Record::COMPLETE, Record::UPLOADED,Record::UPCOMING])
            })->whereNotIn('status', [Record::COMPLETE, Record::UPLOADED,Record::MISSED])
                ->whereDate('due_date', '>=', $this->startDate)
                ->whereDate('due_date', '<=', $this->endDate)
                ->get();
            
            foreach ($records as $record) {
                $record->status = Record::COMPLETE;
                // $record->date_complete = Carbon::now()->toDateString();
                $record->date_complete = $this->endDate->toDateString();
                $record->save();
                //  need to create next record
                $this->info("Record id:",$record->id);
                if ($record->job->upcomingRecords()->count() == 0) {
                    // only do this if the upcoming records are null
                    event(new JobModified($record->job));
                }
            }

            $this->info('Running non autocomplete batch');
            $records = Record::whereHas('job', function ($q) {
                $q->where('auto_complete', 0);
            // })->whereNotIn('status', [Record::COMPLETE, Record::UPLOADED, Record::MISSED,Record::UPCOMING])
            })->whereNotIn('status', [Record::COMPLETE, Record::UPLOADED, Record::MISSED])
                ->whereDate('due_date', '>=', $this->startDate)
                ->whereDate('due_date', '<=', $this->endDate)
                ->get();

            foreach ($records as $record) {
                $record->status = Record::MISSED; // missed
                $record->save();
                $this->info("Record Ids:", $record->id);
                //  need to create next record
                if ($record->job->upcomingRecords()->count() == 0) {
                    // only do this if the upcoming records are null
                    event(new JobModified($record->job));
                }
            }
        // }
    }
}
