<?php

namespace Tests\Feature;

use App\Events\MessageSent;
use App\Models\Conversation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Tests\TestCase;

class ChatTest extends TestCase
{
    use RefreshDatabase;

    private function makeCustomer(string $id = 'BY9201'): User
    {
        return User::factory()->create(['role' => 'customer', 'custom_id' => $id]);
    }

    private function makeSeller(string $id = 'SL9201'): User
    {
        return User::factory()->create(['role' => 'seller', 'custom_id' => $id]);
    }

    private function makeLecturer(string $id = 'D9201'): User
    {
        return User::factory()->create(['role' => 'lecturer', 'custom_id' => $id]);
    }

    public function test_buyer_can_start_conversation_with_seller_and_send_message(): void
    {
        $customer = $this->makeCustomer();
        $seller = $this->makeSeller();

        $this->actingAs($customer)
            ->get(route('chat.start', $seller->custom_id))
            ->assertRedirect();

        $conversation = Conversation::firstOrFail();
        $this->assertSame('buyer_seller', $conversation->type);

        $this->actingAs($customer)
            ->post(route('chat.store', $conversation->id), ['body' => 'Halo, pesanan saya kapan dikirim?'])
            ->assertRedirect(route('chat.show', $conversation->id));

        $this->assertDatabaseHas('messages', [
            'conversation_id' => $conversation->id,
            'sender_id' => $customer->custom_id,
            'body' => 'Halo, pesanan saya kapan dikirim?',
        ]);
    }

    public function test_seller_sees_unread_then_it_is_marked_read(): void
    {
        $customer = $this->makeCustomer('BY9202');
        $seller = $this->makeSeller('SL9202');

        $this->actingAs($customer)->get(route('chat.start', $seller->custom_id));
        $conversation = Conversation::firstOrFail();

        $this->actingAs($customer)->post(route('chat.store', $conversation->id), ['body' => 'Ping']);

        $this->assertSame(1, Conversation::unreadCountForUser($seller->custom_id));
        $this->assertSame(0, Conversation::unreadCountForUser($customer->custom_id));

        $this->actingAs($seller)->get(route('chat.show', $conversation->id))->assertOk();

        $this->assertSame(0, Conversation::unreadCountForUser($seller->custom_id));
    }

    public function test_seller_can_chat_with_lecturer(): void
    {
        $seller = $this->makeSeller('SL9203');
        $lecturer = $this->makeLecturer('D9203');

        $this->actingAs($seller)->get(route('chat.start', $lecturer->custom_id))->assertRedirect();

        $this->assertSame('seller_lecturer', Conversation::firstOrFail()->type);
    }

    public function test_customer_cannot_start_chat_with_lecturer(): void
    {
        $customer = $this->makeCustomer('BY9204');
        $lecturer = $this->makeLecturer('D9204');

        $this->actingAs($customer)->get(route('chat.start', $lecturer->custom_id))->assertForbidden();
    }

    public function test_stranger_cannot_open_someone_elses_conversation(): void
    {
        $customer = $this->makeCustomer('BY9205');
        $seller = $this->makeSeller('SL9205');
        $stranger = $this->makeCustomer('BY9206');

        $this->actingAs($customer)->get(route('chat.start', $seller->custom_id));
        $conversation = Conversation::firstOrFail();

        $this->actingAs($stranger)->get(route('chat.show', $conversation->id))->assertForbidden();
        $this->actingAs($stranger)->post(route('chat.store', $conversation->id), ['body' => 'Nembak'])->assertForbidden();
    }

    public function test_polling_endpoint_returns_only_new_messages(): void
    {
        $customer = $this->makeCustomer('BY9207');
        $seller = $this->makeSeller('SL9207');

        $this->actingAs($customer)->get(route('chat.start', $seller->custom_id));
        $conversation = Conversation::firstOrFail();

        $this->actingAs($customer)->post(route('chat.store', $conversation->id), ['body' => 'Satu']);
        $this->actingAs($customer)->post(route('chat.store', $conversation->id), ['body' => 'Dua']);

        $lastId = $conversation->messages()->max('id');

        $this->actingAs($customer)->post(route('chat.store', $conversation->id), ['body' => 'Tiga']);

        $this->actingAs($seller)
            ->getJson(route('chat.fetch', $conversation->id).'?after='.$lastId)
            ->assertOk()
            ->assertJsonCount(1, 'messages')
            ->assertJsonPath('messages.0.body', 'Tiga');
    }

    public function test_chat_inbox_renders_for_every_role(): void
    {
        $this->actingAs($this->makeCustomer('BY9208'))->get(route('chat.index'))->assertOk();
        $this->actingAs($this->makeSeller('SL9208'))->get(route('chat.index'))->assertOk();
        $this->actingAs($this->makeLecturer('D9208'))->get(route('chat.index'))->assertOk();
    }

    public function test_whatsapp_web_chat_shell_renders_inbox_and_active_conversation(): void
    {
        $customer = $this->makeCustomer('BY9209');
        $seller = $this->makeSeller('SL9209');

        $this->actingAs($customer)
            ->get(route('chat.index'))
            ->assertOk()
            ->assertSee('id="chat-shell"', false)
            ->assertSee('Cari atau mulai percakapan baru')
            ->assertSee('Binusian Market Web')
            ->assertSee('Belum ada percakapan');

        $this->actingAs($customer)->get(route('chat.start', $seller->custom_id));
        $conversation = Conversation::firstOrFail();
        $this->actingAs($customer)->post(route('chat.store', $conversation->id), [
            'body' => 'Apakah produk ini masih tersedia?',
        ]);

        $this->actingAs($customer)
            ->get(route('chat.show', $conversation->id))
            ->assertOk()
            ->assertSee('id="chat-messages"', false)
            ->assertSee('id="chat-form"', false)
            ->assertSee('data-chat-realtime', false)
            ->assertSee('Ketik pesan')
            ->assertSee('Apakah produk ini masih tersedia?');
    }

    public function test_json_message_payload_includes_delivery_metadata(): void
    {
        $customer = $this->makeCustomer('BY9210');
        $seller = $this->makeSeller('SL9210');

        $this->actingAs($customer)->get(route('chat.start', $seller->custom_id));
        $conversation = Conversation::firstOrFail();

        $this->actingAs($customer)
            ->postJson(route('chat.store', $conversation->id), ['body' => 'Halo'])
            ->assertOk()
            ->assertJsonPath('message.body', 'Halo')
            ->assertJsonPath('message.is_mine', true)
            ->assertJsonPath('message.is_read', false)
            ->assertJsonStructure([
                'message' => ['id', 'body', 'is_mine', 'is_read', 'sender_id', 'time', 'created_at'],
            ]);
    }

    public function test_new_chat_message_is_broadcast_on_the_private_conversation_channel(): void
    {
        Event::fake([MessageSent::class]);

        $customer = $this->makeCustomer('BY9211');
        $seller = $this->makeSeller('SL9211');

        $this->actingAs($customer)->get(route('chat.start', $seller->custom_id));
        $conversation = Conversation::firstOrFail();

        $this->actingAs($customer)
            ->postJson(route('chat.store', $conversation->id), ['body' => 'Realtime'])
            ->assertOk();

        Event::assertDispatched(MessageSent::class, function (MessageSent $event) use ($conversation) {
            return $event->message->body === 'Realtime'
                && $event->broadcastOn()[0]->name === 'private-conversation.'.$conversation->id
                && $event->broadcastAs() === 'message.sent';
        });
    }
}
