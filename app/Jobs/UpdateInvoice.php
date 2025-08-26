<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use App\Models\Invoice;

class UpdateInvoice implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;


    protected $xero;
    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($xero)
    {
        //
        $this->xero = $xero;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        //
        $xeroInvoices = $this->xero->load('Accounting\\Invoice')->execute();
        foreach ($xeroInvoices as $xInvoice) {
            if ($xInvoice->status == "PAID") {
                $company_invoice = Invoice::where("xero_id", $xInvoice->InvoiceID)->first();
                $company_invoice->status = "Paid (not_outstanding)";
                $company_invoice->save();
            }
        }
    }
}
