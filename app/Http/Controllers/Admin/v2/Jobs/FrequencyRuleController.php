<?php

namespace App\Http\Controllers\Admin\v2\Jobs;

use App\Events\JobFrequencyUpdatedNotify;
use App\Http\Controllers\BaseControllers\WebAppController;
use App\Http\Controllers\Controller;
use App\Http\Requests\v2\FrequencyRule\ManageFrequencyRuleRequest;
use App\Http\Requests\v2\FrequencyRule\StoreFrequencyRuleRequest;
use App\Http\Requests\v2\FrequencyRule\UpdateFrequencyRuleRequest;
use App\Jobs\CountJobInMonth;
use App\Models\FrequencyRule;
use App\Models\FrequencyRuleJob;
use App\Models\Job;
use App\Models\MonthlyJobOccurance;
use App\Repositories\Backend\FrequencyRuleJobRepository;
use App\Repositories\Backend\JobRepository;
use App\Services\FrequencyRule\BlockerRecordQueue;
use App\Services\FrequencyRule\ResetDueDate;
use Carbon\Carbon;

class FrequencyRuleController extends WebAppController
{
    protected $frequencyRuleJobRepository;

    protected $jobRepository;


    public function __construct(FrequencyRuleJobRepository $frequencyRuleJobRepository, JobRepository $jobRepository)
    {
        parent::__construct();

        $this->frequencyRuleJobRepository = $frequencyRuleJobRepository;
        $this->jobRepository = $jobRepository;
    }


    public function store(StoreFrequencyRuleRequest $request, Job $job)
    {
        $rule = FrequencyRule::findOrFail(request('rule_id'));

        $data = $request->only('effective_from');
        $data['frequency_rule_id'] =  $rule->id;
        $this->frequencyRuleJobRepository->create($data, $job);

        // Dispatch the job event to create/update the next record
        (new BlockerRecordQueue($job))->restartSchedule(true, true);

        // dispatch((new CountJobInMonth($job->vendor, $job))->onConnection('redis'));

        event(new JobFrequencyUpdatedNotify($job));

        return response()->json($job->load('frequencyRules'), 201);
    }



    public function update(UpdateFrequencyRuleRequest $request, Job $job, FrequencyRule $frequencyRule)
    {
        $frequencyRuleJob = FrequencyRuleJob::where('job_id', $job->id)->where('frequency_rule_id', $frequencyRule->id)->firstOrFail();

        $data = $request->only('effective_from');

        if (new Carbon(request('effective_from')) > Carbon::today())
            $data['is_active'] = FrequencyRuleJob::PENDING_ACTIVATION;
        else $data['is_active'] = FrequencyRuleJob::ACTIVATED;

        $frequencyRuleJob = $this->frequencyRuleJobRepository->update($frequencyRuleJob, $data);

        // Dispatch the job event to create/update the next record
        (new BlockerRecordQueue($job))->restartSchedule(true, true);

        // dispatch((new CountJobInMonth($job->vendor, $job))->onConnection('redis'));

        event(new JobFrequencyUpdatedNotify($job));

        return response()->json($frequencyRuleJob, 201);
    }


    public function destroy(ManageFrequencyRuleRequest $request, Job $job, FrequencyRule $frequencyRule)
    {
        $frequencyRuleJob = FrequencyRuleJob::where('job_id', $job->id)->where('frequency_rule_id', $frequencyRule->id)->firstOrFail();

        $this->frequencyRuleJobRepository->deleteById($frequencyRuleJob->id);

        // Dispatch the job event to create/update the next record
        (new BlockerRecordQueue($job))->restartSchedule(false);

        event(new JobFrequencyUpdatedNotify($job));

        // remove monthly occurance count for that job and frequency_rule_id
        MonthlyJobOccurance::where('job_id', $job->id)->where('frequency_rule_id', $frequencyRule->id)->delete();

        return response()->json($frequencyRuleJob, 201);
    }

    /**
     * The name of the resource
     *
     * @return string
     */
    protected function resourceName(): string
    {
        return '';
    }

    /**
     * The role of the user using the controller
     *
     * @return string
     */
    protected function userRole(): string
    {
        return '';
    }
}
