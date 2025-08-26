<?php

namespace App\Services\Invoice;

use App\Jobs\CreateInvoice;
use App\Models\Client;
use App\Models\Invoice;
use PDF;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;
use Spatie\Browsershot\Browsershot;

class InvoiceService
{
    protected $invoice;


    public function __construct(Invoice $invoice)
    {
        $this->invoice = $invoice;
    }


    public function createPdf(bool $outputBinary = false): string
    {
        $this->invoice->load(['client.address', 'invoiceJobRecords.record']);
        $image = isset($this->invoice->client->company) ? base64_encode(Storage::disk('s3')->get($this->invoice->client->company->logo_filepath)) : null;

        $tax = $this->invoice->client->company->tax / 100;
        if ($this->invoice->custom == true) {
            $pdf = Browsershot::html(view('admin.invoices.custom_print', [
                'tax' => $tax,
                'invoice' => $this->invoice,
                'invoice_service' => $this,
                'image' => $image
            ]))
                ->noSandbox()
                ->waitUntilNetworkIdle()
                ->setDelay(100)
                ->showBackground()
                ->margins(20, 0, 20, 0)
                ->pdf();
        } else {

            $pdf = Browsershot::html(view('admin.invoices.print', [
                'tax' => $tax,
                'invoice' => $this->invoice,
                'invoice_service' => $this,
                'image' => $image
            ]))
                ->noSandbox()
                ->waitUntilNetworkIdle()
                ->setDelay(100)
                ->showBackground()
                ->margins(20, 0, 20, 0)
                ->pdf();
        }

        if ($outputBinary == false) {
            $timestamp = (Carbon::now())->timestamp;
            $path = "pdfs/{$this->invoice->id}/Tax_Invoice_{$this->invoice->id}_{$timestamp}.pdf";

            Storage::disk('s3')->put($path, $pdf);

            return $path;
        }
        return $pdf;
    }

    public function getTotal()
    {
        $records = $this->invoice->invoiceJobRecords()->get();
        $subtotals = 0;
        $taxes = 0;
        $rate =  $this->invoice->client->company->tax / 100;
        foreach ($records as $record) {
            $subtotals += $record->subtotal;
            $taxes += $record->subtotal * $rate;
        }
        return $subtotals + $taxes;
    }

    public function invoiceDestination()
    {
        return $this->invoice->entity ? $this->invoice->entity : $this->invoice->client;
    }
}
