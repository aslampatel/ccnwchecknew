<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Client;
use App\Models\Invoice;
use App\Models\InvoiceJobRecord;
use Carbon\Carbon;
use App\Http\Services\CurrencyService;
use App\Jobs\SendXeroCreditNoteJob;
use App\Jobs\SendXeroInvoiceJob;
use App\Models\Company;
use App\Models\Entity;
use App\Repositories\Backend\InvoiceRepository;
use App\Services\Invoice\InvoiceIndexQueryService;
use App\Services\Invoice\InvoiceService;
use PDF;
use Illuminate\Support\Facades\Storage;

class InvoiceController extends Controller
{
    /**
     * Store an instance of the currency service
     *
     * @var App\Http\Services\CurrencyService
     */
    private $currencyService;

    /**
     * Store an instance of the currency service
     *
     * @var App\Repositories\Backend\InvoiceRepository
     */
    private $invoiceRepository;

    /**
     * Create a new controller instance
     *
     * @return void
     */
    public function __construct(CurrencyService $currencyService, InvoiceRepository $invoiceRepository)
    {
        // Check that the user is authorised, active, and has selected a company
        $this->middleware('auth');
        $this->currencyService = $currencyService;
        $this->invoiceRepository = $invoiceRepository;
    }
    /**
     * Show all of the specified resource in storage.
     *
     * @return view
     */
    public function index(Request $request)
    {
        $input = $request->all();
        $monthArray = array();

        // Making monthly array for invoiceSearchDate form data.
        $curMonth = $startDate = Carbon::now()->subMonths(12)->startOfMonth();
        $endDate = Carbon::now()->startOfMonth();
        while ($curMonth < $endDate) {
            $monthData = new \stdClass;
            $monthData->date = $curMonth->copy()->toDateString();
            $monthData->month = $curMonth->copy()->format('F');
            array_push($monthArray, $monthData);
            $curMonth = $curMonth->addMonth();
        }

        $monthArray = array_reverse($monthArray);

        // 2 dif views based on param month_date is set or not.
        if (!isset($input['month_date'])) {

            $datas = array();

            // Setting Start and end dates base on param.
            isset($input['start_date']) ? $curMonth = $startDate = Carbon::parse($input['start_date'])->startOfMonth() : $curMonth = $startDate = Carbon::now()->subMonths(6)->startOfMonth(); // take the first 6 as default
            isset($input['end_date']) ? $endDate = Carbon::parse($input['end_date'])->addMonth()->startOfMonth() : $endDate = Carbon::now()->addMonth()->startOfMonth();

            while ($curMonth < $endDate) {

                $service = new InvoiceIndexQueryService(auth()->user()->hasRole('client-admin') ? auth()->user()->clientUser->client_id : null);
                $data = $service->get($curMonth);

                array_push($datas, $data);

                $curMonth = $curMonth->addMonth();
            }

            $datas = array_reverse($datas);

            return view('admin.invoices.index', compact('monthArray', 'datas'));
        } else {
            
            /**
             * @deprecated this flow in order to make a move to v2
             */

            // // Setting Start and end dates base on param.
            // $startDate = Carbon::parse($input['month_date'])->startOfMonth();
            // $endDate = Carbon::parse($input['month_date'])->endOfMonth();

            // if (isset($clientId)) {
            //     $invoices = Invoice::withTrashed()
            //         ->where('created_date', '>=', $startDate)
            //         ->where('created_date', '<=', $endDate)
            //         ->where('client_id', $clientId)
            //         ->whereHas('client', function ($q) {
            //             $q->where('company_id', auth()->user()->companyChoice->company_id);
            //         })
            //         ->get();
            // } else {
            //     $invoices = Invoice::withTrashed()->where('created_date', '>=', $startDate)
            //         ->where('created_date', '<=', $endDate)->whereHas('client', function ($q) {
            //             $q->where('company_id', auth()->user()->companyChoice->company_id);
            //         })
            //         ->get();
            // }

            // foreach ($invoices as $invoice) {
            //     $invoice->client;
            //     $invoice->invoiceJobRecords;
            //     $invoice->total = 0;

            //     $invoice->no_jobs = $invoice->invoiceJobRecords->count();
            //     foreach ($invoice->invoiceJobRecords as $invoiceJobRecord) $invoice->total += $invoiceJobRecord->total;
            // }

            // foreach ($invoices as $invoice) {
            //     $data = new \stdClass;
            //     $data->id = $invoice->id;
            //     $data->name = $invoice->entity ? $invoice->entity->name : $invoice->client->name; // if entity not set
            //     $data->deleted_at = $invoice->deleted_at;
            //     $data->no_jobs = $invoice->no_jobs;
            //     $data->total = $invoice->total;
            //     $data->status = $invoice->status;
            //     array_push($datas, $data);
            // }

            return view('admin.invoices.monthly_index');
        }
    }



