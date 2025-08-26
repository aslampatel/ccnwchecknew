<?php

namespace App\Repositories\Backend;

use App\Exceptions\GeneralException;
use App\Models\Address;
use App\Repositories\BaseRepository;
use DB;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Spatie\Geocoder\Geocoder;

class AddressRepository extends BaseRepository
{

    /**
     * AddressRepository constructor.
     *
     * @param  AddressRepository  $model
     */
    public function __construct(Address $model)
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
     * @return Address
     * @throws \Exception
     * @throws \Throwable
     */
    public function create(array $data): Address
    {
        return DB::transaction(function () use ($data) {

            $address = $this->model->create([
                'address_line_1' => $data['address_line_1'],
                'address_line_2' => $data['address_line_2'] ?? null,
                'suburb' => $data['suburb'],
                'postcode' => $data['postcode'],
                'state' => $data['state'],
                'country_code' => $data['country_code'],
            ]);

            if ($address) {


                $client = new \GuzzleHttp\Client();
                $geocoder = new Geocoder($client);
                $geocoder->setApiKey(config('geocoder.key'));
                try {

                    $latlng = $geocoder->getCoordinatesForAddress(implode(',', $data));
                    $address->lat = $latlng['lat'];
                    $address->lng = $latlng['lng'];
                    $address->save();
                } catch (\Exception $e) {
                    $address->lat = -27.4698;
                    $address->lng = 153.0251;
                    $address->save();
                }
                return $address;
            }

            throw new GeneralException(__('backend_addresses.exceptions.create_error'));
        });
    }

    /**
     * @param Address  $address
     * @param array     $data
     *
     * @return Address
     * @throws GeneralException
     * @throws \Exception
     * @throws \Throwable
     */
    public function update(Address $address, array $data): Address
    {
        return DB::transaction(function () use ($address, $data) {
            if ($address->update($data)) {
                $client = new \GuzzleHttp\Client();

                $geocoder = new Geocoder($client);
                $geocoder->setApiKey(config('geocoder.key'));

                try {
                    $latlng = $geocoder->getCoordinatesForAddress($address->getAddressString());
                    $address->lat = $latlng['lat'];
                    $address->lng = $latlng['lng'];
                    $address->save();
                } catch (\Exception $e) {
                    $address->lat = -27.4698;
                    $address->lng = 153.0251;
                    $address->save();
                }

                return $address;
            }

            throw new GeneralException(__('backend_addresses.exceptions.update_error'));
        });
    }

    /**
     * @param Address $address
     *
     * @return Address
     * @throws GeneralException
     * @throws \Exception
     * @throws \Throwable
     */
    public function forceDelete(Address $address): Address
    {
        if (is_null($address->deleted_at)) {
            throw new GeneralException(__('backend_addresses.exceptions.delete_first'));
        }

        return DB::transaction(function () use ($address) {
            if ($address->forceDelete()) {
                return $address;
            }

            throw new GeneralException(__('backend_addresses.exceptions.delete_error'));
        });
    }

    /**
     * Restore the specified soft deleted resource.
     *
     * @param Address $address
     *
     * @return Address
     * @throws GeneralException
     */
    public function restore(Address $address): Address
    {
        if (is_null($address->deleted_at)) {
            throw new GeneralException(__('backend_addresses.exceptions.cant_restore'));
        }

        if ($address->restore()) {
            return $address;
        }

        throw new GeneralException(__('backend_addresses.exceptions.restore_error'));
    }
}
