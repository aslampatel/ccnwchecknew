<?php

namespace App\Console\Commands;

use App\Jobs\Invoices\SendClientInvoiceJob;
use App\Models\Invoice;
use App\Models\User;
use App\Notifications\SendInvoice;
use Carbon\Carbon;
use DB;
use Illuminate\Console\Command;

class SendInvoiceCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'invoice:send';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Bulk sending invoices to client';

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
        /*$invoices = Invoice::whereDate('created_date', '>=', Carbon::today()->startOfMonth())
            ->whereDate('created_date', '<=', Carbon::today()->endOfMonth())
            ->has('invoiceJobRecords') // only sends to customer for invoices with line items
            ->withCount(['invoiceJobRecords as invoice_job_records_total' => function ($q) {
                $q->select(DB::raw('SUM(total) as invoice_job_records_total'));
            }])
            ->get();*/

            $StartMonth    = Carbon::today()->subMonth()->startOfMonth();
            $EndMonth      = Carbon::today()->subMonth()->endOfMonth();
            //=====
            // $startMonth    = Carbon::today()->startOfMonth();
            // $EndMonth      = Carbon::today()->endOfMonth();

            // $this->info('start month : ' .Carbon::today()->startOfMonth());
            // $this->info('end month : ' . Carbon::today()->endOfMonth());
            // exit();
            $invoices = Invoice::whereDate('created_date', '>=',$StartMonth)
            ->whereDate('created_date', '<=',$EndMonth)
        //    ->whereIn('id', [149327,149370,149425])
        //   ->where('id','149245')
            ->whereNull('sent_at')
            ->has('invoiceJobRecords') // only sends to customer for invoices with line items
            ->withCount(['invoiceJobRecords as invoice_job_records_total' => function ($q) {
                $q->select(DB::raw('SUM(total) as invoice_job_records_total'));
            }])
            // ->limit(200)
            ->get();
        // $invoices = Invoice::where('id','124474')
        //     ->has('invoiceJobRecords') // only sends to customer for invoices with line items
        //     ->withCount(['invoiceJobRecords as invoice_job_records_total' => function ($q) {
        //         $q->select(DB::raw('SUM(total) as invoice_job_records_total'));
        //     }])
        //     ->limit(200)
        //     ->get();
       

        foreach ($invoices as $invoice) {
            if ($invoice->invoice_job_records_total_count != 0) {
                // send to client
                
                $this->info($invoice->id);
                $this->info($invoice->client->acc_email);
                // dispatch((new SendClientInvoiceJob($invoice)));
                // dispatch((new SendClientInvoiceJob($invoice))->delay(Carbon::now()->addSeconds(30))->onConnection('redis'));
                dispatch((new SendClientInvoiceJob($invoice))->delay(Carbon::now()->addSeconds(15))->onConnection('redis'));
            }
        }
    }
}
