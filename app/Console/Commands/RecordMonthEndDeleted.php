<?php

namespace App\Console\Commands;

use App\Models\Record;
use Carbon\Carbon;
use Illuminate\Console\Command;
use DB;

class RecordMonthEndDeleted extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'deleted:recordmonthend';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Mark upcoming and overdue record deleted on month end';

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
        $startDate = Carbon::now()->subMonth()->startOfMonth()->toDateString();
        $endDate   = Carbon::now()->subMonth()->endOfMonth()->toDateString();
        // echo $startDate;
        // echo "<br />";
        // echo $endDate;
        // \DB::enableQueryLog();
        $records = Record::whereNull('deleted_at')
        ->whereIn('status', [Record::UPCOMING, Record::OVERDUE])
        // ->whereDate('due_date', '<=', Carbon::now())
        ->whereBetween('due_date', [$startDate, $endDate])
        ->get();
        // dd(\DB::getQueryLog()); 
        // echo json_encode($records);
        // die;
        foreach ($records as $record) {
            Record::where('id',$record->id)->update([
                'deleted_at'=>Carbon::now()
            ]);
        }
    }
}
