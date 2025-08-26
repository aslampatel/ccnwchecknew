<?php

namespace App\Console\Commands\Fixes;

use App\Models\Invoice;
use App\Models\XeroToken;
use App\Services\Xero\Modules\XeroAuthentication;
use App\Services\Xero\Modules\XeroInvoiceService;
use Carbon\Carbon;
use Illuminate\Console\Command;

class FixXeroNZLineItems extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'fix:xero:line_items';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Fixes xero line items';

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

        $invoices = Invoice::whereDate('created_at', '>=', Carbon::today()->subMonth()->startOfMonth())
            ->whereDate('created_at', '<=', Carbon::today()->subMonth()->endOfMonth())
            ->whereNotNull('xero_id')
            ->whereHas('client', function ($q) {
                $q->where('company_id', 2); // nz company
            })
            ->get();

        foreach ($invoices as $invoice) {
            try {
                $this->info('invoice id: ' . $invoice->id);
                $xeroService = new XeroInvoiceService($invoice, $xeroToken, $invoice->client->company);
                $res = $xeroService->updateLineItems();

                $this->invoice->payload = json_encode($res->getElements());
                $this->invoice->save();
            } catch (\Exception $e) {
                $this->error($e->getMessage());
            }
            sleep(2);
        }
    }
}
