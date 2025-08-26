<?php

namespace App\Console\Commands\Fixes;

use App\Models\Falsified;
use App\Models\FrequencyRule;
use App\Models\FrequencyRuleJob;
use App\Models\Job;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Recurr\Rule;
use Recurr\Transformer\ArrayTransformer;
use Recurr\Transformer\Constraint\BetweenConstraint;

class FullScanRecords extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'full_scan:records';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Records Full Scan';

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
        $jobs = Job::where('auto_complete', true)
            ->whereNotIn('status', ['paused', 'cancelled'])
            ->whereHas('records', function ($q) {
                $q->whereDate('due_date', '>=', Carbon::today()->subMonth()->startOfMonth())
                    ->whereDate('due_date', '<=', Carbon::today()->subMonth()->endOfMonth());
            })
            ->whereHas('frequencyRules', function ($q) {
                // find all weekly jobs
                $q->where('freq', FrequencyRule::WEEKLY)
                    ->where('frequency_rule_job.is_active', FrequencyRuleJob::ACTIVATED)
                    ->where('interval', 1);
            })
            ->get();

        foreach ($jobs as $job) {

            $records = $job->records()->whereDate('due_date', '>=', Carbon::today()->subMonth()->startOfMonth())->whereDate('due_date', '<=', Carbon::today()->subMonth()->endOfMonth())->get();
            $countExpected = $this->getRecsWithFrequency($job) ? count($this->getRecsWithFrequency($job)) : null;
            if (!is_null($countExpected) && $records->count() != $countExpected) {

                $this->info('job number not as expected for job id :' . $job->id);
                Falsified::firstOrCreate([
                    'job_id' => $job->id,
                    'count' => $countExpected
                ]);

                // if less than expected
                if ($records->count() < $countExpected) {
                    $this->info('data less than expected id: ' . $job->id);
                    // create the new record
                    foreach ($this->getRecsWithFrequency($job) as $rec) {
                        $job->records()->firstOrCreate([
                            'due_date' => $rec->getStart()->format('Y-m-d')
                        ], [
                            'due_date' => $rec->getStart()->format('Y-m-d'),
                            'status' => 'complete',
                            'date_complete' => Carbon::instance($rec->getStart())->addDays(2)->format('Y-m-d'),
                            'vendor_id' => $job->vendor_id,
                            'price' => $job->price,
                        ]);
                    }
                } else {
                    $this->info('data more than expected id: ' . $job->id);
                }
            }
        }
    }


    public function getRecsWithFrequency(Job $job)
    {
        $freq = $job->frequencyRules()->wherePivot('is_active', FrequencyRuleJob::ACTIVATED)
            ->first();

        if (!$freq) {
            $this->info('no avilable freq');
            return null;
        }

        $rule = (new Rule())
            ->setStartDate($job->first_service_date)
            ->setFreq($freq->freq)
            ->setInterval($freq->interval)
            ->setByDay($freq->week_days);

        $transformer = new ArrayTransformer();
        $constraint = new BetweenConstraint(Carbon::today()->subMonth()->startOfMonth(), Carbon::today()->subMonth()->endOfMonth(), $inc = true);

        $recurrencies = $transformer->transform($rule, $constraint)->toArray();

        return $recurrencies;
    }
}
