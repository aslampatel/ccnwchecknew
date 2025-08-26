<?php

namespace App\Jobs;

use App\Models\ChargeRateValue;
use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use App\Models\Vendor;
use App\Models\VendorInvoice;
use Carbon\Carbon;

class CreateVendorInvoice implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $vendor;

    protected $startDate;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct(Vendor $vendor, string $startDate)
    {
        //
        $this->vendor = $vendor;
        $this->startDate = $startDate;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $chargeRate = ChargeRateValue::where('vendor_id', $this->vendor->id)
            ->where('date', $this->startDate)
            ->latest()
            ->first();
        
       

        // root vendor invoice
        $invoice = VendorInvoice::updateOrCreate([
            'vendor_id' => $this->vendor->id,
            'created_date' => (new Carbon($this->startDate))->endOfMonth()->toDateString(),
            'due_date' => Carbon::now()->startOfMonth()->addDay(15)->toDateString(),
            'currency' => $this->vendor->company->currency,
            'charge_rate_value_id' => $chargeRate ? $chargeRate->id : null
        ]);
       // echo $chargeRate;
        // dispatch to redis;
        // die;
        // print_r($invoice);
        // die;
        if ($this->vendor->xero_contact_id && $chargeRate) {
            // only if the vendor has xero contact id
            // and has a chargeratevalue
            if($invoice->xero_id =="" || $invoice->xero_id ==NULL){
                print_r('send'.$this->vendor->id);
                dispatch((new SendXeroVendorBill($this->vendor, $invoice))->onConnection('redis')->delay(Carbon::now()->addMinute()));
                 //dispatch((new SendXeroVendorBill($this->vendor, $invoice)));
            }
            else{
                print_r('alredy id:'.$invoice->xero_id);
            }
           
        }
    }
}
