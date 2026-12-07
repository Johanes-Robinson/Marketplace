<?php

namespace App\Events;

use App\Models\DiscussionMessage;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class DiscussionMessageSent implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(
        public DiscussionMessage $message,
        public string $senderName
    ) {}

    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('discussion.'.$this->message->room_id),
        ];
    }

    public function broadcastAs(): string
    {
        return 'discussion.message.sent';
    }

    public function broadcastWith(): array
    {
        return [
            'message' => [
                'id' => $this->message->id,
                'body' => $this->message->body,
                'sender_id' => $this->message->sender_id,
                'sender_name' => $this->senderName,
                'time' => $this->message->created_at?->format('H:i') ?? '',
                'date' => $this->message->created_at?->format('d M Y') ?? '',
            ],
        ];
    }
}
