<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use App\Models\Client;
use App\Models\Entity;
use App\Models\Invoice;
use Carbon\Carbon;
use App\Models\InvoiceJobRecord;
use App\Services\Invoice\RecordService;
use Log;

class CreateInvoice implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $client;

    protected $entity;

    protected $startDate;

    protected $endDate;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct(Client $client, Entity $entity = null, string $startDate, string $endDate)
    {
        //
        $this->client = $client;
        $this->entity = $entity;
        $this->startDate = $startDate;
        $this->endDate = $endDate; 
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $recordService = new RecordService;

        if ($this->client->has_seperate_invoice || ($this->entity && $this->entity->has_seperate_invoice)) {
            $records =  $recordService->getInvoicableRecordsFromEntity($this->entity, $this->startDate, $this->endDate);
        } else {
            $records =  $recordService->getInvoicableRecordsFromClient($this->client, $this->startDate, $this->endDate);
        }

        if ($records->isNotEmpty()) {

            $invoice = Invoice::create([
                'client_id' => $this->client->id,
                //'created_date' => '2021-08-31',
                // 'created_date' => Carbon::today()->subMonth()->addMonth()->endOfMonth(),
                'created_date' => Carbon::today()->subMonth()->endOfMonth(),
                // 'due_date' => Carbon::today()->subMonth()->addMonth()->endOfMonth()
                'due_date' => Carbon::today()->subMonth()->endOfMonth()
                    ->addDay()
                    ->startOfMonth()
                    ->addDays($this->client->invoice_terms ?? 15)
                    ->toDateString(), // next month on +terms day
                'currency' => $this->client->company->currency,
                'entity_id' => $this->entity ? $this->entity->id : null,
            ]);


            foreach ($records as $record) {
                if ($record->job->entity->client->id === $this->client->id) {
                    $rate =  $this->client->company->tax / 100;
                    $tax =  ($record->price) * $rate;
                    InvoiceJobRecord::create([
                        'record_id' => $record->id,
                        'job_id' => $record->job->id,
                        'invoice_id' => $invoice->id,
                        'completed_at' => $record->date_complete,
                        'notes' => $record->notes . ' ' . $record->issues,
                        'subtotal' => $record->price,
                        'tax' => round($tax, 2),
                        'total' => round($record->price + $tax, 2),
                    ]);
                }
            }

           /* // disconnect from xero for now
            $xeroJob = (new SendXeroInvoiceJob($invoice))->delay(Carbon::now()->addSeconds(30))->onConnection('redis');
            dispatch($xeroJob);*/
        }
    }
}
