<?php

namespace App\Console\Commands;

use App\Models\Client;
use App\Services\Invoice\CreateInvoiceService;
use Carbon\Carbon;
use Illuminate\Console\Command;

class MakeClientInvoice extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'remake:invoice:client {ids}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Remake Invoice for clients';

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

        $this->startDate = Carbon::now()->subMonth()->startOfMonth()->toDateString();
        $this->endDate = Carbon::now()->subMonth()->endOfMonth()->toDateString();
    }

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function handle()
    {
        //
        $clients = Client::whereIn('id', collect(explode(',', $this->argument('ids'))))->get();
        foreach ($clients as $client) {


            $this->info("Running for client {$client->id}");
            $this->info("company {$client->company->id}");

            $createInvoiceService = new CreateInvoiceService;
            $createInvoiceService->createClientInvoices($client, $this->startDate, $this->endDate);
            sleep(1);
        }
    }
}
