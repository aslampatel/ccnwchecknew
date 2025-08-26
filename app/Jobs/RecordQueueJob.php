<?php

namespace App\Jobs;

use App\Models\FrequencyRuleJob;
use App\Models\Job;
use App\Models\Record;
use App\Models\RecordQueue;
use App\Services\FrequencyRule\Rules\Traits\RuleConstraint;
use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;

class RecordQueueJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels, RuleConstraint;

    protected $recordQueue;
    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct(RecordQueue $recordQueue)
    {
        //
        $this->recordQueue = $recordQueue;
    }

    /**
     * Execute the job.
     * 
     * if next record has been created from the upload photo phase
     * block create next record
     * if in same week with next upcoming records for non weekly data with day more than 1
     *
     * @return void
     */
    public function handle()
    {
        //
        if ($this->recordQueue->record) {
            $job = $this->recordQueue->record->job;

            $frequencyRule = $job->frequencyRules()->wherePivot('is_active', FrequencyRuleJob::ACTIVATED)->first();

            if ($job->getOriginal('status') == Job::ACTIVE && !$job->is_credit_note) {
                // create the next record

                $datedRecord = $job->records()->whereDate('due_date', '>=', $this->recordQueue->next_record)->first();

                $upcomingRecordNotSelf = $job->records()->where('status', Record::UPCOMING)->where('id', '!=', $this->recordQueue->record_id)->first();

                $latestRecordNotSelf = $job->records()
                    ->whereDate('due_date', '<', $this->recordQueue->next_record)
                    ->whereDate('due_date', '>', $this->recordQueue->record->due_date)
                    ->where('id', '!=', $this->recordQueue->record_id)
                    ->orderBy('due_date', 'desc')
                    ->first();

                $skip = false;

                if ($latestRecordNotSelf) {
                    // if there is a record in job 
                    // not from its origin
                    // but located in the middle between the original and the predicted next
                    // check if not done this week
                    $skip = $this->isLastDoneThisWeek($job, $frequencyRule, Carbon::parse($this->recordQueue->next_record), Carbon::parse($latestRecordNotSelf->due_date)) == false;
                }

                if (!$datedRecord && !$upcomingRecordNotSelf && !$skip && !$this->recordQueue->record->deleted_at) {
                    $job->records()->create([
                        'vendor_id' => $job->vendor_id,
                        'due_date' => $this->recordQueue->next_record,
                        'price' => $job->price,
                        'status' =>  Record::UPCOMING
                    ]);
                }
            }

            // set status to be complete
            $this->recordQueue->record->status = Record::COMPLETE;
            $this->recordQueue->record->date_complete = Carbon::now()->toDateString();
            $this->recordQueue->record->save();


            // set status of run queue to be completed;
            $this->recordQueue->is_run = true;
            $this->recordQueue->save();
        }
    }
}
