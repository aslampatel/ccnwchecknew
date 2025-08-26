<?php

namespace App\Jobs;

use App\Models\Company;
use App\Models\Invoice;
use App\Models\XeroToken;
use App\Services\Invoice\CreateInvoiceService;
use App\Services\Xero\Modules\JobHandler\CreateXeroInvoiceHandler;
use App\Services\Xero\Modules\XeroAuthentication;
use App\Services\Xero\Modules\XeroContactService;
use App\Services\Xero\Modules\XeroInvoiceService;
use Calcinai\OAuth2\Client\Provider\Xero;
use DrawMyAttention\XeroLaravel\Facades\XeroInvoice;
use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;

class SendXeroInvoiceJob implements ShouldQueue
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
       // $this->info('XERO TOKEN:' . $xeroToken);
       // echo "come";
        //var_dump($xeroToken);
        $jobHandler = new CreateXeroInvoiceHandler($this->invoice, $xeroToken);
        if (!$this->invoice->xero_id) {
            $jobHandler->createXeroInvoice();
        } else {
            $jobHandler->updateXeroInvoiceRounding();
        }
    }
}
