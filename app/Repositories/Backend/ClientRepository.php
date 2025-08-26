<?php

namespace App\Repositories\Backend;

use App\Exceptions\GeneralException;
use App\Models\Address;
use App\Models\Client;
use App\Repositories\BaseRepository;
use DB;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class ClientRepository extends BaseRepository
{

    /**
     * ClientRepository constructor.
     *
     * @param  ClientRepository  $model
     */
    public function __construct(Client $model)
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
     * @param Address   $address
     *
     * @return Client
     * @throws \Exception
     * @throws \Throwable
     */
    public function create(array $data, Address $address): Client
    {
        return DB::transaction(function () use ($data, $address) {

            $client = $this->model->create([
                'name' => $data['name'],
                'slug' => null,
                'abn' => $data['abn'] ?? null,
                'is_active' => $data['is_active'] ?? true,
                'address_id' => $address->id,
                'acc_email' => $data['acc_email'],
                'invoice_terms' => $data['invoice_terms'] ?? 15,
                'pos' => $data['pos'] ?? 0,
                'auto_invoice' => $data['auto_invoice'] ?? true,
                'aworka_slug' => $data['aworka_slug'] ?? null,
                'xero_contact_id' => null,
                'has_seperate_invoice' => $data['has_seperate_invoice'] ?? false,
                'company_id' => auth()->user()->companyChoice->company_id,
                'send_pdf' => $data['send_pdf'] ?? true,
                'send_csv' => $data['send_csv'] ?? true,
            ]);

            if ($client) {
                return $client;
            }

            throw new GeneralException(__('backend_clients.exceptions.create_error'));
        });
    }

    /**
     * @param Client    $client
     * @param array     $data
     *
     * @return Client
     * @throws GeneralException
     * @throws \Exception
     * @throws \Throwable
     */
    public function update(Client $client, array $data): Client
    {
        return DB::transaction(function () use ($client, $data) {
            if ($client->update($data)) {

                return $client;
            }

            throw new GeneralException(__('backend_clients.exceptions.update_error'));
        });
    }

    /**
     * @param client $client
     *
     * @return Client
     * @throws GeneralException
     * @throws \Exception
     * @throws \Throwable
     */
    public function forceDelete(Client $client): client
    {
        if (is_null($client->deleted_at)) {
            throw new GeneralException(__('backend_clients.exceptions.delete_first'));
        }

        return DB::transaction(function () use ($client) {
            if ($client->forceDelete()) {
                return $client;
            }

            throw new GeneralException(__('backend_clients.exceptions.delete_error'));
        });
    }

    /**
     * Restore the specified soft deleted resource.
     *
     * @param Client $client
     *
     * @return Client
     * @throws GeneralException
     */
    public function restore(Client $client): Client
    {
        if (is_null($client->deleted_at)) {
            throw new GeneralException(__('backend_clients.exceptions.cant_restore'));
        }

        if ($client->restore()) {
            return $client;
        }

        throw new GeneralException(__('backend_clients.exceptions.restore_error'));
    }
}
