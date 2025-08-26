<?php

namespace App\Services\Invoice;

use App\Models\Client;
use App\Models\Entity;
use App\Models\Record;

class RecordService
{
    public function __construct()
    {
    }

    public function getInvoicableRecordsFromEntity(Entity $entity, $start, $end)
    {
        $records = Record::whereIn('status', ['complete', 'uploaded'])
            // ->whereDate('date_complete', '>=', $start)
            // ->whereDate('date_complete', '<=', $end)
            ->whereDate('due_date', '>=', $start)
            ->whereDate('due_date', '<=', $end)
            ->whereHas('job', function ($query) use ($entity) {
                // $query->where('status', 'active') // purge all jobs that are not active, need to remove ths for june
                $query->whereHas('entity', function ($q) use ($entity) {
                    $q->where('id', $entity->id);
                });
            })
            ->with('job.entity')
            ->get();

        return $records;
    }


    public function getInvoicableRecordsFromClient(Client $client, $start, $end)
    {
        $records = Record::whereIn('status', ['complete', 'uploaded'])
            // ->whereDate('date_complete', '>=', $start)
            // ->whereDate('date_complete', '<=', $end)
            ->whereDate('due_date', '>=', $start)
            ->whereDate('due_date', '<=', $end)
            ->whereHas('job', function ($query) use ($client) {
                // $query->where('status', 'active') // purge all jobs that are not active, need to remove this on june (charge client for work done)
                $query->whereHas('entity.client', function ($q) use ($client) {
                    $q->where('id', $client->id);
                });
            })
            ->with('job.entity.client')
            ->get();

        return $records;
    }
}
