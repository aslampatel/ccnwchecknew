<?php

namespace App\Jobs;

use App\Models\FrequencyRuleJob;
use App\Models\Record;
use App\Models\RecordQueue;
use App\Services\FrequencyRule\NextRecordDateService;
use Carbon\Carbon;
use Exception;
use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;

class CreateRecordQueue implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;


    protected $record;
    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct(Record $record)
    {
        //
        $this->record = $record;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        //
        $frequencyRule = $this->record->job->frequencyRules()->wherePivot('is_active', FrequencyRuleJob::ACTIVATED)->first();

        if ($frequencyRule) {
            $service = new NextRecordDateService($this->record, $this->record->job, $frequencyRule);
            $nextDue =  $service->createNextDue();

            if ($nextDue) {
                $recordQueue = RecordQueue::where('record_id', $this->record->id)->first();
                if (!$recordQueue) {
                    $confirmingRecord = Record::whereDate('due_date', Carbon::instance($nextDue)->format('Y-m-d'))->where('job_id', $this->record->job->id)->first();
                    if ($confirmingRecord) {
                        // if confirming record came to existence
                        throw new Exception('Record with this due date has been added before record id: ' . $this->record->id . ' for date ' . Carbon::instance($nextDue)->format('Y-m-d'));
                    }

                    RecordQueue::create([
                        'record_id' => $this->record->id,
                        'is_run' => false,
                        'create_record_at' => (Carbon::instance($nextDue))->subDays(1),
                        'next_record' => Carbon::instance($nextDue)
                    ]);
                }
            } else {
                throw new Exception("No possible date for job {$this->record->job->id}");
            }
        } else {
            // throw exception to let user know the CCNW
            throw new Exception("No activated frequency rule ror job {$this->record->job->id}");
        }
    }
}
