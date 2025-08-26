<?php

namespace App\Listeners;

use App\Events\ActivatedJobNotify;
use App\Events\CancelledJobNotify;
use App\Events\JobFrequencyUpdatedNotify;
use App\Events\PausedJobNotify;
use App\Models\Notification;
use App\Models\User;

class SendNotificationOnJobChange
{
    /**
     * Create the event listener.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    public function onPaused(PausedJobNotify $event)
    {
        if (env('APP_ENV') == 'production') {
            $notification = Notification::create(
                [
                    'recipient_id' => $event->job->vendor->user->id,
                    'message' => "Paused - {$event->job->name}. Due to job changes your charge rate may change.",
                    'notification_type_id' => 6,
                    'ref_id' => $event->job->id
                ]
            );
            $notification->notify();
        }
    }


    public function onCancelled(CancelledJobNotify $event)
    {
        if (env('APP_ENV') == 'production') {
            $notification = Notification::create(
                [
                    'recipient_id' => $event->job->vendor->user->id,
                    'message' => "Cancelled - {$event->job->name}. Due to job changes your charge rate may change.",
                    'notification_type_id' => 6,
                    'ref_id' => $event->job->id
                ]
            );
            $notification->notify();
        }
    }


    public function onActivated(ActivatedJobNotify $event)
    {
        if (env('APP_ENV') == 'production') {
            $notification = Notification::create(
                [
                    'recipient_id' => $event->job->vendor->user->id,
                    'message' => "Activated - {$event->job->name}. Due to job changes your charge rate may change.",
                    'notification_type_id' => 6,
                    'ref_id' => $event->job->id
                ]
            );
            $notification->notify();
        }
    }


    public function onFrequencyUpdated(JobFrequencyUpdatedNotify $event)
    {
        // test user  User::find(203)->id
        if (env('APP_ENV') == 'production') {
            $notification = Notification::create(
                [
                    'recipient_id' => $event->job->vendor->user->id,
                    'message' => "Job Schedule Updated - {$event->job->name}.",
                    'notification_type_id' => 6,
                    'ref_id' => $event->job->id
                ]
            );
            $notification->notify();
        }
    }


    public function subscribe($events)
    {
        $events->listen(
            PausedJobNotify::class,
            'App\Listeners\SendNotificationOnJobChange@onPaused'
        );

        $events->listen(
            CancelledJobNotify::class,
            'App\Listeners\SendNotificationOnJobChange@onCancelled'
        );

        $events->listen(
            ActivatedJobNotify::class,
            'App\Listeners\SendNotificationOnJobChange@onActivated'
        );


        $events->listen(
            JobFrequencyUpdatedNotify::class,
            'App\Listeners\SendNotificationOnJobChange@onFrequencyUpdated'
        );
    }
}
