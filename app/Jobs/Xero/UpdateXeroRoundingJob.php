<?php

namespace App\Jobs\Xero;

use App\Models\Invoice;
use App\Models\XeroToken;
use App\Services\Xero\Modules\XeroAuthentication;
use App\Services\Xero\Modules\XeroInvoiceService;
use App\Services\Xero\Modules\XeroCreditNoteService;
use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;

class UpdateXeroRoundingJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $invoice;
    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct(Invoice $invoice)
    {
        //
        $this->invoice = $invoice;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        //
        $xeroAuthService = new XeroAuthentication;
        $xeroToken = XeroToken::latest()->first();
        // always refresh token per client
        $xeroToken = $xeroAuthService->generateNewAccessToken($xeroToken);

        if ($this->invoice->type == Invoice::REGULAR_INVOICE) {
            // need to check if the invoice is invoice or credit note
            $xeroInvoiceService = new XeroInvoiceService($this->invoice, $xeroToken, $this->invoice->client->company);
            $xeroInvoiceService->normaliseRounding();
        } elseif ($this->invoice->type == Invoice::CREDIT_NOTE) {
             // need to check if the invoice is invoice or credit note
            $xeroInvoiceService = new XeroCreditNoteService($this->invoice, $xeroToken, $this->invoice->client->company);
            $xeroInvoiceService->normaliseRounding();
        }
    }
}
