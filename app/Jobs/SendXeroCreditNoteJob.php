<?php

namespace App\Jobs;

use App\Models\Invoice;
use App\Models\XeroToken;
use App\Services\Xero\Modules\XeroAuthentication;
use App\Services\Xero\Modules\XeroContactService;
use App\Services\Xero\Modules\XeroCreditNoteService;
use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;

class SendXeroCreditNoteJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    private $invoice;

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

        // check contact first
        if ($this->invoice->entity) {
            // use entity case
            if (!$this->invoice->entity->xero_contact_id) {
                $xeroContactService = new XeroContactService($this->invoice->client, $this->invoice->entity, $xeroToken, $this->invoice->client->company);
                $xeroContactService->createContact();
            }
        } else {
            if (!$this->invoice->client->xero_contact_id) {
                $xeroContactService = new XeroContactService($this->invoice->client, null, $xeroToken, $this->invoice->client->company);
                $xeroContactService->createContact();
            }
        }

        // create invoice now
        $xeroInvoiceService = new XeroCreditNoteService($this->invoice, $xeroToken, $this->invoice->client->company);
        $xeroInvoiceService->sendInvoice();
    }
}
