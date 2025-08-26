<?php

namespace App\Repositories\Backend;

use App\Exceptions\GeneralException;
use App\Jobs\ChangeXeroCreditNoteStatus;
use App\Jobs\ChangeXeroInvoiceStatus;
use App\Jobs\SendXeroCreditNoteJob;
use App\Jobs\SendXeroInvoiceJob;
use App\Jobs\UpdateXeroJob;
use App\Jobs\Xero\UpdateXeroCreditNoteJob;
use App\Models\Client;
use App\Models\Entity;
use App\Models\Invoice;
use App\Models\InvoiceJobRecord;
use App\Repositories\BaseRepository;
use App\Services\Xero\Modules\Util\UpdateXeroService;
use Carbon\Carbon;
use DB;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class InvoiceRepository extends BaseRepository
{

    /**
     * InvoiceRepository constructor.
     *
     * @param  InvoiceRepository  $model
     */
    public function __construct(Invoice $model)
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
     * @param Client    $client
     * @param Entity    $entity
     *
     * @return Invoice
     * @throws \Exception
     * @throws \Throwable
     */
    public function create(array $data, Client $client, Entity $entity = null): Invoice
    {
        return DB::transaction(function () use ($data, $client, $entity) {

            $invoice = $this->model->create([
                'created_date' => $data['created_date'] ?? Carbon::now()->toDateString(),
                'due_date' => $data['due_date'],
                'currency' => $client->company->currency,
                'client_id' => $client->id,
                'entity_id' => $entity->id ?? null,
                'custom' => $data['custom'] ?? false,
                'type' => $data['type'] ?? 1,
                'status' => $data['status'],
                'reference' => $data['reference'] ?? null,
            ]);

            if ($invoice) {
                foreach ($data['records'] as $inputRecord) {
                    if (!isset($inputRecord['completed_at'])) $inputRecord['completed_at'] = Carbon::now()->toDateString();
                    $subtotal = $inputRecord['subtotal'];
                    $tax      = $inputRecord['tax'];
                    $total    = $inputRecord['total'];

                    InvoiceJobRecord::create([
                        'invoice_id' => $invoice->id,
                        'job_id' => $inputRecord['job_id'] ?? null,
                        'completed_at' => $inputRecord['completed_at'],
                        'notes' => $inputRecord['notes'],
                        'subtotal' => $subtotal,
                        'tax' => $tax,
                        'total' => $total
                    ]);
                }

                if ($invoice->type == Invoice::REGULAR_INVOICE) {
                    dispatch((new SendXeroInvoiceJob($invoice))->onConnection('redis'));
                } else if ($invoice->type == Invoice::CREDIT_NOTE) {
                    dispatch((new SendXeroCreditNoteJob($invoice))->onConnection('redis'));
                }

                return $invoice;
            }

            throw new GeneralException(__('backend_invoices.exceptions.create_error'));
        });
    }

    /**
     * @param Invoice  $invoice
     * @param array     $data
     *
     * @return Invoice
     * @throws GeneralException
     * @throws \Exception
     * @throws \Throwable
     */
    public function update(Invoice $invoice, array $data): Invoice
    {
        return DB::transaction(function () use ($invoice, $data) {
            if ($invoice->update($data)) {

                $updateXeroService = new UpdateXeroService($invoice);
                $updateXeroService->dispatchUpdate(false);

                return $invoice;
            }

            throw new GeneralException(__('backend_invoices.exceptions.update_error'));
        });
    }

    /**
     * @param Invoice $invoice
     *
     * @return Invoice
     * @throws GeneralException
     * @throws \Exception
     * @throws \Throwable
     */
    public function forceDelete(Invoice $invoice): Invoice
    {
        if (is_null($invoice->deleted_at)) {
            throw new GeneralException(__('backend_invoices.exceptions.delete_first'));
        }

        return DB::transaction(function () use ($invoice) {
            if ($invoice->forceDelete()) {
                return $invoice;
            }

            throw new GeneralException(__('backend_invoices.exceptions.delete_error'));
        });
    }

    /**
     * @param Invoice $invoice
     *
     * @return Invoice
     * @throws GeneralException
     * @throws \Exception
     * @throws \Throwable
     */
    public function deleteWithXero(Invoice $invoice): Invoice
    {
        return DB::transaction(function () use ($invoice) {

            // void xero invoice
            $updateXeroService = new UpdateXeroService($invoice);
            $updateXeroService->dispatchDelete();

            if ($invoice->delete()) {
                return $invoice;
            }

            throw new GeneralException(__('backend_invoices.exceptions.delete_error'));
        });
    }

    /**
     * Restore the specified soft deleted resource.
     *
     * @param Invoice $invoice
     *
     * @return Invoice
     * @throws GeneralException
     */
    public function restore(Invoice $invoice): Invoice
    {
        if (is_null($invoice->deleted_at)) {
            throw new GeneralException(__('backend_invoices.exceptions.cant_restore'));
        }

        if ($invoice->restore()) {
            return $invoice;
        }

        throw new GeneralException(__('backend_invoices.exceptions.restore_error'));
    }
}
