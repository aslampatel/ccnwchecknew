<?php

namespace App\Jobs;

use App\Events\JobModified;
use App\Models\Record;
use App\Models\Round;
use App\Services\FrequencyRule\BlockerRecordQueue;
use App\Services\FrequencyRule\ResetDueDate;
use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;

class RegenerateDueDate implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $round;
    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct(Round $round)
    {
        //
        $this->round = $round;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        //
        $jobs = $this->round->jobs()->where('status', 'active')->has('upcomingRecords')->where(function ($q) {
            $q->whereNull('is_credit_note')->orWhere('is_credit_note', false);
        })->get();

        foreach ($jobs as $job) {
            // if round day is modified 
            // update all the jobs records due date
            (new BlockerRecordQueue($job))->restartSchedule();
        }

        // reset for credit note jobs
        $creditNoteJobs = $this->round->jobs()->where('status', 'active')->where('is_credit_note', true)
            ->whereHas('records', function ($q) {
                $q->where('status', Record::UPCOMING)
                    ->whereDate('due_date', '>=', Carbon::today()->startOfMonth());
            });

        foreach ($creditNoteJobs as $creditNoteJob) {
            (new BlockerRecordQueue($creditNoteJob))->restartSchedule();
        }
    }
}
