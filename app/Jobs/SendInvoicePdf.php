<?php

namespace App\Jobs;

use App\Models\Invoice;
use App\Notifications\SendInvoice;
use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Support\Facades\Notification;

class SendInvoicePdf implements ShouldQueue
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
        if ($this->invoice->entity) {
            // send email to entity for entity invoice;
            $emails = explode(',', trim($this->invoice->entity->email));
            Notification::send($emails, new SendInvoice($this->invoice));
        } elseif ($this->invoice->client) {
            $emails = explode(',', trim($this->invoice->client->acc_email));
            Notification::send($emails, new SendInvoice($this->invoice));
        }
    }
}
