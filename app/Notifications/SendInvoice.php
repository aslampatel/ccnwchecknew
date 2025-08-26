<?php

namespace App\Notifications;

use App\Models\Invoice;
use App\Services\Invoice\ExcelInvoiceService;
use App\Services\Invoice\InvoiceService;
use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\Facades\Storage;

class SendInvoice extends Notification
{
    use Queueable;

    protected $invoice;

    private $send_pdf;

    private $send_csv;

    /**
     * Create a new notification instance.
     *
     * @return void
     */
    public function __construct(Invoice $invoice, $send_pdf = true, $send_csv = true)
    {
        //
        $this->invoice = $invoice;
        $this->send_pdf = $send_pdf;
        $this->send_csv = $send_csv;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function via($notifiable)
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return \Illuminate\Notifications\Messages\MailMessage
     */
    public function toMail($notifiable)
    {
        $invoiceService = new InvoiceService($this->invoice);

        $this->invoice->sent_at = Carbon::now();
        $this->invoice->save();

        $useCpiEmail = $this->invoice->client->cpiEmail ? true : false;

        $message = (new MailMessage)
            ->view(
                $useCpiEmail ? 'emails.cpi_invoice' : 'emails.send_invoice', // use cpi email template
                [
                    'invoice' => $this->invoice,
                    'total'  => $invoiceService->getTotal(),
                    'company' => $this->invoice->client->company,
                ]
            )
            ->subject('Tax Invoice from Clear Choice Nationwide');

        if ($this->send_pdf) {
            $pdf = $invoiceService->createPdf(true);
            $message->attachData($pdf, "INV_{$this->invoice->id}.pdf", ['mime' => "application/pdf"]);
        }

        if ($this->send_csv) {
            $excelInvoiceService = new ExcelInvoiceService($this->invoice);
            $path = $excelInvoiceService->makeCsv();

            $message->attachData(Storage::disk('excel')->get("INV_{$this->invoice->id}.csv"), "INV_{$this->invoice->id}.csv", ['mime' => 'text/csv']);
        }

        return $message;
    }

    /**
     * Get the array representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function toArray($notifiable)
    {
        return [
            //
        ];
    }
}
