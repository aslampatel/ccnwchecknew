<?php

namespace App\Console\Commands\Fixes;

use App\Models\FrequencyRule;
use App\Models\Job;
use App\Models\Record;
use Carbon\Carbon;
use DB;
use Illuminate\Console\Command;

class RemoveDouble2Monthly extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'removes:double:2monthly';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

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

        $records = Record::whereDate('due_date', '>=', Carbon::today()->startOfMonth()->format('Y-m-d'))
            ->whereDate('due_date', '<=', Carbon::today()->endOfMonth()->format('Y-m-d'))
            ->whereHas('job', function ($q) {
                $q->where('status', Job::ACTIVE)
                    ->join('frequency_rule_job', 'frequency_rule_job.job_id', '=', 'jobs.id')
                    ->join('frequency_rules', 'frequency_rules.id', '=', 'frequency_rule_job.frequency_rule_id')
                    ->where('frequency_rules.freq', FrequencyRule::MONTHLY)
                    ->where('frequency_rules.interval', '>=', 2)
                    ->whereNull('jobs.deleted_at')
                    ->whereNull('frequency_rules.deleted_at')
                    ->whereNull('frequency_rule_job.deleted_at')
                    ->where('frequency_rule_job.is_active', 1);
            })
            ->groupBy('job_id')
            ->select('job_id', DB::raw('count(*) as counter'))
            ->get();

        foreach ($records as $record) {
            if ($record->counter > 1) {
                // for 2 data in grouped
                $innerRecord = Record::where('job_id', $record->job_id)
                    ->whereDate('due_date', '>=', Carbon::today()->startOfMonth()->format('Y-m-d'))
                    ->whereDate('due_date', '<=', Carbon::today()->endOfMonth()->format('Y-m-d'))
                    ->whereNull('img_urls')
                    ->whereNull('signature_url')
                    ->where('status', Record::UPCOMING)
                    ->orderBy('created_at', 'desc')
                    ->first();

                if ($innerRecord) {
                    $innerRecord->delete();
                }
            }
        }
    }
}
