<?php

namespace App\Console\Commands\Invoices;

use App\Jobs\ChangeXeroInvoiceStatus;
use App\Models\Invoice;
use Carbon\Carbon;
use Illuminate\Console\Command;

class RemoveAllInvoices extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'remove:all:invoices';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Remove all invoices';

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
        $invoices = Invoice::whereDate('created_date', '=', Carbon::today()->subMonth()->endOfMonth()->format('Y-m-d'))
            ->where('is_xero_voided', false)
            ->where('custom', false)
            ->get();

        foreach ($invoices as $invoice) {
            // void in xero
            try {
                if ($invoice->xero_id && !$invoice->is_xero_voided) {
                    dispatch((new ChangeXeroInvoiceStatus($invoice, Invoice::XERO_DELETED)));
                }
                $invoice->delete();
            } catch (\Exception $e) {

                $this->info($e->getMessage());
            }
        }
    }
}
