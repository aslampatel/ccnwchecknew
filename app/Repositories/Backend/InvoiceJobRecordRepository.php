<?php

namespace App\Repositories\Backend;

use App\Exceptions\GeneralException;
use App\Jobs\UpdateXeroJob;
use App\Jobs\Xero\UpdateXeroCreditNoteJob;
use App\Models\InvoiceJobRecord;
use App\Models\Invoice;
use App\Repositories\BaseRepository;
use App\Services\Xero\Modules\Util\UpdateXeroService;
use DB;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class InvoiceJobRecordRepository extends BaseRepository
{

    /**
     * InvoiceJobRecordRepository constructor.
     *
     * @param  InvoiceJobRecordRepository  $model
     */
    public function __construct(InvoiceJobRecord $model)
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
     * @param Invoice   $invoice
     *
     * @return InvoiceJobRecord
     * @throws \Exception
     * @throws \Throwable
     */
    public function create(array $data, $invoice): InvoiceJobRecord
    {
        return DB::transaction(function () use ($data, $invoice) {

            $invoiceJobRecord = $this->model->create([
                'completed_at' => $data['completed_at'],
                'notes' => $data['notes'] ?? null,
                'subtotal' => $data['subtotal'],
                'tax' => $data['tax'],
                'total' => $data['total'],
                'invoice_id' => $invoice->id,
            ]);

            if ($invoiceJobRecord) {
                // update to xero
                $updateXeroService = new UpdateXeroService($invoice);
                $updateXeroService->dispatchUpdate(true);

                return $invoiceJobRecord;
            }

            throw new GeneralException(__('backend_invoice_job_records.exceptions.create_error'));
        });
    }

    /**
     * @param InvoiceJobRecord    $invoiceJobRecord
     * @param array     $data
     *
     * @return InvoiceJobRecord
     * @throws GeneralException
     * @throws \Exception
     * @throws \Throwable
     */
    public function update(InvoiceJobRecord $invoiceJobRecord, array $data): InvoiceJobRecord
    {
        return DB::transaction(function () use ($invoiceJobRecord, $data) {
            if ($invoiceJobRecord->update($data)) {

                return $invoiceJobRecord;
            }

            throw new GeneralException(__('backend_invoice_job_records.exceptions.update_error'));
        });
    }


    /**
     * @param InvoiceJobRecord    $invoiceJobRecord
     * @param array     $data
     *
     * @return InvoiceJobRecord
     * @throws GeneralException
     * @throws \Exception
     * @throws \Throwable
     */
    public function updateWithXero(InvoiceJobRecord $invoiceJobRecord, array $data, $invoice): InvoiceJobRecord
    {
        return DB::transaction(function () use ($invoiceJobRecord, $data, $invoice) {
            if ($invoiceJobRecord->update($data)) {
                // invoice is uploaded with xero

                $updateXeroService = new UpdateXeroService($invoice);
                $updateXeroService->dispatchUpdate(true);

                return $invoiceJobRecord;
            }

            throw new GeneralException(__('backend_invoice_job_records.exceptions.update_error'));
        });
    }

    /**
     * @param invoiceJobRecord $invoiceJobRecord
     *
     * @return InvoiceJobRecord
     * @throws GeneralException
     * @throws \Exception
     * @throws \Throwable
     */
    public function deleteWithXero(InvoiceJobRecord $invoiceJobRecord, $invoice): invoiceJobRecord
    {
        return DB::transaction(function () use ($invoiceJobRecord, $invoice) {
            if ($invoiceJobRecord->delete()) {

                $updateXeroService = new UpdateXeroService($invoice);
                $updateXeroService->dispatchUpdate(true);

                return $invoiceJobRecord;
            }

            throw new GeneralException(__('backend_invoice_job_records.exceptions.delete_error'));
        });
    }


    /**
     * @param invoiceJobRecord $invoiceJobRecord
     *
     * @return InvoiceJobRecord
     * @throws GeneralException
     * @throws \Exception
     * @throws \Throwable
     */
    public function forceDelete(InvoiceJobRecord $invoiceJobRecord): invoiceJobRecord
    {
        if (is_null($invoiceJobRecord->deleted_at)) {
            throw new GeneralException(__('backend_invoice_job_records.exceptions.delete_first'));
        }

        return DB::transaction(function () use ($invoiceJobRecord) {
            if ($invoiceJobRecord->forceDelete()) {
                return $invoiceJobRecord;
            }

            throw new GeneralException(__('backend_invoice_job_records.exceptions.delete_error'));
        });
    }

    /**
     * Restore the specified soft deleted resource.
     *
     * @param InvoiceJobRecord $invoiceJobRecord
     *
     * @return InvoiceJobRecord
     * @throws GeneralException
     */
    public function restore(InvoiceJobRecord $invoiceJobRecord): InvoiceJobRecord
    {
        if (is_null($invoiceJobRecord->deleted_at)) {
            throw new GeneralException(__('backend_invoice_job_records.exceptions.cant_restore'));
        }

        if ($invoiceJobRecord->restore()) {
            return $invoiceJobRecord;
        }

        throw new GeneralException(__('backend_invoice_job_records.exceptions.restore_error'));
    }
}
