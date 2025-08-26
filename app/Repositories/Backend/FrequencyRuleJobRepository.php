<?php

namespace App\Repositories\Backend;

use App\Exceptions\GeneralException;
use App\Models\FrequencyRuleJob;
use App\Models\Job;
use App\Repositories\BaseRepository;
use DB;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class FrequencyRuleJobRepository extends BaseRepository
{

    /**
     * FrequencyRuleJobRepository constructor.
     *
     * @param  FrequencyRuleJobRepository  $model
     */
    public function __construct(FrequencyRuleJob $model)
    {
        $this->model = $model;
    }

    /**
     * @param int    $paged
     * @param string $orderBy
     * @param string $sort
     *
     * @return mixed
     */
    public function getActivePaginated($paged = 25, $orderBy = 'created_at', $sort = 'desc'): LengthAwarePaginator
    {
        return $this->model
            ->orderBy($orderBy, $sort)
            ->paginate($paged);
    }


    /**
     * @param int    $paged
     * @param string $orderBy
     * @param string $sort
     *
     * @return LengthAwarePaginator
     */
    public function getDeletedPaginated($paged = 25, $orderBy = 'created_at', $sort = 'desc'): LengthAwarePaginator
    {
        return $this->model
            ->onlyTrashed()
            ->orderBy($orderBy, $sort)
            ->paginate($paged);
    }

    /**
     * @param array     $data
     * @param Job       $job
     *
     * @return Job
     * @throws \Exception
     * @throws \Throwable
     */
    public function create(array $data, Job $job): FrequencyRuleJob
    {
        return DB::transaction(function () use ($data, $job) {
            $frequencyRuleJob = FrequencyRuleJob::create([
                'frequency_rule_id' => $data['frequency_rule_id'],
                'effective_from' => $data['effective_from'],
                'is_active' => $data['is_active'],
                'job_id' => $job->id,
            ]);

            if ($frequencyRuleJob) {
                // this is new rule if directly activated
                // make other activated rules deactivated
                if ($frequencyRuleJob->is_active == FrequencyRuleJob::ACTIVATED) {
                    FrequencyRuleJob::where('is_active', FrequencyRuleJob::ACTIVATED)
                        ->where('id', '!=', $frequencyRuleJob->id)
                        ->where('job_id', $job->id)
                        ->update(['is_active' => FrequencyRuleJob::DEACTIVATED]);
                }

                return $frequencyRuleJob;
            }

            throw new GeneralException(__('backend_frequency_rule_job.exceptions.create_error'));
        });
    }

    /**
     * @param FrequencyRuleJob  $frequencyRuleJob
     * @param array     $data
     *
     * @return FrequencyRuleJob
     * @throws GeneralException
     * @throws \Exception
     * @throws \Throwable
     */
    public function update(FrequencyRuleJob $frequencyRuleJob, array $data): FrequencyRuleJob
    {
        return DB::transaction(function () use ($frequencyRuleJob, $data) {
            if ($frequencyRuleJob->update($data)) {
                // this is new rule if directly activated
                // make other activated rules deactivated

                if ($frequencyRuleJob->is_active == FrequencyRuleJob::ACTIVATED) {
                    FrequencyRuleJob::where('is_active', FrequencyRuleJob::ACTIVATED)
                        ->where('id', '!=', $frequencyRuleJob->id)
                        ->where('job_id', $frequencyRuleJob->job_id)
                        ->update(['is_active' => FrequencyRuleJob::DEACTIVATED]);
                }
                return $frequencyRuleJob;
            }

            throw new GeneralException(__('backend_frequency_rule_job.exceptions.update_error'));
        });
    }

    /**
     * @param FrequencyRuleJob $frequencyRuleJob
     *
     * @return FrequencyRuleJob
     * @throws GeneralException
     * @throws \Exception
     * @throws \Throwable
     */
    public function forceDelete(FrequencyRuleJob $frequencyRuleJob): FrequencyRuleJob
    {
        if (is_null($frequencyRuleJob->deleted_at)) {
            throw new GeneralException(__('backend_frequency_rule_job.exceptions.delete_first'));
        }

        return DB::transaction(function () use ($frequencyRuleJob) {
            if ($frequencyRuleJob->forceDelete()) {
                return $frequencyRuleJob;
            }

            throw new GeneralException(__('backend_frequency_rule_job.exceptions.delete_error'));
        });
    }

    /**
     * Restore the specified soft deleted resource.
     *
     * @param FrequencyRuleJob $frequencyRuleJob
     *
     * @return FrequencyRuleJob
     * @throws GeneralException
     */
    public function restore(FrequencyRuleJob $frequencyRuleJob): FrequencyRuleJob
    {
        if (is_null($frequencyRuleJob->deleted_at)) {
            throw new GeneralException(__('backend_frequency_rule_job.exceptions.cant_restore'));
        }

        if ($frequencyRuleJob->restore()) {
            return $frequencyRuleJob;
        }

        throw new GeneralException(__('backend_frequency_rule_job.exceptions.restore_error'));
    }
}
