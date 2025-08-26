<?php

namespace App\Console\Commands\Fixes;

use App\Events\JobModified;
use App\Models\FrequencyRule;
use App\Models\FrequencyRuleJob;
use App\Models\Job;
use App\Models\JobType;
use App\Models\Record;
use Carbon\Carbon;
use Illuminate\Console\Command;

class CreateCreditNotesFortnightJobsDecember extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'create:credit_notes:december_fortnight {date}';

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
        $date = Carbon::parse($this->argument('date'));
        $records = Record::withTrashed()
            ->whereDate('records.due_date', '=', $date)
            ->whereNotNull('records.deleted_at')->whereDate('records.deleted_at', '>=', Carbon::parse('2021-01-05'))
            ->join('jobs', 'jobs.id', '=', 'records.job_id')->join('frequency_rule_job', function ($join) {
                $join->on('jobs.id', '=', 'frequency_rule_job.job_id')
                    ->where('frequency_rule_job.is_active', true)
                    ->whereNull('frequency_rule_job.deleted_at');
            })
            ->join('frequency_rules', 'frequency_rules.id', '=', 'frequency_rule_job.frequency_rule_id')
            ->join('invoice_job_records', 'invoice_job_records.record_id', '=', 'records.id')
            ->whereNull('jobs.deleted_at')
            ->where('jobs.status', Job::ACTIVE)
            ->whereNull('frequency_rules.deleted_at')
            ->where('frequency_rules.freq', FrequencyRule::WEEKLY)
            ->where('frequency_rules.interval', 2)
            ->where(function ($q) {
                $q->whereNull('jobs.is_credit_note')
                    ->orWhere('jobs.is_credit_note', false);
            })
            ->whereNull('invoice_job_records.deleted_at')
            ->groupBy('records.job_id')
            ->selectRaw('records.job_id, COUNT(*) as total_count, SUM(records.price) as total_price')
            ->get();

        foreach ($records as $record) {
            $actualJob = Job::find($record->job_id);

            $creditJob = Job::create([
                'price' => $record->total_price * -1,
                'name' => $actualJob->name,
                'type' => "Credit Note for {$actualJob->type} During {$date->format('F')}",
                'status' => Job::ACTIVE,
                'job_type_id' => null,
                'auto_complete' => 1,
                'is_credit_note' => 1,
                'job_type_id' =>  JobType::find(122)->id,
                'vendor_id' => $actualJob->vendor_id,
                'first_service_date' => Carbon::today(),
                'round_id' => $actualJob->round_id,
                'entity_id' => $actualJob->entity_id,
                'company_id' => $actualJob->company_id,
                'address_id' => $actualJob->address_id,
                'credit_note_job_id' => $actualJob->id,
                'store_code' => $actualJob->store_code,
                'location_name' => $actualJob->location_name,
                'store_name' => $actualJob->store_name,
            ]);

            $frequencyRule = FrequencyRule::where('company_id', 1)->where('json_week_days', 'like', '%TH%')->where('is_one_time', 1)->where('count', 1)->first();
            if ($frequencyRule) {
                // add frequency rule
                $creditJob->frequencyRules()->attach($frequencyRule->id, [
                    'is_active' => FrequencyRuleJob::ACTIVATED,
                    'effective_from' => Carbon::today()
                ]);
                event(new JobModified($creditJob));
            }
        }
    }
}
