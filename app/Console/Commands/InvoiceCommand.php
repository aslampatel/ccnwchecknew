<?php


namespace App\Console\Commands;

use Illuminate\Console\Command;
use Carbon\Carbon;
use App\Models\Client;
use App\Services\Invoice\CreateInvoiceService;
use Log;

class InvoiceCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'create:invoice';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create Invoice';


    protected $startDate;

    protected $endDate;

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
        //============= use when same month end  create in invoices ================
        //$this->startDate = Carbon::now()->subMonth()->addMonth()->startOfMonth()->toDateString();
        //$this->endDate   = Carbon::now()->subMonth()->addMonth()->endOfMonth()->toDateString();

        //========= use when create invoice previous month =======================
        $this->startDate = Carbon::now()->subMonth()->startOfMonth()->toDateString();
        $this->endDate   = Carbon::now()->subMonth()->endOfMonth()->toDateString();
        //$this->startDate = "2021-08-01";
        //$this->endDate = "2021-08-31";
        
    }

    public function handle()
    {
        $clients = Client::where('auto_invoice', true)
        //->whereIn('id', ['2'])        
        ->get();
        //Date from and to
        // $this->info("Start Date: {$this->startDate}");
        // $this->info("End Date: {$this->endDate}");
        
        foreach ($clients as $client) {
            
            $this->info("Running for client {$client->id}");
            $this->info("company {$client->company->id}");
            //if($client->id > 114){
            
                $createInvoiceService = new CreateInvoiceService;
                // need to decide if it needs to create invoice for entity;
                $seperateInvoiceEntities = $client->entities()->where('has_seperate_invoice', true)->get();
                \Log::debug("CLIENT123");


                if ($seperateInvoiceEntities->isNotEmpty()) {
                    \Log::debug("NOT EMPTY");
                    $createInvoiceService->createEntityInvoices($seperateInvoiceEntities, $client, $this->startDate, $this->endDate);
                }

                if ($client->has_seperate_invoice) {
                    \Log::debug("ENTITY");
                    // for case if client is using has 
                    $entities = $client->entities()->whereNotIn('id', $seperateInvoiceEntities->pluck('id'))->get();
                    $createInvoiceService->createEntityInvoices($entities, $client, $this->startDate, $this->endDate);
                } else {
                    \Log::debug("CLIENT");
                    $createInvoiceService->createClientInvoices($client, $this->startDate, $this->endDate);
                }

                sleep(1);
            //}
            
        }
    }
}
