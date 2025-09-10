<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class UserTableShouldRefresh implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct()
    {
        // No payload required; clients will just refresh the table
    }

    public function broadcastOn(): Channel
    {
        // Canal público sencillo para demo; se puede migrar a Private si lo prefieres
        return new Channel('users-table');
    }

    public function broadcastAs(): string
    {
        return 'UserTableShouldRefresh';
    }
}
