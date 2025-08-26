<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use App\Models\Company;

class SendProofStore extends Notification
{
    use Queueable;

    protected $record;

    private $to_email;

    private $photos;

    /**
     * Create a new notification instance.
     *
     * @return void
     */
    public function __construct($record,$to_email)
    {
        //
        $this->record   = $record;
        $this->to_email = $to_email;
        $this->photos   = $record->photos;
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
        // print_r($this->record->job->company_id);
        // die;
        // $image_url  = $this->record->img_urls;
        $image_url  = $this->photos;
        $company_id = isset($this->record->job->company_id)?$this->record->job->company_id:1;
        $job_name   = isset($this->record->job->name)?$this->record->job->name:'';
        $job_type   = isset($this->record->job->type)?$this->record->job->type:'';
        //company information by company id
        $company        = Company::where('id',$company_id)->first();
        $from_email     = "operations@ccnw.com.au";
        $replyTo[]      = env('OP_MAIL_REPLY_TO_AU');
        // $from_email = "operations@ccnw.co.nz";
        if($company_id==2){
            $from_email = "operations@ccnw.co.nz";
            $replyTo[]  = env('OP_MAIL_REPLY_TO_NZ');
        }
        return (new MailMessage)
        ->from($from_email, 'Clear Choice Nationwide')
        // ->replyTo($from_email, 'Clear Choice Nationwide')
        ->replyTo($replyTo, 'Clear Choice Nationwide')
        ->view('emails.send_proof_store', // use cpi email template
            [
                'image_url' => $image_url,
                'company'   => $company,
                'job_name'  => $job_name,
                'job_type'  => $job_type,
            ]
        )
        //->to($this->to_email)
        ->subject($job_name.'- Proof of service');
                    // ->line('The introduction to the notification.')
                    // ->action('Notification Action', url('/'))
                    // ->line('Thank you for using our application!');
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
