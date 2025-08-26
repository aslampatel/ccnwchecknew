<?php

namespace App\Console\Commands\FrequencyRules;

use App\Events\JobFrequencyUpdatedNotify;
use App\Events\JobModified;
use App\Models\FrequencyRuleJob;
use App\Models\Job;
use App\Services\FrequencyRule\BlockerRecordQueue;
use App\Services\FrequencyRule\ResetDueDate;
use Carbon\Carbon;
use Illuminate\Console\Command;

class SetRuleActive extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'job:frequency_rules:activating';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Activate Frequency Rule on its effective from date';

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
        $frjs = FrequencyRuleJob::has('job')->has('frequencyRule')
            ->whereDate('effective_from', '=', Carbon::today())
            ->orderBy('effective_from', 'desc')
            ->where('is_active', FrequencyRuleJob::PENDING_ACTIVATION) // only filter for this
            ->get();

        foreach ($frjs as $frj) {
            // activate the rule
            $frj->is_active = FrequencyRuleJob::ACTIVATED;
            $frj->save();

            // deactivate other rules with in this job
            FrequencyRuleJob::where('job_id', $frj->job_id)
                ->where('id', '!=', $frj->id)
                ->update(['is_active' => FrequencyRuleJob::DEACTIVATED]);

            $job = Job::where('status', Job::ACTIVE)->where('id', $frj->job_id)
                ->where(function ($q) {
                    $q->whereNull('is_credit_note')
                        ->orWhere('is_credit_note', false);
                })
                ->first();

            if ($job) {
                // remove all upcoming jobs in that job and create a new one
                $blockerRecordQueueService = new BlockerRecordQueue($job);
                $blockerRecordQueueService->restartSchedule(true, true);

                // 
                event(new JobFrequencyUpdatedNotify($job));
            }
        }
    }
}
