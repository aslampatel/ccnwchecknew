<?php

namespace App\Repositories\Backend;

use App\Exceptions\GeneralException;
use App\Models\VendorQueue;
use App\Repositories\BaseRepository;
use DB;

class VendorQueueRepository extends BaseRepository
{

    /**
     * VendorQueueRepository constructor.
     *
     * @param  VendorQueue  $model
     */
    public function __construct(VendorQueue $model)
    {
        $this->model = $model;
    }

    /**
     * @param array     $data
     *
     * @return 
     * @throws \Exception
     * @throws \Throwable
     */
    public function create(array $data)
    {
        return $this->model->create([
            'current_vendor_id' => $data['current_vendor_id'],
            'new_vendor_id' => $data['new_vendor_id'],
            'apply_from' => $data['apply_from']
        ]);
    }
}
