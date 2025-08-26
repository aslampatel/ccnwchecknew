<?php

namespace App\Jobs\Xero;

use App\Models\Invoice;
use App\Models\XeroToken;
use App\Services\Xero\Modules\XeroAuthentication;
use App\Services\Xero\Modules\XeroCreditNoteService;
use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;

class UpdateXeroCreditNoteLineItems implements ShouldQueue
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

        $xeroCreditNoteService = new XeroCreditNoteService($this->invoice, $xeroToken, $this->invoice->client->company);
        $xeroCreditNoteService->updateLineItems();
    }
}
