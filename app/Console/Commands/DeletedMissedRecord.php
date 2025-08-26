<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\MissedJob;
use Carbon\Carbon;

class DeletedMissedRecord extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'update:missedjob:record';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'updated or remove missed job record || Update missed jobs table at each month end';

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
        $due_month = Carbon::now()->subMonth(3)->endOfMonth()->toDateString();
        // echo $due_month; die;
        $missedJob = MissedJob::whereHas('record', function ($query) use($due_month) {
                $query->whereNull("deleted_at")->where('due_date', "<=",$due_month);
        })
        ->whereNull("deleted_at")
        ->get();
        
        foreach ($missedJob as $key => $missed) {
            # code...
            $today_date =  Carbon::now()->toDateString();
            MissedJob::where('id',$missed->id)->update(['deleted_at'=>$today_date]);
            // echo $missed->id;die;
            // die;
        }
        // echo json_encode($missedJob);die;
    }
}
