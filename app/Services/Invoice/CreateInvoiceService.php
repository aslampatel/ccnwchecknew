<?php

namespace App\Services\Invoice;

use App\Jobs\CreateInvoice;
use App\Models\Client;
use App\Models\Entity;
use App\Models\Invoice;
use Illuminate\Support\Collection;
use Log;
 
class CreateInvoiceService
{
    public function __construct()
    {
    }

    public function createEntityInvoices(Collection $entities, Client $client, $startDate, $endDate)
    {
        foreach ($entities as $entity) {
            $invoice = Invoice::where('client_id', $client->id)->where('entity_id', $entity->id)->whereDate('created_date', $startDate)->first();
            if (!isset($invoice)) {
                $dispatched_job = (new CreateInvoice($client, $entity, $startDate, $endDate)); //->onConnection('redis');
                dispatch($dispatched_job);
            }
        }
    }


    public function createClientInvoices(Client $client, $startDate, $endDate)
    {
        $invoice = Invoice::where('client_id', $client->id)->whereDate('created_date', $startDate)->first();

        if (!isset($invoice)) {
            $dispatched_job = (new CreateInvoice($client, null, $startDate, $endDate)); //->onConnection('redis');
            dispatch($dispatched_job);
        }
    }
}
