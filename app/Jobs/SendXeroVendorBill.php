<?php

namespace App\Jobs;

use App\Models\Vendor;
use App\Models\VendorInvoice;
use App\Models\XeroToken;
use App\Services\VendorInvoice\SubmitBill;
use App\Services\Xero\Modules\XeroAuthentication;
use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;

class SendXeroVendorBill implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $vendor;

    protected $vendorInvoice;
    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct(Vendor $vendor, VendorInvoice $vendorInvoice)
    {
        //
        $this->vendor = $vendor;
        $this->vendorInvoice = $vendorInvoice;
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

        
        $submitBillService = new SubmitBill($this->vendor, $this->vendorInvoice, $xeroToken, $this->vendor->company);
        $submitBillService->createBill();
    }
}
