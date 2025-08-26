<?php

namespace App\Repositories\Backend;

use App\Exceptions\GeneralException;
use App\Models\Job;
use App\Models\Record;
use App\Repositories\BaseRepository;
use DB;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class RecordRepository extends BaseRepository
{

    /**
     * RecordRepository constructor.
     *
     * @param  RecordRepository  $model
     */
    public function __construct(Record $model)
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
     *
     * @return Record
     * @throws \Exception
     * @throws \Throwable
     */
    public function create(array $data, Job $job): Record
    {
        return DB::transaction(function () use ($data, $job) {

            $record = $this->model->create([
                'job_id' => $job->id,
                'vendor_id' => $job->vendor_id,
                'subcontractor_id' => $data['subcontractor_id'] ?? null,
                'due_date' => $data['due_date'] ?? null,
                'status' => $data['status'] ?? Record::UPCOMING,
                'date_complete' => $data['date_complete'] ?? null,
                'upload_at' => $data['upload_at'] ?? null,
                'price' => $job->price
            ]);

            if ($record) {
                return $record;
            }

            throw new GeneralException(__('backend_records.exceptions.create_error'));
        });
    }

    /**
     * @param Record  $record
     * @param array     $data
     *
     * @return Record
     * @throws GeneralException
     * @throws \Exception
     * @throws \Throwable
     */
    public function update(Record $record, array $data): Record
    {
        return DB::transaction(function () use ($record, $data) {

            if ($record->update($data)) {

                return $record;
            }

            throw new GeneralException(__('backend_records.exceptions.update_error'));
        });
    }

    /**
     * @param Record $record
     *
     * @return Job
     * @throws GeneralException
     * @throws \Exception
     * @throws \Throwable
     */
    public function forceDelete(Record $record): Record
    {
        if (is_null($record->deleted_at)) {
            throw new GeneralException(__('backend_records.exceptions.delete_first'));
        }

        return DB::transaction(function () use ($record) {
            if ($record->forceDelete()) {
                return $record;
            }

            throw new GeneralException(__('backend_records.exceptions.delete_error'));
        });
    }

    /**
     * Restore the specified soft deleted resource.
     *
     * @param Record $record
     *
     * @return Record
     * @throws GeneralException
     */
    public function restore(Record $record): Record
    {
        if (is_null($record->deleted_at)) {
            throw new GeneralException(__('backend_records.exceptions.cant_restore'));
        }

        if ($record->restore()) {
            return $record;
        }

        throw new GeneralException(__('backend_records.exceptions.restore_error'));
    }
}