    /**
     * Show the specified resource in storage.
     *
     * @return view
     */
    public function show(Request $request, $invoice)
    {
        $invoice = Invoice::withTrashed()
            ->whereNull('is_trashed')
            ->whereNull('deleted_at')
            ->findOrFail($invoice);


        // Auth protection
        if (auth()->user()->hasRole('client-admin')) {
            if (auth()->user()->clientUser->client_id != $invoice->client_id) return redirect()->back()->withErrors(['You do not have access to this invoice.']);
        }

        $invoice->load(['client.address', 'invoiceJobRecords.job.address', 'invoiceJobRecords.record']);
        
        $invoiceJobRecords = $invoice->invoiceJobRecords->map(function ($jobsRecord) {
            if(isset($jobsRecord->record)){
                $jobsRecord->record->latest_taken_at = $jobsRecord->record->getLatestTakenAtAttribute();
            }
            return $jobsRecord;
        });
        
        if ($invoice->custom == true) return view('admin.invoices.custom_show', compact('invoice', 'invoiceJobRecords'));

        return view('admin.invoices.show', compact('invoice', 'invoiceJobRecords'));
    }
    /**
     * Show the specified resource in storage.
     *
     * @return view
     */
    public function create()
    {
        $company = Company::find(auth()->user()->companyChoice->company_id);
        $clients = Client::where('company_id', $company->id)->get();

        return view('admin.invoices.create', compact('clients', 'currencies', 'company'));
    }
    /**
     * Show the specified resource in storage.
     *
     * @return view
     */
    public function store(Request $request)
    {
        $inputInvoice = $request->only('type', 'due_date', 'client_id', 'entity_id', 'reference');

        $client = Client::findOrFail($inputInvoice['client_id']);

        $entity = null;

        if (!empty($inputInvoice['entity_id'])) $entity = Entity::findOrFail($inputInvoice['entity_id']);

        $invoice = $this->invoiceRepository->create([
            'status' => $inputInvoice['type'] == Invoice::REGULAR_INVOICE  ? 'Custom Invoice' : 'Credit Note',
            'custom' => true,
            'due_date' => $inputInvoice['due_date'],
            'type' => $inputInvoice['type'],
            'records' => $request->get('records'),
            'reference' => $inputInvoice['reference'],
        ], $client, $entity ?? null);

        return $invoice->load('invoiceJobRecords');
    }

    /**
     * Show the specified resource in storage.
     *
     * @return view
     */
    public function pos(Request $request, $invoice)
    {
        $invoice = Invoice::withTrashed()->findOrFail($invoice);
        $input = $request->all();

        // Auth protection
        if (auth()->user()->hasRole('client-admin')) {
            if (auth()->user()->clientUser->client_id != $invoice->client_id) return redirect()->back()->withErrors(['You do not have access to this invoice.']);
        }

        $invoice->load(['client.address', 'invoiceJobRecords.record']);

        //return $invoice;

        if (isset($input['type'])) return view('admin.invoices.pos', compact('invoice'));

        $pdf = PDF::loadView('admin.invoices.pos', compact('invoice'));
        return $pdf->download('pos.pdf');
    }

    /**
     * Show the specified resource in storage.
     *
     * @return view
     */
    public function print(Request $request, $invoice)
    {
        $invoice = Invoice::withTrashed()->findOrFail($invoice);
        $input = $request->all();

        // Auth protection
        if (auth()->user()->hasRole('client-admin')) {
            if (auth()->user()->clientUser->client_id != $invoice->client_id) return redirect()->back()->withErrors(['You do not have access to this invoice.']);
        }

        $invoice->load(['client.address', 'invoiceJobRecords.record']);

        $image = isset($invoice->client->company) ? base64_encode(Storage::disk('s3')->get($invoice->client->company->logo_filepath)) : null;

        $invoiceService = new InvoiceService($invoice);

        $tax = $invoice->client->company->tax / 100;
        if ($invoice->custom == true) {
            if (isset($input['type'])) {
                return view('admin.invoices.custom_print', [
                    'tax' => $tax,
                    'invoice' => $invoice,
                    'invoice_service' => $invoiceService,
                    'image' => $image,
                ]);
            }
            $pdf = $invoiceService->createPdf();
        } else {
            if (isset($input['type'])) {
                return view('admin.invoices.print', [
                    'tax' => $tax,
                    'invoice' => $invoice,
                    'invoice_service' => $invoiceService,
                    'image' => $image,
                ]);
            }

            $pdf = $invoiceService->createPdf();
        }

        return response(Storage::disk('s3')->get($pdf), 200,   [
            'Content-Type'        => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="' . "INV_{$invoice->id}.pdf" . '"',
        ]);
    }
}
