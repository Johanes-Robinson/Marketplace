<?php

namespace Tests\Feature;

use App\Events\DiscussionMessageSent;
use App\Models\DiscussionMessage;
use App\Models\DiscussionRoom;
use App\Models\DiscussionRoomMember;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Tests\TestCase;

class DiscussionTest extends TestCase
{
    use RefreshDatabase;

    private function makeSeller(string $id = 'SL9301'): User
    {
        return User::factory()->create(['role' => 'seller', 'custom_id' => $id]);
    }

    private function createRoom(User $seller, array $attributes = []): DiscussionRoom
    {
        $this->actingAs($seller)
            ->post(route('discussion.store'), array_merge([
                'title' => 'Tips menaikkan penjualan',
                'category' => 'Pemasaran & Promosi',
                'description' => 'Share strategi dong, teman-teman.',
            ], $attributes))
            ->assertRedirect();

        return DiscussionRoom::latest('id')->firstOrFail();
    }

    public function test_seller_can_create_room_and_automatically_joins_it(): void
    {
        $seller = $this->makeSeller();

        $room = $this->createRoom($seller);

        $this->assertSame('Tips menaikkan penjualan', $room->title);
        $this->assertSame('Pemasaran & Promosi', $room->category);
        $this->assertSame($seller->custom_id, $room->creator_id);
        $this->assertDatabaseHas('discussion_room_members', [
            'room_id' => $room->id,
            'user_id' => $seller->custom_id,
        ]);
    }

    public function test_room_title_is_required_and_category_must_be_known(): void
    {
        $seller = $this->makeSeller('SL9302');

        $this->actingAs($seller)
            ->from(route('discussion.index'))
            ->post(route('discussion.store'), ['title' => ''])
            ->assertRedirect(route('discussion.index'))
            ->assertSessionHasErrors('title');

        // Halaman daftar ruang harus tetap tampil dengan modal & pesan error.
        $this->actingAs($seller)
            ->get(route('discussion.index'))
            ->assertOk()
            ->assertSee('Buka Ruang Diskusi Baru');

        $this->actingAs($seller)
            ->post(route('discussion.store'), ['title' => 'Topik', 'category' => 'Kategori Ngawur'])
            ->assertSessionHasErrors('category');

        $this->assertSame(0, DiscussionRoom::count());
    }

    public function test_two_sellers_can_discuss_in_the_same_room(): void
    {
        $owner = $this->makeSeller('SL9303');
        $guest = $this->makeSeller('SL9304');

        $room = $this->createRoom($owner);

        $this->actingAs($owner)
            ->post(route('discussion.message.store', $room->id), ['body' => 'Halo, saya pakai endorse mikro.'])
            ->assertRedirect(route('discussion.show', $room->id));

        // Membuka ruang = otomatis gabung, lalu ikut menulis.
        $this->actingAs($guest)->get(route('discussion.show', $room->id))->assertOk();
        $this->actingAs($guest)
            ->post(route('discussion.message.store', $room->id), ['body' => 'Saya coba live shopping.'])
            ->assertRedirect();

        $this->assertDatabaseHas('discussion_messages', [
            'room_id' => $room->id,
            'sender_id' => $guest->custom_id,
            'body' => 'Saya coba live shopping.',
        ]);

        $this->assertSame(2, $room->members()->count());
        $this->assertNotNull($room->fresh()->last_message_at);

        // Daftar ruang menampilkan pratinjau pesan terakhir beserta pengirimnya.
        $this->actingAs($owner)
            ->get(route('discussion.index'))
            ->assertOk()
            ->assertSee('Saya coba live shopping.')
            ->assertSee($guest->name);
    }

    public function test_seller_who_never_joined_cannot_post(): void
    {
        $owner = $this->makeSeller('SL9305');
        $stranger = $this->makeSeller('SL9306');

        $room = $this->createRoom($owner);

        $this->actingAs($stranger)
            ->post(route('discussion.message.store', $room->id), ['body' => 'Nembak masuk'])
            ->assertForbidden();
    }

    public function test_member_list_shows_names_of_members_who_never_posted(): void
    {
        $owner = $this->makeSeller('SL9319');
        $silent = $this->makeSeller('SL9320');

        $room = $this->createRoom($owner);

        $this->actingAs($silent)->get(route('discussion.show', $room->id))->assertOk();

        $this->actingAs($owner)
            ->get(route('discussion.show', $room->id))
            ->assertOk()
            ->assertSee($silent->name)
            ->assertSee('2 anggota');
    }

    public function test_unread_count_grows_for_members_then_resets_after_opening_the_room(): void
    {
        $owner = $this->makeSeller('SL9307');
        $guest = $this->makeSeller('SL9308');

        $room = $this->createRoom($owner);
        $this->actingAs($guest)->get(route('discussion.show', $room->id))->assertOk();

        $this->actingAs($owner)->post(route('discussion.message.store', $room->id), ['body' => 'Ping']);
        $this->actingAs($owner)->post(route('discussion.message.store', $room->id), ['body' => 'Ping lagi']);

        $this->assertSame(2, DiscussionMessage::unreadCountForUser($guest->custom_id));
        $this->assertSame(0, DiscussionMessage::unreadCountForUser($owner->custom_id));

        $this->actingAs($guest)->get(route('discussion.show', $room->id))->assertOk();

        $this->assertSame(0, DiscussionMessage::unreadCountForUser($guest->custom_id));

        $member = DiscussionRoomMember::where('room_id', $room->id)
            ->where('user_id', $guest->custom_id)
            ->firstOrFail();

        $this->assertSame((int) $room->messages()->max('id'), (int) $member->last_read_message_id);
    }

