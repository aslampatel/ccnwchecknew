<?php

namespace App\Events;

use App\Models\Job;
use Illuminate\Broadcasting\Channel;
use Illuminate\Queue\SerializesModels;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;

class JobModified
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    /**
     * The job
     *
     * @var \App\Models\Job
     */
    public $job;

    /**
     * @var bool
     */
    public $allowSameWeek;

    /**
     * @var bool
     */
    public $useStartAsPivot;

    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct(Job $job, bool $allowSameWeek = false, bool $useStartAsPivot = false)
    {
        $this->job = $job;
        $this->allowSameWeek = $allowSameWeek;
        $this->useStartAsPivot = $useStartAsPivot;
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return Channel|array
     */
    public function broadcastOn()
    {
        return new PrivateChannel('channel-name');
    }
}
