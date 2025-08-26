<?php

namespace App\Console\Commands\FrequencyRules;

use App\Models\FrequencyRuleJob;
use Carbon\Carbon;
use Illuminate\Console\Command;


class SetActiveRule extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'job:frequency_rules:active';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = '[TOOLS] Set active or inactive for frequency rule';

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
        $freqs = FrequencyRuleJob::has('job')->has('frequencyRule')->groupBy('job_id')->selectRaw('COUNT(*) as freq_rule_count, job_id')->get();
        $multFreq = collect();
        foreach ($freqs as $freq) {
            // find all jobs that have 2 freqs
            if ($freq->freq_rule_count > 1) {
                $multFreq->push($freq);
            }
        }

        $freqGroups = FrequencyRuleJob::has('job')->has('frequencyRule')->whereIn('job_id', $multFreq->pluck('job_id'))->orderBy('effective_from', 'desc')->get()->groupBy('job_id');
        foreach ($freqGroups as $freqGroup) {
            foreach ($freqGroup as $freq) {
                $futureFreq = null;
                if (new Carbon($freq->effective_from) > Carbon::now()) {
                    $freq->is_active = FrequencyRuleJob::PENDING_ACTIVATION;
                    $freq->save();
                    $futureFreq = $freq;
                } else {
                    if ($futureFreq) {
                        if ($freq->id !== $freqGroup[1]->id) {
                            $freq->is_active = FrequencyRuleJob::DEACTIVATED;
                            $freq->save();
                        }
                    } elseif ($freq->id !== $freqGroup->first()->id) {
                        $freq->is_active = FrequencyRuleJob::DEACTIVATED;
                        $freq->save();
                    }
                }
            }
        }
    }
}
