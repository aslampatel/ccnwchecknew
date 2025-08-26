<?php

namespace App\Importers;

use App\Models\Address;
use App\Models\Client;
use App\Models\Company;
use App\Models\Entity;
use App\Models\FrequencyRule;
use App\Models\FrequencyRuleJob;
use App\Models\Job;
use App\Models\JobType;
use App\Models\Record;
use App\Models\Round;
use App\Services\Aworka\Models\LuxotticaModel;
use App\Services\FrequencyRule\ResetDueDate;
use App\Services\FrequencyRule\RoundDay;
use App\Services\Imports\ClientUtil;
use Carbon\Carbon;

class ImportJobs
{
    protected $line;
    protected $company;

    public function __construct(array $line, Company $company)
    {
        $this->line = $line;
        $this->company = $company;
    }

    public function modelBuilder(): LuxotticaModel
    {
        $model = new LuxotticaModel;
        $model->setClient($this->line[0]);
        $model->setAddress1($this->line[1]);
        $model->setSuburb($this->line[2]);
        $model->setState($this->line[3]);
        $model->setPostcode($this->line[4]);
        $model->setEntity($this->line[5]);

        $model->setEmailAddress($this->line[6]);
        $model->setName($this->line[7]);
        $model->setStoreCode($this->line[8]);
        $model->setRound($this->line[9]);
        $model->setPrice($this->line[10]);
        $model->setFrequency($this->line[11]);
        $model->setDay($this->line[12]);
        $model->setNextDue($this->line[13]);
        $model->setNotes($this->line[14]);

        return $model;
    }

    public function getPossibleDays(Round $round)
    {
        if ($round->day) return (new RoundDay($round))->getDay();
        $days = $round->jobs()->join('frequency_rule_job', 'jobs.id', '=', 'frequency_rule_job.job_id')
            ->join('frequency_rules', 'frequency_rules.id', '=', 'frequency_rule_job.frequency_rule_id')
            ->whereNull('frequency_rule_job.deleted_at')
            ->whereNull('frequency_rules.deleted_at')
            ->groupBy('frequency_rules.json_week_days')
            ->selectRaw('COUNT(*) as count, frequency_rules.json_week_days as days')->get()->sortByDesc('count')->first();

        return $days ? json_decode($days['days'])[0] : null;
    }


    public function getDay($day): string
    {
        switch (trim(strtolower($day))) {
            case 'monday':
                return 'MO';
            case 'tuesday':
                return 'TU';
            case 'wednesday':
                return 'WE';
            case 'thursday':
                return 'TH';
            case 'friday':
                return 'FR';
            case 'saturday':
                return 'SA';
            case 'sunday':
                return 'SU';
        }
    }

