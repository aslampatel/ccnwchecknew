<?php

namespace App\Console\Commands;

use App\Jobs\CreateRecordQueue;
use App\Models\Record;
use Carbon\Carbon;
use Illuminate\Console\Command;

class AutocompleteUpdateJob extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'update:job:autocomplete';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Update Job on autocomplete';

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
        $records = Record::whereDate('due_date', '<=', Carbon::now())
            ->whereIn('status', [Record::UPCOMING, Record::OVERDUE])
            ->whereHas('job', function ($q) {
                $q->where('auto_complete', 1);
            })
            ->get();

        foreach ($records as $record) {
            // dispatch in job

            dispatch((new CreateRecordQueue($record))->onConnection('redis'));
        }
    }
}
