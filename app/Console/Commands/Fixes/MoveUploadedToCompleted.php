<?php

namespace App\Console\Commands\Fixes;

use App\Events\JobModified;
use App\Models\Job;
use App\Models\Record;
use Carbon\Carbon;
use Illuminate\Console\Command;

class MoveUploadedToCompleted extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'move:records:uploaded:completed';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Move uploaded to completed';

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
        $records = Record::whereDate('due_date', '>=', Carbon::today()->subMonth()->startOfMonth())
            ->whereDate('due_date', '<=', Carbon::today()->subMonth()->endOfMonth())
            ->whereIn('status', [Record::UPLOADED])
            ->whereHas('job', function ($q) {
                $q->where('status', Job::ACTIVE)
                    ->where('auto_complete', 1)
                    ->where(function ($q2) {
                        $q2->where('is_credit_note', false)
                            ->orWhereNull('is_credit_note');
                    });
            })
            ->get();

        foreach ($records as $record) {
            $record->status = Record::COMPLETE;
            $record->date_complete = $record->due_date;
            $record->save();

            event(new JobModified($record->job));
        }
    }
}
