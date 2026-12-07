<?php

use App\Models\Conversation;
use App\Models\DiscussionRoom;
use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('App.Models.User.{id}', function ($user, $id) {
    return (string) $user->custom_id === (string) $id;
});

Broadcast::channel('conversation.{conversationId}', function ($user, int $conversationId) {
    $conversation = Conversation::find($conversationId);

    return $conversation && $conversation->involves((string) $user->custom_id);
});

Broadcast::channel('discussion.{roomId}', function ($user, int $roomId) {
    if ($user->role !== 'seller') {
        return false;
    }

    $room = DiscussionRoom::find($roomId);

    return $room && $room->isMember((string) $user->custom_id);
});
