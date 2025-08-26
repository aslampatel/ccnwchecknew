<?php

namespace App\Console\Commands\Invoices;

use App\Jobs\InvoiceLaterJob;
use App\Models\Invoice;
use App\Models\User;
use App\Notifications\SendInvoiceLater;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Notification;

class SendInvoiceLaterEmailCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'send:invoices:later';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send Invoices to clients with later template';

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
            ->where('custom', false)
            ->whereNull('deleted_at')
            ->get();

        foreach ($invoices as $invoice) {
            // send to client
            $this->info($invoice->client->acc_email);

            dispatch((new InvoiceLaterJob($invoice))->onConnection('redis'));
        }
    }
}
