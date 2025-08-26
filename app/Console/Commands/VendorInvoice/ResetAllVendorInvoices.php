<?php

namespace App\Console\Commands\VendorInvoice;

use App\Models\VendorInvoice;
use Carbon\Carbon;
use Illuminate\Console\Command;

class ResetAllVendorInvoices extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'vendor:invoices:reset';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = '[Tools] reset all vendor invoices';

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
        // reset all vendor bill
        $latestVendorInvoices = VendorInvoice::whereDate('created_date', '=', Carbon::today()->subMonth()->endOfMonth()->format('Y-m-d'))->get();
        foreach ($latestVendorInvoices as $vendorInvoice) {
            // remove all vendor invoice job records
            $vendorInvoice->vendorInvoiceJobRecords()->delete();
            $vendorInvoice->delete();
        }
    }
}
