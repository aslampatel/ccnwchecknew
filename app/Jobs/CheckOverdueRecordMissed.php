<?php

namespace App\Jobs;

use App\Models\OverdueRecord;
use App\Services\OverdueRecord\CreateOverdueRecordService;
use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;

class CheckOverdueRecordMissed implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $overdueRecord;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct(OverdueRecord $overdueRecord)
    {
        //
        $this->overdueRecord = $overdueRecord;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        //
        $overdueRecordService  = new CreateOverdueRecordService;
        $overdueRecordService->missed($this->overdueRecord);
    }
}
