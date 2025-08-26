<?php

namespace App\Jobs;

use App\Models\Record;
use App\Services\OverdueRecord\CreateOverdueRecordService;
use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;

class RecordAsOverdueJob implements ShouldQueue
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
        $overdueRecordService = new CreateOverdueRecordService;
        $overdueRecordService->create($this->record);
    }
}
