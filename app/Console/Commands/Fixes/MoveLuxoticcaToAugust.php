<?php

namespace App\Console\Commands\Fixes;

use App\Models\Company;
use App\Models\FrequencyRuleJob;
use App\Models\Job;
use App\Models\JobType;
use App\Services\Aworka\Models\LuxotticaModel;
use App\Services\FrequencyRule\ResetDueDate;
use Carbon\Carbon;
use Illuminate\Console\Command;

class MoveLuxoticcaToAugust extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'move:luxottica:august {filename} {inside=1}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = '[Tools] moving all luxoticca to august';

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
        $lines = [];
        $fhandle = fopen(storage_path($this->argument('filename')), 'r');
        while (!feof($fhandle)) {

            $csvLine = fgetcsv($fhandle, 0, ',');

            if ($csvLine[0] != 'CLIENT NAME' && $csvLine !== false) $lines[] = $csvLine;
        }
        fclose(($fhandle));

        foreach ($lines as $line) {
            $model = $this->createModel($line);
            $this->moveDate($model, $this->argument('inside') == '1' ? true : false) ;
        }
    }


    public function createModel(array $line): LuxotticaModel
    {
        $model = new LuxotticaModel;
        $model->setClient($line[0]);
        $model->setAddress1($line[1]);
        $model->setSuburb($line[2]);
        $model->setState($line[3]);
        $model->setPostcode($line[4]);
        $model->setEntity($line[5]);

        $model->setEmailAddress($line[6]);
        $model->setName($line[7]);
        $model->setStoreCode($line[8]);
        $model->setRound($line[9]);
        $model->setPrice($line[10]);
        $model->setFrequency($line[11]);
        $model->setNotes($line[12]);

        return $model;
    }


    // TODO: move first date of service to august the first
    // make sure the fortnightly to be around 10 august
    public function moveDate(LuxotticaModel $model, $inside = false)
    {
        $company = Company::first();
        if ($inside) {
            $jobType = JobType::where('job_type_name', 'Inside - Interior Window Cleaning')->where('company_id', $company->id)->first();
        } else {
            // Outside - Exterior Window Cleaning
            $jobType = JobType::where('job_type_name', 'Outside - Exterior Window Cleaning')->where('company_id', $company->id)->first();
        }

        $job = Job::where('type', $jobType->job_type_name)->where('name', trim($model->getName()))->first();

        if ($job) {
            $job->first_service_date = new Carbon('2020-08-01');
            $job->save();

            $frequencyRule = $job->frequencyRules()->wherePivot('is_active', FrequencyRuleJob::ACTIVATED)->first();
            if ($frequencyRule) {
                $frj = FrequencyRuleJob::where('frequency_rule_id', $frequencyRule->id)->where('job_id', $job->id)->where('is_active', FrequencyRuleJob::ACTIVATED)->first();
                $frj->effective_from = $job->first_service_date;
                $frj->save();

                // reset all the due dates;
                (new ResetDueDate($job))->reset();
            }
        }
    }
}
