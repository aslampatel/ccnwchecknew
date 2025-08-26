<?php

namespace App\Console\Commands\Fixes;

use App\Jobs\CreateRecordQueue;
use App\Models\FrequencyRule;
use App\Models\FrequencyRuleJob;
use App\Models\Job;
use App\Models\Record;
use App\Services\FrequencyRule\RoundDay;
use Carbon\Carbon;
use DB;
use Illuminate\Console\Command;
use Recurr\Rule;
use Recurr\Transformer\ArrayTransformer;
use Recurr\Transformer\Constraint\BetweenConstraint;

class FixDoubleDatesRecordSeptember extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'fix:double_dates:september';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Fix double dates in september records';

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
        $possibleRecordIssues = Record::whereDate('due_date', '>=', Carbon::today()->startOfMonth()->format('Y-m-d'))
            ->whereDate('due_date', '<=', Carbon::today()->endOfMonth()->format('Y-m-d'))
            ->where('status', Record::UPCOMING)
            ->groupBy('job_id')
            ->select('job_id', DB::raw('count(*) as count'))
            ->get()->filter(function ($value, $key) {
                return $value->count > 1;
            });

        $records = Record::whereIn('job_id', $possibleRecordIssues->pluck('job_id'))
            ->where('status', Record::UPCOMING)
            ->whereDate('due_date', '>=', Carbon::today()->startOfMonth()->format('Y-m-d'))
            ->whereDate('due_date', '<=', Carbon::today()->endOfMonth()->format('Y-m-d'))
            ->orderBy('job_id', 'asc')
            ->get();

        foreach ($records as $record) {

            $dates = $this->getRecsWithFrequency($record->job);
            if ($dates) {
                $dates = collect($dates)->map(function ($value, $key) {
                    return (Carbon::instance($value->getStart()))->format('Y-m-d');
                })->all();

                $dueDate = (new Carbon($record->due_date))->format('Y-m-d');

                $this->info('==============');
                if (in_array($dueDate, $dates)) {
                    $this->retainRecord($record, $dates);
                } else {
                    $this->removeRecord($record, $dates);
                }
            }
        }
    }


    public function removeRecord(Record $record, array $dates)
    {
        $this->info('due not in dates');
        $this->info("record id {$record->id}. due : {$record->due_date}");
        $this->info("job id {$record->job->id}");
        $this->info('dates:');

        // just var dump it. i know but i need to check the dates in list
        var_dump($dates);

        // remove all of its record queues
        $record->recordQueues()->delete();

        $record->friday_delete = true; /// mentioning this is friday delete
        $record->save();

        // then we delete
        $record->delete();
    }


    public function retainRecord(Record $record, array $dates)
    {
        $this->info('<fg=blue;bg=yellow>due in dates</>');
        $this->info("<fg=blue;bg=yellow>record id {$record->id}. due : {$record->due_date}</>");
        $this->info("<fg=blue;bg=yellow>job id {$record->job->id}.</>");

        // just var dump it. i know but i need to check the dates in list
        var_dump($dates);

        // check if the record queue has not been created for this job
        if ((new Carbon($record->due_date))->lt(Carbon::today())) {
            if (!$record->recordQueues()->first()) {
                dispatch(new CreateRecordQueue($record));
                $this->info('<fg=blue;bg=yellow>Created new record queue</>');
            } else {
                $this->info('<fg=blue;bg=yellow>Job has record queue</>');
            }
        } else {
            $this->info('<fg=red>Not today</>');
        }
    }


    public function getRecsWithFrequency(Job $job)
    {
        $freq = $job->frequencyRules()->wherePivot('is_active', FrequencyRuleJob::ACTIVATED)->first();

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

        if ($freq->freq == FrequencyRule::YEARLY) {
            $weekStart = $start->weekOfMonth + 1;
            $monthStart = $start->month;

            if ($weekStart > 4) {
                $weekStart = 2; // set max week to 4;
                $monthStart = $start->month + 1; // next month
            }

            // year rule
            $rule = $rule->setBySetPosition([$weekStart])
                ->setByMonth([$monthStart]);
        } elseif (!empty($freq->setpos)) $rule = $rule->setBySetPosition(explode(',', $freq->setpos));

        $transformer = new ArrayTransformer();
        $constraint = new BetweenConstraint(Carbon::today()->startOfMonth(), Carbon::today()->endOfMonth(), true);

        return $transformer->transform($rule, $constraint)->toArray();
    }
}
