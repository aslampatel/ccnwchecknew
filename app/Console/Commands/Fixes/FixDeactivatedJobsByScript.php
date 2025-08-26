<?php

namespace App\Console\Commands\Fixes;

use App\Events\JobModified;
use App\Models\FrequencyRuleJob;
use App\Models\Job;
use Illuminate\Console\Command;

class FixDeactivatedJobsByScript extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'fix:deactivate_jobs';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Fix deactivate jobs by script';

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
        $activatedJobs = Job::where('status', Job::ACTIVE)->where(function ($q) {
            $q->where('is_credit_note', false)
                ->orWhereNull('is_credit_note');
        })
            ->join('frequency_rule_job', function ($join) {
                $join->on('jobs.id', '=', 'frequency_rule_job.job_id')
                    ->whereNull('frequency_rule_job.deleted_at')
                    ->where('is_active', FrequencyRuleJob::ACTIVATED);
            })
            ->whereNull('frequency_rule_job.deleted_at')
            ->whereNull('jobs.deleted_at')
            ->pluck('jobs.id');

        $frjs = FrequencyRuleJob::where('is_active', FrequencyRuleJob::DEACTIVATED)
            ->has('frequencyRule')
            ->join('jobs', 'jobs.id', '=', 'frequency_rule_job.job_id')
            ->whereNull('jobs.deleted_at')
            ->whereNull('frequency_rule_job.deleted_at')
            ->where('jobs.status', Job::ACTIVE)
            ->where(function ($q) {
                $q->where('jobs.is_credit_note', false)
                    ->orWhereNull('jobs.is_credit_note');
            })
            ->whereNotIn('jobs.id', $activatedJobs)
            ->groupBy('frequency_rule_job.job_id')
            ->selectRaw('frequency_rule_job.job_id as job_id, MAX(frequency_rule_job.effective_from) as effective_from')
            ->get();

        foreach ($frjs as $frj) {

            FrequencyRuleJob::where('job_id', $frj->job_id)
                ->whereDate('effective_from', '=', $frj->effective_from)
                ->where('is_active', FrequencyRuleJob::DEACTIVATED)
                ->update(['is_active' => FrequencyRuleJob::ACTIVATED]);

            if ($frj->job) {
                event(new JobModified($frj->job));
            }
        }
    }
}
