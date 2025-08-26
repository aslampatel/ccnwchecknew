<?php

namespace App\Notifications;

use App\Models\Vendor;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Storage;

class SendVendorSchedule extends Notification
{
    use Queueable;

    private $vendor;
    private $filename;

    /**
     * Create a new notification instance.
     *
     * @return void
     */
    public function __construct(Vendor $vendor, string $filename)
    {
        //
        $this->vendor = $vendor;
        $this->filename = $filename;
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
        // $mailMessage = (new MailMessage)
        //     ->from(env('OP_MAIL_FROM'))
        //     ->subject('Your schedule for this month')
        //     ->line('Please see attached your job schedule for this month');

        // $mailMessage->attachData(Storage::disk('vendor_schedules')->get($this->filename), $this->filename, ['mime' => 'text/csv']);

        // return $mailMessage;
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
