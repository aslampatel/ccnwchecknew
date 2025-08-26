<?php

namespace App\Repositories\Backend;

use App\Exceptions\GeneralException;
use App\Models\Company;
use App\Models\User;
use App\Models\Subcontractor;
use App\Models\Vendor;
use App\Repositories\BaseRepository;
use DB;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class SubcontractorRepository extends BaseRepository
{

    /**
     * SubcontractorRepository constructor.
     *
     * @param  SubcontractorRepository  $model
     */
    public function __construct(Subcontractor $model)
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
     * @param Vendor    $vendor
     *
     * @return Subcontractor
     * @throws \Exception
     * @throws \Throwable
     */
    public function create(array $data, Vendor $vendor): Subcontractor
    {
        return DB::transaction(function () use ($data, $vendor) {

            $subcontractor = $this->model->create([
                'vendor_id' => $vendor->id,
                'user_id' => $data['user_id'],
                'is_active' => $data['is_active'] ?? true,
            ]);

            if ($subcontractor) {
                return $subcontractor;
            }

            throw new GeneralException(__('backend_subcontractors.exceptions.create_error'));
        });
    }

    /**
     * @param Subcontractor  $subcontractor
     * @param array     $data
     *
     * @return Subcontractor
     * @throws GeneralException
     * @throws \Exception
     * @throws \Throwable
     */
    public function update(Subcontractor $subcontractor, array $data): Subcontractor
    {
        return DB::transaction(function () use ($subcontractor, $data) {

            if ($subcontractor->update($data)) {
                return $subcontractor;
            }

            throw new GeneralException(__('backend_subcontractors.exceptions.update_error'));
        });
    }

    /**
     * @param Subcontractor $subcontractor
     *
     * @return Job
     * @throws GeneralException
     * @throws \Exception
     * @throws \Throwable
     */
    public function forceDelete(Subcontractor $subcontractor): Subcontractor
    {
        if (is_null($subcontractor->deleted_at)) {
            throw new GeneralException(__('backend_subcontractors.exceptions.delete_first'));
        }

        return DB::transaction(function () use ($subcontractor) {
            if ($subcontractor->forceDelete()) {
                return $subcontractor;
            }

            throw new GeneralException(__('backend_subcontractors.exceptions.delete_error'));
        });
    }

    /**
     * Restore the specified soft deleted resource.
     *
     * @param Subcontractor $subcontractor
     *
     * @return Subcontractor
     * @throws GeneralException
     */
    public function restore(Subcontractor $subcontractor): Subcontractor
    {
        if (is_null($subcontractor->deleted_at)) {
            throw new GeneralException(__('backend_subcontractors.exceptions.cant_restore'));
        }

        if ($subcontractor->restore()) {
            return $subcontractor;
        }

        throw new GeneralException(__('backend_subcontractors.exceptions.restore_error'));
    }
}
