<?php

namespace App\Console\Commands;

use App\Models\Invoice;
use App\Models\XeroToken;
use App\Services\Xero\Modules\XeroAuthentication;
use App\Services\Xero\Modules\XeroInvoiceService;
use Carbon\Carbon;
use Illuminate\Console\Command;

class UpdateXeroDueDates extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'update:xero:due_dates';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Update Xero Due Dates';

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

        $xeroAuthService = new XeroAuthentication;
        $xeroToken = XeroToken::latest()->first();
        // always refresh token per client
        $xeroToken = $xeroAuthService->generateNewAccessToken($xeroToken);

        $invoices = Invoice::where('custom', false)
            ->whereNull('fixed_due')
            ->whereNotNull('xero_id')
            ->whereDate('created_date', Carbon::today()->subMonth()->endOfMonth()->format('Y-m-d'))
            ->get();

        foreach ($invoices as $invoice) {
            try {
                $this->info('invoice id: ' . $invoice->id);
                $xeroService = new XeroInvoiceService($invoice, $xeroToken, $invoice->client->company);
                $res = $xeroService->updateDueDate($invoice->due_date);

                // flag it
                $invoice->fixed_due = true;
                $invoice->save();
            } catch (\Exception $e) {
                $this->error($e->getMessage());
            }
            sleep(2);
        }
    }
}
