<?php

namespace App\Jobs;

use App\Models\Invoice;
use App\Models\XeroToken;
use App\Services\Xero\Modules\XeroAuthentication;
use App\Services\Xero\Modules\XeroCreditNoteService;
use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;

class ChangeXeroCreditNoteStatus implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    private $invoice;
    private $event;
    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct(Invoice $invoice, $event)
    {
        //
        $this->invoice = $invoice;
        $this->event = $event;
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

        $xeroCreditNoteService = new XeroCreditNoteService($this->invoice, $xeroToken, $this->invoice->client->company);
        if ($this->event == Invoice::XERO_DELETED) $xeroCreditNoteService->voidInvoice();
    }
}
