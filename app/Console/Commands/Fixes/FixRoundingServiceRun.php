<?php

namespace App\Console\Commands\Fixes;

use App\Jobs\Xero\UpdateXeroRoundingJob;
use App\Models\Invoice;
use Carbon\Carbon;
use Illuminate\Console\Command;

class FixRoundingServiceRun extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'fix:rounding_service:run';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Fix rounding service run';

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

        $invoices = Invoice::whereDate('created_at', Carbon::today())
            ->whereNotNull('xero_id')
            ->get();

        foreach ($invoices as $invoice) {
            $this->info('p invoice id: ' . $invoice->id);
            $xeroPayload = json_decode($invoice->payload, true);
            if (empty($xeroPayload)) continue;

            $xeroPayload = $xeroPayload[0];
            if ($xeroPayload['Status'] == 'DRAFT') {
                $this->info('invoice id: ' . $invoice->id);
                dispatch(new UpdateXeroRoundingJob($invoice));
            }
        }
    }
}
