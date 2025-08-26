<?php

namespace App\Console\Commands;

use App\Models\Falsified;
use App\Models\FrequencyRule;
use App\Models\FrequencyRuleJob;
use App\Models\Job;
use App\Models\RecordQueue;
use App\Services\FrequencyRule\RoundDay;
use App\Services\FrequencyRule\Rules\SetPositionParser;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Collection;
use Recurr\Rule;
use Recurr\Transformer\ArrayTransformer;
use Recurr\Transformer\Constraint\BetweenConstraint;

class ScanRecordsSchedule extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'scan:records:schedule {lower=yes}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Scan Records Schedule';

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

        /**
         * linear scan for
         * weekly
         * fortnightly
         * monthly
         * 2 monthly
         * 3 monthly
         */
        $jobs = Job::where('status', Job::ACTIVE)
            ->where(function ($q) {
                $q->where('is_credit_note', false)
                    ->orWhereNull('is_credit_note');
            })
            ->where('auto_complete', true)
            ->whereHas('records', function ($q) {
                $q->whereDate('due_date', '>=', Carbon::today()->startOfMonth())
                    ->whereDate('due_date', '<=', Carbon::today()->endOfMonth());
            })
            ->whereHas('frequencyRules', function ($q) {
                $q->where('is_active', FrequencyRuleJob::ACTIVATED)
                    ->where('freq', FrequencyRule::WEEKLY)
                    ->where('interval', 2);
            })
            ->get();

        foreach ($jobs as $job) {
            $arr = $this->getRecsWithFrequency($job);
            if ($arr) {
                $records = $job->records()->whereDate('due_date', '>=', Carbon::today()->startOfMonth())
                    ->whereDate('due_date', '<=', Carbon::today()->endOfMonth());

                $arrCollection = collect($arr);

                if (trim(strtolower($this->argument('lower'))) == 'no') {
                    if ($records->count() > $arrCollection->count()) {
                        $this->info('differece job id: ' . $job->id);
                        Falsified::updateOrCreate([
                            'job_id' => $job->id,
                            'for' => Falsified::TWO_MONTHLY,
                        ], [
                            'expected' => $arrCollection->count(),
                            'count' => $records->count()
                        ]);

                        // check the queue;
                        $latestInList = $records->orderBy('due_date', 'desc')->first();
                        $rq = RecordQueue::where('record_id', $latestInList->id)->first();

                        $this->printReportUpper($job, $rq, $arrCollection, $records);

                        // $this->deleteMissedData($job);
                    }
                } else {
                    if ($records->count() < $arrCollection->count()) {
                        $this->info('differece job id: ' . $job->id);
                        Falsified::updateOrCreate([
                            'job_id' => $job->id,
                            'for' => Falsified::TWO_MONTHLY,

                        ], [
                            'expected' => $arrCollection->count(),
                            'count' => $records->count()
                        ]);

                        // check the queue;
                        $latestInList = $records->orderBy('due_date', 'desc')->first();
                        $rq = RecordQueue::where('record_id', $latestInList->id)
                            ->where('is_run', true)
                            ->first();

                        $this->printReportLower($job, $rq, $arrCollection, $records);

                        // run fix if it is lower and the latest upcoming is in future (> today)
                        // and no record queue and if exists in record queue, it is not run yet
                        // by creating new records in
                        // create the new record
                        // 
                        if (!$rq && (new Carbon($latestInList->due_date))->lt(Carbon::today()) && $records->count() < 3) {
                            $this->info('running fix for lower');
                            foreach ($this->getRecsWithFrequency($job) as $rec) {
                                $dued = $job->records()->whereDate('due_date', $rec->getStart()->format('Y-m-d'))->first();
                                if (!$dued) {
                                    $job->records()->create([
                                        'due_date' => $rec->getStart()->format('Y-m-d'),
                                        'status' => 'complete',
                                        'date_complete' => Carbon::instance($rec->getStart())->addDays(2)->format('Y-m-d'),
                                        'vendor_id' => $job->vendor_id,
                                        'price' => $job->price,
                                    ]);
                                }
                            }
                        }
                    }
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

        if ($job->round->day) $days = [(new RoundDay($job->round))->getDay()];
        else $days = $freq->week_days;

        $start = max(new Carbon($freq->pivot->effective_from), new Carbon($job->first_service_date));

        $rule = (new Rule())
            ->setStartDate($start)
            ->setFreq($freq->freq)
            ->setInterval($freq->interval)
            ->setByDay($days);

        $rule = (new SetPositionParser($freq))->setByPos($rule, $start);

        $transformer = new ArrayTransformer();
        $constraint = new BetweenConstraint(Carbon::today()->startOfMonth(), Carbon::today()->endOfMonth(), $inc = true);

        $recurrencies = $transformer->transform($rule, $constraint)->toArray();

        return $recurrencies;
    }


    private function printReportUpper(Job $job, RecordQueue $rq  = null, Collection $arrCollection,  $records)
    {
        $latestInList = $records->orderBy('due_date', 'desc')->first();
        if ($rq && (new Carbon($latestInList->due_date))->lte(Carbon::today())) {
            $this->info('above the normal count. should be: ' . $arrCollection->count() . " job id : {$job->id}");
            $this->info("counted {$records->count()}");
            $this->info("there is rq will run at " . $rq->create_record_at);
            $this->info('==========================================');
        } else if (!$rq) {
            $this->info('no rq and larger than expected job ' . $job->id . ' should be : ' . $arrCollection->count());
            $this->info('==========================================');
        } else {
            $this->info('what ever the condition check duplicates');
            $this->info('==========================================');
        }
        $this->findAndDeleteDuplicateRecords($job);
    }

    private function printReportLower(Job $job, RecordQueue $rq  = null, Collection $arrCollection, $records)
    {
        $latestInList = $records->orderBy('due_date', 'desc')->first();
        if ($rq && (new Carbon($latestInList->due_date))->lt(Carbon::today())) {
            $this->info('below the normal count. should be: ' . $arrCollection->count() . " job id : {$job->id}");
            $this->info("counted {$records->count()}");
            $this->info("there is rq will run at " . $rq->create_record_at);
            $this->info('==========================================');
        } else if (!$rq) {
            $this->info('no rq and lower than expected job ' . $job->id . ' should be : ' . $arrCollection->count());
            foreach ($this->getRecsWithFrequency($job) as $rec) {
                $dued = $job->records()->whereDate('due_date', $rec->getStart()->format('Y-m-d'))->first();
                if (!$dued) {
                    $job->records()->create([
                        'due_date' => $rec->getStart()->format('Y-m-d'),
                        'status' => 'complete',
                        'date_complete' => Carbon::instance($rec->getStart())->addDays(2)->format('Y-m-d'),
                        'vendor_id' => $job->vendor_id,
                        'price' => $job->price,
                    ]);
                }
            }
            $this->info('==========================================');
        }
    }

    /**
     * for monthly data only
     */
    private function deleteMissedData(Job $job): bool
    {
        $record = $job->records()->whereDate('due_date', '>=', Carbon::today()->startOfMonth())
            ->whereDate('due_date', '<=', Carbon::today()->endOfMonth())
            ->whereNull('img_urls')
            ->whereNull('signature_url')->orderBy('due_date', 'desc')->first();

        // delete any except the one without signatures or images
        // and leave one

        $job->records()->whereDate('due_date', '>=', Carbon::today()->startOfMonth())
            ->whereDate('due_date', '<=', Carbon::today()->endOfMonth())
            ->whereNull('img_urls')
            ->whereNull('signature_url')
            ->where('id', '!=', $record->id)->delete();

        return true;
    }

    public function findAndDeleteDuplicateRecords(Job $job)
    {
        // lets find the above thershold job and do deletion on
        $recordGroupByDueDates = $job->records()->whereDate('due_date', '>=', Carbon::today()->startOfMonth())
            ->whereDate('due_date', '<=', Carbon::today()->endOfMonth())
            ->groupBy('due_date')->selectRaw('due_date, COUNT(*) as record_count, MAX(id) as max_record_id_per_group')->get();
        // dd($recordGroupByDueDates);
        $duplicateRecords =  $recordGroupByDueDates->filter(function ($value, $key) {
            return $value->record_count > 1;
        });

        foreach ($duplicateRecords as $duplicateRecordGroup) {
            $duplicatedRecord = $job->records()->whereDate('due_date', '>=', Carbon::today()->startOfMonth())
                ->whereDate('due_date', '<=', Carbon::today()->endOfMonth())->whereDate('due_date', '=', $duplicateRecordGroup->due_date)
                ->whereNull('img_urls')
                ->whereNull('signature_url')
                ->first();

            if ($duplicatedRecord) {
                $this->info("record duplicated : " . $duplicatedRecord->id);
                $this->info("job id : {$job->id}");
                $duplicatedRecord->delete();
            }
        }
    }
}
