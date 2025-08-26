<?php

namespace App\Console\Commands\Fixes;

use App\Events\JobModified;
use App\Models\FrequencyRule;
use App\Models\FrequencyRuleJob;
use App\Models\Job;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Recurr\Rule;
use Recurr\Transformer\ArrayTransformer;

class FixBadDueDates extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'fix:bad:due_dates';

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
        $jobs = Job::has('records')->get();
        foreach ($jobs as $job) {

            $freqRule = $job->frequencyRules()->wherePivot('is_active', FrequencyRuleJob::ACTIVATED)->first();
            if ($freqRule) {
                if (!$job->upcomingRecords()->first() && !$job->records()->where('status', 'uploaded')->latest()->first()) {
                    if (strpos($freqRule->text, 'one off') !== false) {
                        $this->info('job id ' . $job->id);
                        $this->info('this job has no upcoming due date.');
                        // if no upcoming records found
                        event(new JobModified($job));

                        $this->info('==================================================');
                    }
                } else {
                    // find all dates
                    $records = $job->records()->whereDate('due_date', '>=', Carbon::today()->startOfMonth())->whereDate('due_date', '<=', Carbon::today()->endOfMonth())->get();
                    $runFix = false;
                    foreach ($records as $record) {
                        $countBetweens = $job->records()->whereDate('due_date', '>=', (new Carbon($record->due_date))->subDays(2))
                            ->whereDate('due_date', '<=', (new Carbon($record->due_date))->addDays(2))
                            ->where('id', '!=', $record->id)
                            ->where('status', 'complete')
                            ->orderBy('due_date', 'asc')
                            ->count();

                        if ($countBetweens > 0) {
                            // check if there is a frequency rule job in the 
                            $freqRuleJob = FrequencyRuleJob::withTrashed()
                                ->where('job_id', $job->id)
                                ->whereDate('effective_from', '>=', Carbon::today()->startOfMonth())
                                ->whereDate('effective_from', '<=', Carbon::today()->endOfMonth())
                                ->whereHas('frequencyRule', function ($q) {
                                    $q->where('freq', FrequencyRule::WEEKLY);
                                })
                                ->get();

                            $moreThanOneDay = $this->isMoreThanOneDayInWeek($freqRuleJob);
                            $this->info('job id ' . $job->id);
                            $this->info('Interbetween ' . $countBetweens);
                            if ($moreThanOneDay) $this->info("this job might be happening more than once in a week");

                            if (!$moreThanOneDay && !$runFix && ($freqRule->freq == FrequencyRule::MONTHLY
                                || ($freqRule->freq == FrequencyRule::WEEKLY && $freqRule->interval == 2))) {
                                // run this for fortnightly job
                                // or monthly job
                                $this->info('running a fix');
                                // only do this if run fix hasnt been done
                                // and if the job is one day per month / week
                                $qData = $job->records()->where('job_id', $job->id) // protection: only records under the job
                                    ->where('id', '!=', $record->id)
                                    ->whereDate('due_date', '>', $record->due_date)
                                    ->whereNull('img_urls')
                                    ->whereNull('upload_at')
                                    ->whereNull('signature_url')
                                    ->whereIn('status', ['complete',]); //usually the status is complete or upcoming (just remove this) to make clean new records

                                $qData->delete();
                                if (!$qData->first()) {
                                    $this->info('no qdata');

                                    if (!$record->upload_at) {
                                        $this->info('deleted the first data because no image at this');
                                        $record->delete();
                                    }
                                }

                                event(new JobModified($job));
                                $runFix = true;
                            }


                            $this->info('==================================================');
                        }
                    }
                }
            } else {
                $this->info('job id ' . $job->id);
                $this->info("this job has no active frequency rule");

                $this->info('==================================================');
            }
        }
    }


    private function isMoreThanOneDayInWeek($frequencyRuleJobs): bool
    {
        foreach ($frequencyRuleJobs as $frj) {
            $weekDays = $frj->frequencyRule->week_days;
            var_dump($weekDays);
            if (count($weekDays) > 1) return true;
        }

        return false;
    }
}
