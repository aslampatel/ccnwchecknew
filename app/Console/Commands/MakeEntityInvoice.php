<?php

namespace App\Console\Commands;

use App\Models\Entity;
use App\Services\Invoice\CreateInvoiceService;
use Carbon\Carbon;
use Illuminate\Console\Command;

class MakeEntityInvoice extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'remake:invoice:entity {ids}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Remake invoice for entity';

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

        // $clients = Client::whereIn('id',->get();
        $entities = Entity::whereIn('id', collect(explode(',', $this->argument('ids'))))->get();

        foreach ($entities as $entity) {

            $this->info("Running for entity {$entity->id}");
            $this->info("company {$entity->client->company->id}");

            $createInvoiceService = new CreateInvoiceService;
            $createInvoiceService->createEntityInvoices(collect([$entity]), $entity->client, $this->startDate, $this->endDate);

            sleep(1);
        }
    }
}
