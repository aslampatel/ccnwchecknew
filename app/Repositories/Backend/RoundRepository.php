<?php

namespace App\Repositories\Backend;

use App\Exceptions\GeneralException;
use App\Jobs\RegenerateDueDate;
use App\Models\Job;
use App\Models\Round;
use App\Repositories\BaseRepository;
use DB;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class RoundRepository extends BaseRepository
{

    /**
     * RoundRepository constructor.
     *
     * @param  RoundRepository  $model
     */
    public function __construct(Round $model)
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
     * @return Round
     * @throws \Exception
     * @throws \Throwable
     */
    public function create(array $data): Round
    {
        return DB::transaction(function () use ($data) {

            $round = $this->model->create([
                'company_id' => auth()->user()->companyChoice->company_id,
                'address_id' => $data['address_id'],
                'vendor_id' => $data['vendor_id'] ?? null,
                'name' => $data['name'],
                'status' => !empty($data['vendor_id']) ? 'active' : 'new',
                'vendor_sort_id' => $data['vendor_sort_id'] ?? null,
                'subcontractor_id' => $data['subcontractor_id'] ?? null,
                'subcontractor_share' => $data['subcontractor_share'] ?? null,
                'subcontractor_sort_id' => $data['subcontractor_sort_id'] ?? null,
                'aworka_slug' => $data['aworka_slug'] ?? null,
                'day' => $data['day'] ?? null,
            ]);

            if ($round) {
                return $round;
            }

            throw new GeneralException(__('backend_rounds.exceptions.create_error'));
        });
    }

    /**
     * @param Round  $round
     * @param array     $data
     *
     * @return Round
     * @throws GeneralException
     * @throws \Exception
     * @throws \Throwable
     */
    public function update(Round $round, array $data): Round
    {
        return DB::transaction(function () use ($round, $data) {
            $oldDay  = $round->day;
            
            // reset the subcontractor option if round has been reassigned to different vendor
            if (isset($data['vendor_id']) && $round->vendor_id != $data['vendor_id']) {
                $data['subcontractor_id'] = null;
                $data['subcontractor_sort_id'] = null;
                $data['subcontractor_share'] = null;
            }
            
            if ($round->update($data)) {

                // regenerate due date if day changes
                if ($oldDay != $round->day) dispatch((new RegenerateDueDate($round)));

                return $round;
            }

            throw new GeneralException(__('backend_rounds.exceptions.update_error'));
        });
    }

    /**
     * @param Round $round
     *
     * @return Job
     * @throws GeneralException
     * @throws \Exception
     * @throws \Throwable
     */
    public function forceDelete(Round $round): Round
    {
        if (is_null($round->deleted_at)) {
            throw new GeneralException(__('backend_rounds.exceptions.delete_first'));
        }

        return DB::transaction(function () use ($round) {
            if ($round->forceDelete()) {
                return $round;
            }

            throw new GeneralException(__('backend_rounds.exceptions.delete_error'));
        });
    }

    /**
     * Restore the specified soft deleted resource.
     *
     * @param Round $round
     *
     * @return Round
     * @throws GeneralException
     */
    public function restore(Round $round): Round
    {
        if (is_null($round->deleted_at)) {
            throw new GeneralException(__('backend_rounds.exceptions.cant_restore'));
        }

        if ($round->restore()) {
            return $round;
        }

        throw new GeneralException(__('backend_rounds.exceptions.restore_error'));
    }
}
