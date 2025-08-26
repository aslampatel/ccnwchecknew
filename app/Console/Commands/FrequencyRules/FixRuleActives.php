<?php

namespace App\Console\Commands\FrequencyRules;

use App\Models\FrequencyRuleJob;
use Carbon\Carbon;
use Illuminate\Console\Command;

class FixRuleActives extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'fix:frequency_rule:activates';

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
        $freqsJobs = FrequencyRuleJob::has('job')->has('frequencyRule')->whereDate('effective_from', '<=', Carbon::today())->orderBy('effective_from', 'desc')->get()->groupBy('job_id');
        foreach ($freqsJobs as $key => $freqsJob) {
            $freq = $freqsJob->first();
            if ($freq) {
                $freq->is_active = FrequencyRuleJob::ACTIVATED;
                $freq->save();
            }
        }


        // set all future to be futures
        $futureFreqs = FrequencyRuleJob::has('job')->has('frequencyRule')->whereDate('effective_from', '>', Carbon::today())->orderBy('effective_from', 'desc')->get()->groupBy('job_id');
        foreach ($futureFreqs as $futureFreq) {
            $futureFreq->is_active = FrequencyRuleJob::PENDING_ACTIVATION;
            $futureFreq->save();
        }
    }
}