    public function import($inside = false)
    {
        $model = $this->modelBuilder();

        $ent_name = trim($model->getEntity());
        $entity = Entity::where('name', 'like', "%{$ent_name}%")->first();

        if (!$entity) {

            $client = (new ClientUtil($this->company))->findOrCreate($model);

            $entityAddress = Address::create($client->address->toArray()); // seperate address object then client

            $entity = Entity::create([
                'name' => $ent_name,
                'address_id' => $entityAddress->id,
                'client_id' => $client->id,
            ]);
        }

        $round = Round::where('name', $model->getRound())
            ->where('company_id', $this->company->id)
            ->first();

        if ($round) {
            if ($model->getDay() !== '-') {
                $days = explode(',', $model->getDay());
                $day = $this->getDay($days[0]);
            } else {
                $day = $this->getPossibleDays($round);
            }

            $jobAddress = new Address($round->address->toArray());

            if ($inside) {
                $jobType = JobType::where('job_type_name', 'Inside - Interior Window Cleaning')->where('company_id', $this->company->id)->first();
            } else {
                // Outside - Exterior Window Cleaning
                $jobType = JobType::where('job_type_name', 'Outside - Exterior Window Cleaning')->where('company_id', $this->company->id)->first();
            }

            $job = Job::where('name', trim($model->getName()))->where('type', $jobType->job_type_name)->where('company_id', $this->company->id)->first();
            if (!$job) {
                var_dump('job not found ' . $model->getName());
                $jobAddress->save();

                $job = Job::create([
                    'name' => trim($model->getName()),
                    'type' => $jobType->job_type_name,
                    'company_id' => $this->company->id,
                    'entity_id' => $entity->id,
                    'address_id' => $jobAddress->id,
                    'round_id' => $round->id,
                    'vendor_id' => $round->vendor->id,
                    'status' => strtolower(trim($model->getNextDue())) == 'paused' ?  Job::PAUSED : Job::ACTIVE,
                    'type'  => $jobType->job_type_name,
                    'price' => $model->getPrice() == '-' ? 0 : $model->getPrice(),
                    'job_type_id' => $jobType->id,
                    'first_service_date' => strtolower(trim($model->getNextDue())) != 'paused' ? new Carbon($model->getNextDue()) : Carbon::today()->startOfMonth(),
                    'notes' => $model->getNotes(),
                    'auto_complete' => true,
                    'store_code' => $model->getStoreCode(),
                ]);
            } else {
                $job->status = strtolower(trim($model->getNextDue())) == 'paused' ?  Job::PAUSED : Job::ACTIVE;
                $job->store_code = $model->getStoreCode();
                $job->price = $model->getPrice();
                $job->save();
            }

            // $job = Job::where('company_id', $this->company->id)->where('name',  trim($model->getEntity()) . ', ' . trim($model->getName()))
            //     ->where('type', $jobType->job_type_name)
            //     ->first();

            $interval = 2;
            $freq = FrequencyRule::MONTHLY;
            $setpos = null;

            if ($job) {
                if (trim($model->getFrequency())  == 'Fortnightly') {
                    $freq = FrequencyRule::WEEKLY;
                    $interval = 2;
                } elseif (trim($model->getFrequency()) == 'Weekly') {
                    $freq = FrequencyRule::WEEKLY;
                    $interval = 1;
                } elseif (trim($model->getFrequency())  == 'Monthly') {
                    $freq = FrequencyRule::MONTHLY;
                    $interval = 1;
                    $setpos = 3;
                } elseif (trim($model->getFrequency()) == '2 Monthly') {
                    $interval = 2;
                    $setpos = 3;
                    $freq = FrequencyRule::MONTHLY;
                } elseif (trim($model->getFrequency()) == '3 Monthly') {
                    $interval = 3;
                    $setpos = 3;
                    $freq = FrequencyRule::MONTHLY;
                }

                // assumption on single day per freq found
                $rule = FrequencyRule::where('interval', $interval)
                    ->where('freq', $freq)
                    ->where('json_week_days', 'like', "%{$day}%")
                    ->where('company_id', $this->company->id);

                if ($setpos) $rule->where('setpos', $setpos);
                $rule = $rule->first();

                if ($rule) {
                    FrequencyRuleJob::where('job_id', $job->id)
                        ->delete();

                    if (!$job->frequencyRules()->where('frequency_rules.id', $rule->id)
                        ->wherePivot('is_active', FrequencyRuleJob::ACTIVATED)->first()) {

                        $job->frequencyRules()->attach($rule->id, [
                            'is_active' => FrequencyRuleJob::ACTIVATED,
                            'effective_from' => strtolower(trim($model->getNextDue())) != 'paused' ? new Carbon($model->getNextDue()) : Carbon::today()->startOfMonth()
                        ]);
                    }

                    if (strtolower(trim($model->getNextDue())) != 'paused') {
                        // only create the record if not paused
                        // $job->records()->where('status', Record::COMPLETE)->whereDate('due_date', '<', Carbon::today()->subDays(1)->format('Y-m-d'))->delete();
                        // if (trim($model->getFrequency() == 'Weekly')) {
                        //     $job->upcomingRecords()->delete();
                        //     $nextDue = new Carbon($model->getNextDue());
                        //     $job->records()->create([
                        //         'due_date' => $nextDue,
                        //         'price' => $job->price,
                        //         'status' => $nextDue->lte(Carbon::today()) ? 'complete' : 'upcoming',
                        //         'vendor_id' => $job->vendor_id,
                        //         'date_complete' => $nextDue->lte(Carbon::today()) ? (new Carbon($model->getNextDue()))->addDays(2) : null
                        //     ]);
                        // } else {
                        (new ResetDueDate($job))->reset();
                        // }
                    }
                } else {
                    var_dump("missing rule for day {$day} job : {$model->getName()}");
                }
            }
        } else {
            var_dump($model->getRound());
        }
    }
}
