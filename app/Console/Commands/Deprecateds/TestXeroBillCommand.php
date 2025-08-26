<?php

namespace App\Console\Commands\Deprecateds;

use App\Jobs\SendXeroVendorBill;
use App\Models\VendorInvoice;
use Carbon\Carbon;
use Illuminate\Console\Command;

class TestXeroBillCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'test:xero:bill';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function handle()
    {
        //
        $invoices = VendorInvoice::whereDate('created_date', '=', Carbon::today()->subMonth()->endOfMonth())->get();
        foreach ($invoices as $invoice) {
            dispatch((new SendXeroVendorBill($invoice->vendor, $invoice))->onConnection('redis')->delay(Carbon::now()->addSeconds(30)));
        }
    }
}
