<?php

namespace App\Console\Commands\Fixes;

use App\Events\JobModified;
use App\Models\Job;
use App\Models\Record;
use Illuminate\Console\Command;

class CreateNextRecordForFridayDelete extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'create:next_records:friday_delete';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create Next Records for Friday Delete';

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

        $records = Record::withTrashed()->where('friday_delete', true)
            ->groupBy('job_id')
            ->select('job_id')
            ->get();

        foreach ($records as $record) {
            $job = Job::find($record->job_id);
            event(new JobModified($job));
        }
    }
}
