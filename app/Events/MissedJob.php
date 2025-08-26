<?php

namespace App\Events;

use App\Models\Job;
use App\Models\Record;
use Illuminate\Broadcasting\Channel;
use Illuminate\Queue\SerializesModels;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;

class MissedJob
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $record;
    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct(Record $record)
    {
        //
        $this->record = $record;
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
