<?php

namespace App\Http\Controllers\Object;

use App\Events\DiscussionMessageSent;
use App\Http\Controllers\Controller;
use App\Models\DiscussionMessage;
use App\Models\DiscussionRoom;
use App\Models\DiscussionRoomMember;
use App\Support\Notifier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

/**
 * Ruang Diskusi UMKM: forum obrolan grup antar pelaku UMKM (role seller).
 */
class DiscussionController extends Controller
{
    private const MESSAGES_PER_PAGE = 200;

    /**
     * Daftar ruang diskusi + pencarian & filter kategori.
     */
    public function index(Request $request)
    {
        $userId = Auth::user()->custom_id;

        $search = trim((string) $request->query('q', ''));
        $category = (string) $request->query('kategori', '');
        $tab = $request->query('tab') === 'saya' ? 'saya' : 'semua';

        $myRoomIds = DiscussionRoomMember::query()
            ->where('user_id', $userId)
            ->pluck('room_id')
            ->all();

        $rooms = DiscussionRoom::query()
            ->when($tab === 'saya', fn ($query) => $query->whereIn('id', $myRoomIds ?: [0]))
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($inner) use ($search) {
                    $inner->where('title', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->when($category !== '', fn ($query) => $query->where('category', $category))
            ->withCount('members')
            ->with(['latestMessage.sender', 'creator:custom_id,name'])
            ->orderByRaw('last_message_at IS NULL')
            ->orderByDesc('last_message_at')
            ->orderByDesc('id')
            ->get();

        $unreadCounts = DiscussionMessage::unreadCountsForUser($userId);

        return view('Discussion.index', [
            'rooms' => $rooms,
            'myRoomIds' => array_map('intval', $myRoomIds),
            'unreadCounts' => $unreadCounts,
            'categories' => DiscussionRoom::CATEGORIES,
            'search' => $search,
            'activeCategory' => $category,
            'tab' => $tab,
            'totalUnread' => array_sum($unreadCounts),
        ]);
    }

    /**
     * Buat ruang diskusi baru. Pembuat otomatis menjadi anggota.
     */
    public function store(Request $request)
    {
        $userId = Auth::user()->custom_id;

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:120'],
            'category' => ['nullable', 'string', Rule::in(DiscussionRoom::CATEGORIES)],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);

        $room = DiscussionRoom::create([
            'title' => trim($validated['title']),
            'category' => ($validated['category'] ?? null) ?: null,
            'description' => trim((string) ($validated['description'] ?? '')) ?: null,
            'creator_id' => $userId,
        ]);

        $room->members()->create(['user_id' => $userId]);

        return redirect()
            ->route('discussion.show', $room->id)
            ->with('success', 'Ruang diskusi berhasil dibuat. Ajak pelaku UMKM lain bergabung!');
    }

    /**
     * Isi ruang diskusi (pesan grup + daftar anggota).
     */
    public function show(DiscussionRoom $room)
    {
        $userId = Auth::user()->custom_id;

        // Membuka ruang = otomatis ikut bergabung.
        $this->joinRoom($room, $userId);
        $this->markAsRead($room, $userId);

        $messages = $room->messages()
            ->orderByDesc('id')
            ->limit(self::MESSAGES_PER_PAGE)
            ->get()
            ->sortBy('id')
            ->values();

        $members = $room->members()->orderBy('id')->get();

        $names = $this->userNames(
            $members->pluck('user_id')
                ->merge($messages->pluck('sender_id'))
                ->merge([$userId])
                ->unique()
                ->all()
        );

        $members = $members->map(fn (DiscussionRoomMember $member) => (object) [
            'id' => $member->user_id,
            'name' => $names[$member->user_id] ?? $member->user_id,
            'is_creator' => $member->user_id === $room->creator_id,
        ]);

        return view('Discussion.show', [
            'room' => $room,
            'messages' => $messages,
            'members' => $members,
            'senderNames' => $names,
            'isCreator' => $room->isOwnedBy($userId),
        ]);
    }

    /**
     * Kirim pesan ke ruang diskusi.
     */
    public function storeMessage(Request $request, DiscussionRoom $room)
    {
        $userId = Auth::user()->custom_id;
        abort_unless($room->isMember($userId), 403);

        $validated = $request->validate([
            'body' => ['required', 'string', 'max:2000'],
        ]);

        $body = trim($validated['body']);

        $message = $room->messages()->create([
            'sender_id' => $userId,
            'body' => $body,
        ]);

        $room->forceFill(['last_message_at' => now()])->save();

        try {
            broadcast(new DiscussionMessageSent($message, Auth::user()->name));
        } catch (\Throwable $e) {
            report($e);
        }

        $this->notifyMembers($room, $userId, Auth::user()->name, $body);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => $this->messagePayload($message, $userId, Auth::user()->name),
            ]);
        }

        return redirect()->route('discussion.show', $room->id);
    }

    /**
     * Endpoint polling untuk pesan baru di ruang diskusi.
     */
    public function fetch(Request $request, DiscussionRoom $room)
    {
        $userId = Auth::user()->custom_id;
        abort_unless($room->isMember($userId), 403);

        $this->markAsRead($room, $userId);

        $after = (int) $request->query('after', 0);

        $messages = $room->messages()
            ->where('id', '>', $after)
            ->orderBy('id')
            ->limit(self::MESSAGES_PER_PAGE)
            ->get();

        $names = $this->userNames($messages->pluck('sender_id')->unique()->all());

        return response()->json([
            'messages' => $messages
                ->map(fn (DiscussionMessage $message) => $this->messagePayload(
                    $message,
                    $userId,
                    $names[$message->sender_id] ?? $message->sender_id
                ))
                ->values(),
        ]);
    }

    /**
     * Keluar dari ruang diskusi (pembuat tidak boleh keluar).
     */
    public function leave(DiscussionRoom $room)
    {
        $userId = Auth::user()->custom_id;

        if ($room->isOwnedBy($userId)) {
            return redirect()
                ->route('discussion.show', $room->id)
                ->with('error', 'Kamu pembuat ruang ini. Hapus ruang kalau diskusi sudah selesai.');
        }

        $room->members()->where('user_id', $userId)->delete();

        return redirect()
            ->route('discussion.index')
            ->with('success', 'Kamu keluar dari ruang '.$room->title.'.');
    }

    /**
     * Hapus ruang diskusi (hanya pembuatnya).
     */
    public function destroy(DiscussionRoom $room)
    {
        abort_unless($room->isOwnedBy(Auth::user()->custom_id), 403);

        $title = $room->title;
        $room->delete();

        return redirect()
            ->route('discussion.index')
            ->with('success', 'Ruang '.$title.' sudah dihapus.');
    }

    private function joinRoom(DiscussionRoom $room, string $userId): void
    {
        DiscussionRoomMember::firstOrCreate(
            ['room_id' => $room->id, 'user_id' => $userId]
        );
    }

    private function markAsRead(DiscussionRoom $room, string $userId): void
    {
        $lastId = $room->messages()->max('id');

        if (! $lastId) {
            return;
        }

        $room->members()
            ->where('user_id', $userId)
            ->update(['last_read_message_id' => $lastId]);
    }

    private function notifyMembers(DiscussionRoom $room, string $senderId, string $senderName, string $body): void
    {
        $recipients = $room->members()
            ->where('user_id', '!=', $senderId)
            ->pluck('user_id');

        foreach ($recipients as $recipientId) {
            Notifier::send(
                (string) $recipientId,
                'Diskusi Baru: '.$room->title,
                $senderName.': '.Str::limit($body, 60),
                route('discussion.show', $room->id),
                'App\\Notifications\\DiscussionMessage'
            );
        }
    }

    private function messagePayload(DiscussionMessage $message, string $userId, string $senderName): array
    {
        return [
            'id' => $message->id,
            'body' => $message->body,
            'sender_id' => $message->sender_id,
            'sender_name' => $senderName,
            'is_mine' => $message->sender_id === $userId,
            'time' => $message->created_at?->format('H:i') ?? '',
            'date' => $message->created_at?->format('d M Y') ?? '',
        ];
    }

    /**
     * @param  array<int, string>  $ids
     * @return array<string, string>
     */
    private function userNames(array $ids): array
    {
        if ($ids === []) {
            return [];
        }

        return DB::table('users')
            ->whereIn('custom_id', $ids)
            ->pluck('name', 'custom_id')
            ->all();
    }
}
