<?php

namespace App\Repositories\Backend;

use App\Exceptions\GeneralException;
use App\Models\Entity;
use App\Models\Job;
use App\Models\Record;
use App\Models\Round;
use App\Repositories\BaseRepository;
use App\Services\FrequencyRule\ResetDueDate;
use DB;
use Carbon\Carbon;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class JobRepository extends BaseRepository
{

    private $recordRepository;
    /**
     * JobRepository constructor.
     *
     * @param  JobRepository  $model
     */
    public function __construct(Job $model, RecordRepository $recordRepository)
    {
        $this->model = $model;
        $this->recordRepository = $recordRepository;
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
     * @return mixed
     */
    public function search($query, $entities = [], $paged = 25, $orderBy = 'created_at', $sort = 'desc'): LengthAwarePaginator
    {
        $query =  $this->model
            ->whereIn('entity_id', $entities)
            ->where(function ($q) use ($query) {
                $q->where('name', 'like', "%${query}%")
                    ->orWhere('id', 'like', "%{$query}%");
            })
            ->orderBy($orderBy, $sort);

        return $query->paginate($paged);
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
     * @param Round     $round
     * @param Entity    $entity
     *
     * @return Job
     * @throws \Exception
     * @throws \Throwable
     */
    public function create(array $data, Round $round, Entity $entity): Job
    {
        $data['is_credit_note'] = isset($data['is_credit_note']) ? $data['is_credit_note'] == 'true' : false;

        $nameChunks = collect(explode(',', $data['name']));
        $data['store_name'] = trim($nameChunks->first());
        $data['location_name'] = implode(' ', $nameChunks->splice(1)->all());

        return DB::transaction(function () use ($data, $round, $entity) {
            $job = $this->model->create([
                'name' => $data['name'],
                'email' => $data['email'],
                'type' =>  $data['type'] ?? '',
                'job_code' =>  $data['job_code'] ?? '',
                'job_type_id' => $data['job_type_id'] ?? null,
                'price' => !$data['is_credit_note'] ? $data['price'] : $data['price'] * -1,
                'round_id' => $data['round_id'] ?? $round->id,
                'store_code' => $data['store_code'] ?? null,
                'entity_id' => $data['entity_id'] ?? $entity->id,
                'vendor_id' => $data['vendor_id'] ?? $round->vendor_id,
                'first_service_date' => $data['first_service_date'],
                'last_service_date' => $data['last_service_date'] ?? null,
                'auto_complete' => $data['auto_complete'] ?? false,
                'company_id' => $data['company_id'],
                'address_id' => $data['address_id'],
                'is_credit_note' => $data['is_credit_note'] ?? false,
                'store_name' => $data['store_name'] ?? null,
                'location_name' => $data['location_name'] ?? null,
                'credit_note_job_id' => $data['credit_note_job_id'] ?? null,
                'sale_rep1_id' => $data['sale_rep1_id'] ?? null,
                'sale_rep2_id' => $data['sale_rep2_id'] ?? null,
                'sale_rep1_percentage' => $data['sale_rep1_percentage'] ?? null,
                'sale_rep2_percentage' => $data['sale_rep2_percentage'] ?? null,
                'use_fixed_price' => $data['use_fixed_price'] ?? false,
                'fixed_price' => $data['fixed_price'] ?? null,
            ]);

            if ($job) {
                // If the job created doesn't have a vendor ID, then it was not
                // assigned to neither a round nor vendor.
                $job->status = !$job->vendor_id ? 'new' : 'active';
                $job->save();

                return $job;
            }

            throw new GeneralException(__('backend_jobs.exceptions.create_error'));
        });
    }

    /**
     * @param Job  $job
     * @param array     $data
     *
     * @return Job
     * @throws GeneralException
     * @throws \Exception
     * @throws \Throwable
     */
    public function update(Job $job, array $data): Job
    {
        $data['price']         = !$data['is_credit_note'] ? $data['price'] : -1 * $data['price'];
        //
        $nameChunks            = collect(explode(',', $data['name']));
        $data['store_name']    = trim($nameChunks->first());
        $data['location_name'] = implode(' ', $nameChunks->splice(1)->all());

        return DB::transaction(function () use ($job, $data) {
            $hasReassigned = false;
            if (isset($data['round_id']) && $data['round_id'] != $job->round_id) {
                // if round is modified 
                // check the vendor id 
                $data['vendor_id'] =  Round::findOrFail($data['round_id'])->vendor_id;
                $hasReassigned = $job->vendor_id != $data['vendor_id'];
            }

            if ($job->update($data)) {
                // If the job created doesn't have a vendor ID, then it was not
                // assigned to neither a round nor vendor.
                if (!$job->vendor_id) {
                    $job->status = 'new';
                    $job->save();
                }

                $record = $job->records()->where('status', Record::UPCOMING)->orderBy('due_date', 'desc')->first();
                if ($record) {
                    // assumption upcoming records per job is only one
                    $record = $this->recordRepository->update($record, [
                        'price' => $job->price
                    ]);
                }

                if ($hasReassigned) {
                    // if job is also reassigned
                    $job->records()->where('status', Record::UPCOMING)->update(['vendor_id' => $job->vendor_id]);
                }


                if (isset($data['last_service_date'])) {
                    // only has last_service_date in the request
                    (new ResetDueDate($job))->deleteUpcomingWithConstraint(Carbon::parse($data['last_service_date']));
                }

                return $job;
            }

            throw new GeneralException(__('backend_jobs.exceptions.update_error'));
        });
    }

    /**
     * @param Job $job
     *
     * @return Job
     * @throws GeneralException
     * @throws \Exception
     * @throws \Throwable
     */
    public function forceDelete(Job $job): Job
    {
        if (is_null($job->deleted_at)) {
            throw new GeneralException(__('backend_jobs.exceptions.delete_first'));
        }

        return DB::transaction(function () use ($job) {
            if ($job->forceDelete()) {
                return $job;
            }

            throw new GeneralException(__('backend_jobs.exceptions.delete_error'));
        });
    }

    /**
     * Restore the specified soft deleted resource.
     *
     * @param Job $job
     *
     * @return Job
     * @throws GeneralException
     */
    public function restore(Job $job): Job
    {
        if (is_null($job->deleted_at)) {
            throw new GeneralException(__('backend_jobs.exceptions.cant_restore'));
        }

        if ($job->restore()) {
            return $job;
        }

        throw new GeneralException(__('backend_jobs.exceptions.restore_error'));
    }
}