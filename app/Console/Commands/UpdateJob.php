<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Record;
use Carbon\Carbon;
use App\Events\JobModified;
use App\Jobs\CreateRecordQueue;
use App\Jobs\RecordAsOverdueJob;
use App\Models\Job;
use App\Models\FrequecyRuleJob;
use App\Models\FrequencyRule;
use App\Services\OverdueRecord\CreateOverdueRecordService;
use App\Services\FrequencyRule\CreateRecord;
use Illuminate\Support\Facades\DB;
use Log;

class UpdateJob extends Command
{

    protected $signature = 'update:job';


    protected $description = 'update job for auto complete jobs';


    public function __construct()
    {
        parent::__construct();
    }


    public function handle()
    {
        // Set records as overdue
        $records = Record::whereDate('due_date', '<', Carbon::today()->format('Y-m-d'))
            //->where('id', 368854)
            ->whereIn('status', [Record::UPCOMING])
            ->whereHas('job', function ($q) {
                $q->where('auto_complete', false)
                    ->where('status', Job::ACTIVE)                    
                    ->whereNull('deleted_at')                   
                    ->isNotCreditNote();                    
            })            
            ->get();
      
        $i = 1;
        
        // foreach ($records as $record) {
        //     echo $record->id. "<br>";
        // }

        // exit;
        foreach ($records as $record) {
           
            
            $jobs = Job::leftJoin('frequency_rule_job', 'frequency_rule_job.job_id', '=', 'jobs.id')
            ->leftJoin('frequency_rules', 'frequency_rule_job.frequency_rule_id', '=', 'frequency_rules.id')
            ->where('jobs.id', '=', $record->job_id)
            ->where('frequency_rule_job.deleted_at', null)
            ->where('frequency_rule_job.is_active', true)
            ->get();        
           
            if($jobs[0]->freq != FrequencyRule::MONTHLY && $jobs[0]->freq != FrequencyRule::YEARLY){
                
                $record->status = Record::OVERDUE;
                $record->save();
                dispatch((new RecordAsOverdueJob($record))->onConnection('redis'));
                $i++;
            } else {
                if($record->due_date >= Carbon::today()->startOfMonth()
                && $record->due_date <= Carbon::today()->endOfMonth()
                ){
                    if($record->due_date == Carbon::today()->endOfMonth()){
                        //Set Monthly and Yearly Jobs directly as Missed
                        
                        $record->status = Record::MISSED;
                        $record->save();

                        // The rule used to generate the next job record
                        $frequencyRule = $jobs[0]->frequencyRules()->wherePivot('is_active', true)
                        ->orderBy('frequency_rule_job.effective_from', 'desc') // add ordering to get the latest
                        ->first();

                        // If there are no frequency rules set, delete any upcoming records
                        if (!$frequencyRule && $jobs[0]->upcomingRecords()->count() > 0) {                    
                            $jobs[0]->upcomingRecords()->delete();
                            return;
                        }

                        // The start date of the rule
                        // if job first service date larger than frequency rule pivot effective from; use the job first service date
                        $start = Carbon::parse($jobs[0]->first_service_date)->gt(Carbon::parse($frequencyRule->pivot->effective_from)) ? $jobs[0]->first_service_date : $frequencyRule->pivot->effective_from;

                        $createRecord = new CreateRecord($jobs[0], false, false);
                        $createRecord->createRecord($frequencyRule, new Carbon($start));  
                    }
                } 
            } 
        }
    }
}
