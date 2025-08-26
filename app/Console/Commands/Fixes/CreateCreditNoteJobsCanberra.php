<?php

namespace App\Console\Commands\Fixes;

use App\Events\JobModified;
use App\Models\FrequencyRule;
use App\Models\FrequencyRuleJob;
use App\Models\Job;
use App\Models\JobType;
use App\Models\PausedJob;
use App\Models\Record;
use Carbon\Carbon;
use Illuminate\Console\Command;

class CreateCreditNoteJobsCanberra extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'create:credit_notes:canberra';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create Credit Notes for Canberra in December';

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
        $date = Carbon::today()->subMonth()->startOfMonth();

        $pausedJobIds = PausedJob::whereDate('paused_jobs.created_at', '>=', Carbon::parse('2021-01-11'))
            ->whereDate('paused_jobs.created_at', '<=', Carbon::parse('2021-01-12'))
            ->join('jobs', 'jobs.id', '=', 'paused_jobs.job_id')
            ->join('addresses', 'addresses.id', '=', 'jobs.address_id')
            ->whereNull('paused_jobs.deleted_at')
            ->whereNull('jobs.deleted_at')
            ->where('jobs.status', Job::PAUSED)
            ->where('addresses.state', 'ACT')
            ->where('addresses.suburb', 'Canberra')
            ->pluck('jobs.id');


        $recordsOnDecember = Record::whereDate('due_date', '>=', $date)
            ->whereDate('due_date', '<=', Carbon::today()->subMonth()->endOfMonth())
            ->where('status', Record::COMPLETE)
            ->whereIn('job_id', $pausedJobIds)
            ->whereNull('img_urls')
            ->groupBy('job_id')
            ->selectRaw('job_id , COUNT(*) as total_count, SUM(records.price) as total_price')
            ->get();

        foreach ($recordsOnDecember as $recordOnDecember) {
            $actualJob = Job::find($recordOnDecember->job_id);

            $creditJob = Job::create([
                'price' => $recordOnDecember->total_price * -1,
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
