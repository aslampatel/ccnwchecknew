<?php

namespace App\Console\Commands\Invoices;

use App\Jobs\SendXeroInvoiceJob;
use App\Models\Invoice;
use Carbon\Carbon;
use Illuminate\Console\Command;
use DB;

class SendInvoiceToXero extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'send:invoices:xero';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send all invoices to xero';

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
       /* \Log::Debug(Carbon::today()->subMonth()->endOfMonth()->format('Y-m-d'));exit;
       $invoices = Invoice::whereDate('created_date', '=', '2021-08-04')
            //->where('custom', false)            
            ->whereNull('deleted_at')  
            ->whereNotIn('id', [138363, 138362])
            ->where('xero_id', null )
            ->orderby('id', 'desc')                                     
            ->get();*/
            // $this->info("start date:".Carbon::today()->subMonth()->startOfMonth()->format('Y-m-d'));
            // $this->info("start date:".Carbon::today()->subMonth()->endOfMonth()->format('Y-m-d'));
            // DB::enableQueryLog();

            //$invoices = Invoice::whereDate('created_date', '=', Carbon::today()->subMonth()->endOfMonth()->format('Y-m-d'))
            $invoices = Invoice::
            // where('id','151941')
             whereDate('created_date', '>=', Carbon::today()->subMonth()->startOfMonth()->format('Y-m-d'))
            ->whereDate('created_date', '<=', Carbon::today()->subMonth()->endOfMonth()->format('Y-m-d'))
            ->where('xero_id', null)
            // ->where('id','149207')
            // ->whereIn('id',array('149218','149219'))
            ->whereNull('deleted_at')
            ->orderby('id', 'asc')
            // ->orderby('id', 'desc')
            ->get();
            $i = 1;
    //    dd($invoices);
    //  dd(DB::getQueryLog());

    //    \Log::debug(var_dump(count($invoices)));
    //    die;
        foreach ($invoices as $invoice) {
            
            \Log::debug($i);
            // send to client
            $this->info('Invoice id - '.$i.' : ' . $invoice->id);
            $xeroJob = (new SendXeroInvoiceJob($invoice));
            // $xeroJob = (new SendXeroInvoiceJob($invoice))->delay(Carbon::now()->addSeconds(30))->onConnection('redis');
            dispatch($xeroJob);
            $i++;
            // die;
        }
    }
}
