<?php

namespace App\Repositories\Backend;

use App\Exceptions\GeneralException;
use App\Models\Company;
use App\Models\CompanyUser;
use App\Models\Role;
use App\Models\User;
use App\Models\Vendor;
use App\Repositories\BaseRepository;
use Carbon\Carbon;
use DB;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class VendorRepository extends BaseRepository
{

    protected $addressRepository;
    /**
     * VendorRepository constructor.
     *
     * @param  Vendor  $model
     * @param  AddressRepository  $addressRepository
     */
    public function __construct(Vendor $model, AddressRepository $addressRepository)
    {
        $this->model = $model;
        $this->addressRepository = $addressRepository;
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
     * @param Company   $company
     *
     * @return Vendor
     * @throws \Exception
     * @throws \Throwable
     */
    public function create(array $data, Company $company): Vendor
    {
        return DB::transaction(function () use ($data, $company) {

            $user = User::create($data['user']);

            // Attach the vendor role to this user
            $user->roles()->sync(Role::where('name', Role::VENDOR)->first()->id);

            $address = $this->addressRepository->create($data['address']);

            $vendor = $this->model->create([
                'company_id' => $company->id,
                'user_id' => $user->id,
                'address_id' => $address->id,
                'is_active' => $data['is_active'] ?? true,
                'gst' => $data['gst'] ?? true,
                'rate' => isset($data['rate']) ? $data['rate'] : 95,
                'rate_plus' => $data['rate_plus'] ?? 0,
                'abn' => $data['abn'] ?? null,
                'auto_accept' => $data['auto_accept'] ?? true,
                'business_name' => $data['business_name'] ?? null,
                'vendor_name' => $data['vendor_name'] ?? "{$user->first_name} {$user->last_name}",
                'fixed_rate' => $data['fixed_rate'] ?? false,
                'use_fixed_rate' => $data['use_fixed_rate'] ?? false,
                'xero_contact_id' => $data['xero_contact_id'] ?? null,
                'is_using_app' => $data['is_using_app'] ?? false,
                'tax_rate' => $data['tax_rate'] ?? $company->tax,
            ]);

            if ($vendor) {

                $user->is_active = true; // set active
                $user->save();

                CompanyUser::create(['user_id' => $user->id, 'company_id' => auth()->user()->companyChoice->company_id]);

                return $vendor;
            }

            throw new GeneralException(__('backend_vendors.exceptions.create_error'));
        });
    }


    /**
     * @param array     $data
     * @param Company   $company
     *
     * @return Vendor
     * @throws \Exception
     * @throws \Throwable
     */
    public function createForUser(array $data, Company $company, User $user): Vendor
    {
        return DB::transaction(function () use ($data, $company, $user) {

            $address = $this->addressRepository->create($data['address']);
            $vendor = $this->model->create([
                'company_id' => $company->id,
                'user_id' => $user->id,
                'address_id' => $address->id,
                'is_active' => $data['is_active'] ?? true,
                'gst' => $data['gst'] ?? true,
                'rate' => isset($data['rate']) ? $data['rate'] : 95,
                'rate_plus' => $data['rate_plus'] ?? 0,
                'abn' => $data['abn'] ?? null,
                'auto_accept' => $data['auto_accept'] ?? true,
                'business_name' => $data['business_name'] ?? null,
                'vendor_name' => $data['vendor_name'] ?? "{$user->first_name} {$user->last_name}",
                'fixed_rate' => $data['fixed_rate'] ?? false,
                'use_fixed_rate' => $data['use_fixed_rate'] ?? false,
                'xero_contact_id' => $data['xero_contact_id'] ?? null,
                'tax_rate' => $data['tax_rate'] ?? $company->tax,
            ]);

            if ($vendor) {
                return $vendor;
            }

            throw new GeneralException(__('backend_vendors.exceptions.create_error'));
        });
    }


    /**
     * @param Vendor  $vendor
     * @param array     $data
     *
     * @return Vendor
     * @throws GeneralException
     * @throws \Exception
     * @throws \Throwable
     */
    public function update(Vendor $vendor, array $data): Vendor
    {
        return DB::transaction(function () use ($vendor, $data) {

            if (is_null($data['rate_plus'])) {
                $data['rate_plus'] = 0;
            }

            if ($vendor->update($data)) {

                $vendor->jobs()->update(['auto_complete' => !$vendor->is_using_app]);

                // support of for the rate plus
                $vendor->chargeRates()->whereDate('start_date', Carbon::today()->startOfMonth())->update(['rate_plus' => $vendor->rate_plus ?? 0]);

                return $vendor;
            }

            throw new GeneralException(__('backend_vendors.exceptions.update_error'));
        });
    }


    /**
     * @param Vendor $vendor
     *
     * @return Job
     * @throws GeneralException
     * @throws \Exception
     * @throws \Throwable
     */
    public function forceDelete(Vendor $vendor): Vendor
    {
        if (is_null($vendor->deleted_at)) {
            throw new GeneralException(__('backend_vendors.exceptions.delete_first'));
        }

        return DB::transaction(function () use ($vendor) {
            if ($vendor->forceDelete()) {
                return $vendor;
            }

            throw new GeneralException(__('backend_vendors.exceptions.delete_error'));
        });
    }


    /**
     * Restore the specified soft deleted resource.
     *
     * @param Vendor $vendor
     *
     * @return Vendor
     * @throws GeneralException
     */
    public function restore(Vendor $vendor): Vendor
    {
        if (is_null($vendor->deleted_at)) {
            throw new GeneralException(__('backend_vendors.exceptions.cant_restore'));
        }

        if ($vendor->restore()) {
            return $vendor;
        }

        throw new GeneralException(__('backend_vendors.exceptions.restore_error'));
    }
}
