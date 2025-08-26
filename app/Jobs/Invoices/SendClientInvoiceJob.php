<?php

namespace App\Jobs\Invoices;

use App\Models\Invoice;
use App\Models\User;
use App\Notifications\SendInvoice;
use App\Services\Invoice\Email\TriggerEmailService;
use Exception;
use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;

class SendClientInvoiceJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $invoice;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct(Invoice $invoice)
    {
        //
        $this->invoice = $invoice;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        //
        $emailService = new TriggerEmailService($this->invoice, $this->invoice->client->send_pdf, $this->invoice->client->send_csv);
        if ($this->invoice->entity) {
            $emailService->sendToEntity();
        } elseif ($this->invoice->client) {
            $emailService->sendToClient();
        }
    }
}
