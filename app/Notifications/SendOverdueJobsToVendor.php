<?php

namespace App\Notifications;

use App\Models\Company;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;
use Carbon\Carbon;

class SendOverdueJobsToVendor extends Notification
{
    use Queueable;

    protected $records;
    protected $vendor;

    /**
     * Create a new notification instance.
     *
     * @return void
     */
    public function __construct($records, $vendor)
    {
        //
        $this->records = $records;
        $this->vendor = $vendor;
    }

    /**
     * Get the notification's.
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
        $now = Carbon::now();
        $weekStartDate = $now->copy()->subDays(7)->startOfWeek(Carbon::MONDAY)->format('d-m-Y');
        $weekEndDate = $now->copy()->subDays(7)->endOfWeek(Carbon::SUNDAY)->format('d-m-Y');

        if ($this->vendor->address->country_code == 'AU'){
            $replyTo[] = env('OP_MAIL_REPLY_TO_AU');
            $from = env('OP_MAIL_FROM');
        }else{
            $replyTo[] = env('OP_MAIL_REPLY_TO_NZ');
            $from = env('OP_MAIL_FROM_NZ');
        }

        $company = Company::first();

        // return (new MailMessage)
        //     ->from($from)
        //     ->replyTo($replyTo)
        //     ->view('emails.send_overdue_jobs', [
        //         'records' => $this->records,
        //         'weekStartDate' => $weekStartDate,
        //         'weekEndDate' => $weekEndDate,
        //         'company' => $company,
        //     ])
        //     ->subject('Overdue Jobs without Photos');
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
