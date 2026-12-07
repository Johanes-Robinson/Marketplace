<?php

namespace Tests\Feature;

use App\Models\User;
use App\Support\Notifier;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NotificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_notifications_can_be_stored_for_string_user_ids(): void
    {
        $user = User::factory()->create(['role' => 'customer', 'custom_id' => 'BY9003']);

        Notifier::send($user->custom_id, 'Halo', 'Pesan uji');

        $this->assertSame(1, $user->notifications()->count());

        $notification = $user->notifications()->first();
        $this->assertSame('Halo', $notification->data['title']);
        $this->assertSame('Pesan uji', $notification->data['message']);
        $this->assertSame(1, $user->unreadNotifications->count());
    }
}