    public function test_polling_returns_only_new_messages(): void
    {
        $owner = $this->makeSeller('SL9309');
        $guest = $this->makeSeller('SL9310');

        $room = $this->createRoom($owner);
        $this->actingAs($guest)->get(route('discussion.show', $room->id))->assertOk();

        $this->actingAs($owner)->post(route('discussion.message.store', $room->id), ['body' => 'Satu']);
        $lastId = $room->messages()->max('id');
        $this->actingAs($owner)->post(route('discussion.message.store', $room->id), ['body' => 'Dua']);

        $this->actingAs($guest)
            ->getJson(route('discussion.fetch', $room->id).'?after='.$lastId)
            ->assertOk()
            ->assertJsonCount(1, 'messages')
            ->assertJsonPath('messages.0.body', 'Dua')
            ->assertJsonPath('messages.0.sender_name', $owner->name)
            ->assertJsonPath('messages.0.is_mine', false);
    }

    public function test_only_creator_can_delete_the_room(): void
    {
        $owner = $this->makeSeller('SL9311');
        $guest = $this->makeSeller('SL9312');

        $room = $this->createRoom($owner);
        $this->actingAs($guest)->get(route('discussion.show', $room->id))->assertOk();

        $this->actingAs($guest)
            ->delete(route('discussion.destroy', $room->id))
            ->assertForbidden();

        $this->actingAs($owner)
            ->delete(route('discussion.destroy', $room->id))
            ->assertRedirect(route('discussion.index'));

        $this->assertDatabaseMissing('discussion_rooms', ['id' => $room->id]);
        $this->assertDatabaseMissing('discussion_room_members', ['room_id' => $room->id]);
    }

    public function test_member_can_leave_but_creator_cannot(): void
    {
        $owner = $this->makeSeller('SL9313');
        $guest = $this->makeSeller('SL9314');

        $room = $this->createRoom($owner);
        $this->actingAs($guest)->get(route('discussion.show', $room->id))->assertOk();

        $this->actingAs($guest)
            ->post(route('discussion.leave', $room->id))
            ->assertRedirect(route('discussion.index'));

        $this->assertDatabaseMissing('discussion_room_members', [
            'room_id' => $room->id,
            'user_id' => $guest->custom_id,
        ]);

        $this->actingAs($owner)->post(route('discussion.leave', $room->id));

        $this->assertDatabaseHas('discussion_room_members', [
            'room_id' => $room->id,
            'user_id' => $owner->custom_id,
        ]);
    }

    public function test_customers_and_lecturers_cannot_open_discussion_area(): void
    {
        $customer = User::factory()->create(['role' => 'customer', 'custom_id' => 'BY9315']);
        $lecturer = User::factory()->create(['role' => 'lecturer', 'custom_id' => 'D9315']);

        $this->actingAs($customer)
            ->get(route('discussion.index'))
            ->assertRedirect(route('customer.dashboard'));

        $this->actingAs($lecturer)
            ->get(route('discussion.index'))
            ->assertRedirect(route('lecturer.dashboard'));
    }

    public function test_room_list_renders_with_search_and_tab_filter(): void
    {
        $owner = $this->makeSeller('SL9316');
        $other = $this->makeSeller('SL9317');

        $this->createRoom($owner, ['title' => 'Diskusi kemasan produk']);
        $this->createRoom($other, ['title' => 'Diskusi ongkir luar kota']);

        $this->actingAs($owner)->get(route('discussion.index'))->assertOk()->assertSee('Diskusi kemasan produk');

        $this->actingAs($owner)
            ->get(route('discussion.index', ['q' => 'ongkir']))
            ->assertOk()
            ->assertSee('Diskusi ongkir luar kota')
            ->assertDontSee('Diskusi kemasan produk');

        $this->actingAs($owner)
            ->get(route('discussion.index', ['tab' => 'saya']))
            ->assertOk()
            ->assertSee('Diskusi kemasan produk')
            ->assertDontSee('Diskusi ongkir luar kota');
    }

    public function test_seller_dashboard_shows_discussion_entry_point(): void
    {
        $seller = $this->makeSeller('SL9318');

        $this->actingAs($seller)
            ->get(route('seller.dashboard'))
            ->assertOk()
            ->assertSee(route('discussion.index'), false);
    }

    public function test_new_discussion_message_is_broadcast_on_the_private_room_channel(): void
    {
        Event::fake([DiscussionMessageSent::class]);

        $seller = $this->makeSeller('SL9321');
        $room = $this->createRoom($seller);

        $this->actingAs($seller)
            ->postJson(route('discussion.message.store', $room->id), ['body' => 'Pesan realtime'])
            ->assertOk();

        Event::assertDispatched(DiscussionMessageSent::class, function (DiscussionMessageSent $event) use ($room, $seller) {
            return $event->message->body === 'Pesan realtime'
                && $event->senderName === $seller->name
                && $event->broadcastOn()[0]->name === 'private-discussion.'.$room->id
                && $event->broadcastAs() === 'discussion.message.sent';
        });
    }
}
