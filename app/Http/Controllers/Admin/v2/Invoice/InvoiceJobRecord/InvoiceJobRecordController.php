<?php

namespace App\Http\Controllers\Admin\v2\Invoice\InvoiceJobRecord;

use App\Http\Controllers\Controller;
use App\Http\Requests\v2\InvoiceJobRecord\StoreInvoiceJobRecordRequest;
use App\Http\Requests\v2\InvoiceJobRecord\UpdateInvoiceJobRecordRequest;
use App\Models\Invoice;
use App\Models\InvoiceJobRecord;
use App\Repositories\Backend\InvoiceJobRecordRepository;
use Illuminate\Http\Request;

class InvoiceJobRecordController extends Controller
{
    private $invoiceJobRecordRepository;


    public function __construct(InvoiceJobRecordRepository $invoiceJobRecordRepository)
    {
        $this->invoiceJobRecordRepository = $invoiceJobRecordRepository;
    }


    public function store(StoreInvoiceJobRecordRequest $request, $invoice)
    {
        $invoice = Invoice::withTrashed()->findOrFail($invoice);

        $invoiceJobRecord = $this->invoiceJobRecordRepository->create($request->only(
            'completed_at',
            'notes',
            'subtotal',
            'tax',
            'total'
        ), $invoice);

        return response()->json($invoiceJobRecord, 201);
    }

    public function update(UpdateInvoiceJobRecordRequest $request, $invoice, InvoiceJobRecord $invoiceJobRecord)
    {
        $invoice = Invoice::withTrashed()->findOrFail($invoice);

        $invoiceJobRecord = $this->invoiceJobRecordRepository->updateWithXero($invoiceJobRecord, $request->only(
            'notes',
            'completed_at',
            'tax',
            'total',
            'subtotal'
        ), $invoice);

        return response()->json($invoiceJobRecord, 201);
    }

    public function destroy(Request $request, $invoice, InvoiceJobRecord $invoiceJobRecord)
    {
        $invoice = Invoice::withTrashed()->findOrFail($invoice);

        $invoiceJobRecord = $this->invoiceJobRecordRepository->deleteWithXero($invoiceJobRecord, $invoice);

        return response()->json($invoiceJobRecord, 201);
    }
}
