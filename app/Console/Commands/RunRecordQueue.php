<?php

namespace App\Console\Commands;

use App\Jobs\RecordQueueJob;
use App\Models\Job;
use App\Models\RecordQueue;
use Carbon\Carbon;
use Illuminate\Console\Command;

class RunRecordQueue extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'record:queue:run';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Run Record Queues';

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
        $recordQueues = RecordQueue::where('is_run', false)->whereDate('create_record_at', '<=', Carbon::today()->format('Y-m-d'))->get();
        foreach ($recordQueues as $recordQueue) {

            dispatch((new RecordQueueJob($recordQueue))->onConnection('redis'));
        }
    }
}
