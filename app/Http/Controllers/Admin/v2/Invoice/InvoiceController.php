<?php

namespace App\Http\Controllers\Admin\v2\Invoice;

use App\Http\Controllers\Controller;
use App\Http\Requests\v2\Invoice\ManageInvoiceRequest;
use App\Http\Requests\v2\Invoice\UpdateInvoiceRequest;
use App\Jobs\ChangeXeroCreditNoteStatus;
use App\Jobs\ChangeXeroInvoiceStatus;
use App\Models\Invoice;
use App\Models\User;
use App\Notifications\SendInvoice;
use App\Repositories\Backend\InvoiceRepository;
use App\Services\Invoice\Email\TriggerEmailService;
use App\Services\Invoice\ExcelInvoiceService;
use App\Services\Invoice\InvoiceService;
use Carbon\Carbon;
use DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Yajra\DataTables\DataTables;

class InvoiceController extends Controller
{
    private const VOIDED = 'voided';
    private const UNVOIDED = 'unvoided';
    private const ALL = 'all';

    private $invoiceRepository;

    public function __construct(InvoiceRepository $invoiceRepository)
    {
        // Check that the user is authorised, active, and has selected a company
        $this->invoiceRepository = $invoiceRepository;
    }


    public function index(ManageInvoiceRequest $request, $monthDate, $status = self::ALL)
    {
        $startMonth =  Carbon::parse($monthDate)->startOfMonth();
        $endMonth =  Carbon::parse($monthDate)->endOfMonth();

        if ($status == self::VOIDED) {
            $invoices = Invoice::withTrashed()
                ->whereNotNull('deleted_at');
        } else if ($status == self::ALL) {
            $invoices = Invoice::withTrashed();
        } else {
            $invoices = Invoice::whereNull('deleted_at');
        }

        $invoices = $invoices->whereDate('created_date', '>=', $startMonth)
            ->whereDate('created_date', '<', $endMonth)
            ->whereHas('client', function ($q) {
                $q->where('company_id', auth()->user()->companyChoice->company_id);
            })->with([
                'invoiceJobRecords',
                'client.company',
                'entity'
            ])
            ->withCount([
                'invoiceJobRecords',
            ])->withCount(['invoiceJobRecords as invoice_job_records_price' => function ($q) {
                $q->select(DB::raw('SUM(subtotal) as sub_total_invoice'));
            }])
            ->whereNull('is_trashed')
            ->whereNull('deleted_at');

        return DataTables::of($invoices)
            ->toJson();
    }


    /**
     * bulk invoice send
     */
    public function store(ManageInvoiceRequest $request)
    {
        $invoices = Invoice::withTrashed()
            ->whereIn('id', $request->get('invoice_ids', []))
            ->get();

        $send_pdf = $request->send_pdf ?? false;
        $send_csv = $request->send_csv ?? false;

        foreach ($invoices as $invoice) {
            $emailService = new TriggerEmailService($invoice, $send_pdf, $send_csv);
            if ($invoice->entity) {
                // entity invoice
                $emailService->sendToEntity();
            } elseif ($invoice->client) {
                $emailService->sendToClient();
            }
        }

        return response()->json(['status' => 'ok'], 201);
    }


    public function show(Request $request, Invoice $invoice)
    {
        $invoice->load(['client.address', 'invoiceJobRecords.record']);

        $image = isset($invoice->client->company) ? base64_encode(Storage::disk('s3')->get($invoice->client->company->logo_filepath)) : null;

        $pdf = (new InvoiceService($invoice))->createPdf();

        return response(Storage::disk('s3')->get($pdf), 200,   [
            'Content-Type'        => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="' . "INV_{$invoice->id}.pdf" . '"',
        ]);
    }


    public function update(UpdateInvoiceRequest $request, $invoice)
    {
        $invoice = Invoice::withTrashed()->findOrFail($invoice);

        $invoice = $this->invoiceRepository->update($invoice,  $request->only('reference'));

        return response()->json($invoice, 201);
    }


    /**
     * Download CSV controller for invoice
     */
    public function downloadCsv(Request $request, $invoice)
    {
        $invoice = Invoice::withTrashed()->findOrFail($invoice);

        $this->middleware('auth');

        $invoice->load(['client.address', 'invoiceJobRecords.record.job']);

        $csv = (new ExcelInvoiceService($invoice))->makeCsv();

        return response()->download(storage_path("excel/invoices/INV_{$invoice->id}.csv"));
    }


    public function destroy(ManageInvoiceRequest $request, Invoice $invoice)
    {
        $invoice = $this->invoiceRepository->deleteWithXero($invoice);

        return response()->json($invoice, 201);
    }


    public function forceDelete(ManageInvoiceRequest $request, $invoice)
    {
        $invoice = Invoice::withTrashed()->findOrFail($invoice);

        // force delete if custom invoice only
        if ($invoice->custom) {
            $invoice->is_trashed = Carbon::now();
            $invoice->save();
        }

        return response()->json($invoice, 201);
    }


    public function restore(ManageInvoiceRequest $request, $invoice)
    {
        $invoice = Invoice::withTrashed()->findOrFail($invoice);
        $invoice = $this->invoiceRepository->restore($invoice);

        return response()->json($invoice, 201);
    }
}
