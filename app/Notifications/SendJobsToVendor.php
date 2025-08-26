<?php

namespace App\Notifications;

use App\Models\Company;
use App\Models\Invoice;
use App\Services\Invoice\ExcelInvoiceService;
use App\Services\Invoice\InvoiceService;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Storage;

class SendJobsToVendor extends Notification
{
    use Queueable;

    protected $jobs;

    /**
     * Create a new notification instance.
     *
     * @return void
     */
    public function __construct($jobs)
    {
        //
        $this->jobs = $jobs;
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
        $company = Company::first();
        // return (new MailMessage)
        //     ->from(env('OP_MAIL_FROM'))
        //     ->view('emails.send_jobs_vendor', [
        //         'jobs' => $this->jobs,
        //         'company' => $company,
        //     ])
        //     ->subject('Assigned or Unassined Jobs');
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
