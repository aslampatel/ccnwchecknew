<?php

namespace App\Console\Commands;

use App\Events\JobModified;
use App\Models\MissedJob;
use App\Models\Record;
use App\Models\Job;
use Carbon\Carbon;
use DB;
use Illuminate\Console\Command;

class UpcomingJobUpdate extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'upcomingjob:update';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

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
       $upcomingjob = DB::table('jobs')
       ->select('jobs.id as job_id', 'frequency_rule_job.id as frequency_id', 'addresses.country_code as country')
       ->leftJoin('rounds','jobs.round_id','=','rounds.id')
       ->leftJoin('frequency_rule_job','jobs.id','=','frequency_rule_job.job_id')
       ->leftJoin('frequency_rules','frequency_rule_job.frequency_rule_id','=','frequency_rules.id')
       ->leftJoin('entities','entities.id','=','jobs.entity_id')
       ->leftJoin('clients','clients.id','=','entities.client_id')
       ->leftJoin('addresses','jobs.address_id','=','addresses.id')
       ->leftJoin('addresses as round_address','rounds.address_id','=','round_address.id')
       ->leftJoin('vendors','jobs.vendor_id','=','vendors.id')
       ->leftJoin('users','users.id','=','vendors.user_id')
        //leftjoin with raw
       ->leftJoin(DB::raw("(SELECT job_id,max(due_date) AS Upcoming_Due_Date From records where deleted_at Is NULL and status IN ('Upcoming', 'Overdue') group by job_id ) AS Upcoming_Date_Table"), 'Upcoming_Date_Table.job_id', '=', 'jobs.id')
        //leftjoin with raw query
       ->leftJoin(DB::raw("(SELECT job_id,max(due_date) AS Last_Due_Date From records where deleted_at Is NULL and status IN ('Complete', 'Missed') group by job_id ) AS Completed_Date_Table"), 'Completed_Date_Table.job_id', '=', 'jobs.id')

       ->whereNull('jobs.deleted_at')
       ->whereNull('rounds.deleted_at')
       ->whereNull('frequency_rule_job.deleted_at')
       ->whereNull('frequency_rules.deleted_at')
       ->whereNull('entities.deleted_at')
       ->whereNull('clients.deleted_at')
       ->whereNull('addresses.deleted_at')
       ->where('frequency_rule_job.is_active','=','1')
       ->where('jobs.status','=','Active')
       ->whereNull('jobs.last_service_date')
       ->whereNull('Upcoming_Date_Table.Upcoming_Due_Date')
       ->where('frequency_rules.text','not like','%one off%')
       ->orderBy('addresses.country_code','asc')
       ->orderBy('jobs.id','asc')
       ->get();
        // echo json_encode($upcomingjob);die;
        foreach ($upcomingjob as $key => $job_record) {
            # code...
            // echo json_encode($job_record);
            $Job = Job::where('id',$job_record->job_id)->first();
            event(new JobModified($Job));
            // die;
        }
    }
}
