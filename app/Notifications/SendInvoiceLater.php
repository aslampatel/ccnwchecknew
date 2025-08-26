<?php

namespace App\Notifications;

use App\Models\Invoice;
use App\Services\Invoice\ExcelInvoiceService;
use App\Services\Invoice\InvoiceService;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Storage;

class SendInvoiceLater extends Notification
{
    use Queueable;

    protected $invoice;

    /**
     * Create a new notification instance.
     *
     * @return void
     */
    public function __construct(Invoice $invoice)
    {
        //
        $this->invoice = $invoice;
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
        $pdf = $invoiceService->createPdf(true);

        $excelInvoiceService = new ExcelInvoiceService($this->invoice);
        $path = $excelInvoiceService->makeCsv();

        return (new MailMessage)
            ->view('emails.send_invoice_later', [
                'invoice' => $this->invoice,
                'total'  => $invoiceService->getTotal(),
                'company' => $this->invoice->client->company,
            ])
            ->subject('Tax Invoice from Clear Choice Nationwide')
            ->attachData($pdf, "INV_{$this->invoice->id}.pdf", ['mime' => "application/pdf"])
            ->attachData(Storage::disk('excel')->get("INV_{$this->invoice->id}.csv"), "INV_{$this->invoice->id}.csv", ['mime' => 'text/csv']);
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
