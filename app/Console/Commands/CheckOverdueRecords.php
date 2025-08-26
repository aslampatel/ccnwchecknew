<?php

namespace App\Console\Commands;

use App\Jobs\CheckOverdueRecordMissed;
use App\Models\Job;
use App\Models\OverdueRecord;
use Carbon\Carbon;
use Illuminate\Console\Command;

class CheckOverdueRecords extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'check:records:overdue';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Checking overdue records queue';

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
        $overdueRecords = OverdueRecord::whereDate('date_to_be_missed', '<=', Carbon::today())
            ->whereHas('record', function ($q) {
                $q->whereHas('job', function ($q2) {
                    $q2->where('auto_complete', false)
                        ->isNotCreditNote()
                        ->whereNull('deleted_at')
                        ->where('status', Job::ACTIVE);
                });
            })
            ->get();

        foreach ($overdueRecords as $overdueRecord) {
            if (empty($overdueRecord->record->upload_at)) {
                // if nothing is uploaded 
                dispatch((new CheckOverdueRecordMissed($overdueRecord))->onConnection('redis'));
            }
        }
    }
}
