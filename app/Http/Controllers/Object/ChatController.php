<?php

namespace App\Http\Controllers\Object;

use App\Events\MessageSent;
use App\Http\Controllers\Controller;
use App\Models\Conversation;
use App\Models\Message;
use App\Support\Notifier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ChatController extends Controller
{
    /**
     * Daftar percakapan milik user yang sedang login.
     */
    public function index()
    {
        return view('Chat.index', $this->inboxData(Auth::user()));
    }

    private function inboxData($user): array
    {
        $userId = $user->custom_id;

        $conversations = Conversation::query()
            ->where('participant_one', $userId)
            ->orWhere('participant_two', $userId)
            ->orderByDesc('last_message_at')
            ->orderByDesc('id')
            ->get()
            ->map(function (Conversation $conversation) use ($userId) {
                $otherId = $conversation->otherParticipantId($userId);
                $other = DB::table('users')->where('custom_id', $otherId)->first();
                $last = $conversation->messages()->latest('id')->first();

                return (object) [
                    'id' => $conversation->id,
                    'other_id' => $otherId,
                    'other_name' => $other->name ?? $otherId,
                    'other_role' => $other->role ?? null,
                    'other_photo' => $other->profile_photo ?? null,
                    'order_id' => $conversation->order_id,
                    'last_message' => $last->body ?? null,
                    'last_at' => $last->created_at ?? $conversation->created_at,
                    'unread' => $conversation->unreadCountFor($userId),
                ];
            });

        return [
            'conversations' => $conversations,
            'contacts' => $this->contactsFor($user),
        ];
    }

    /**
     * Mulai (atau buka) percakapan dengan user lain.
     */
    public function start(Request $request, string $userId)
    {
        $me = Auth::user();

        $other = DB::table('users')->where('custom_id', $userId)->firstOrFail();

        if ($other->custom_id === $me->custom_id) {
            abort(403, 'Tidak bisa memulai chat dengan diri sendiri.');
        }

        $type = $this->conversationType($me->role, $other->role);
        $conversation = $this->findOrCreate($me->custom_id, $other->custom_id, $type, $request->query('order'));

        return redirect()->route('chat.show', $conversation->id);
    }

    public function show(Conversation $conversation)
    {
        $userId = Auth::user()->custom_id;
        abort_unless($conversation->involves($userId), 403);

        $this->markIncomingAsRead($conversation, $userId);

        $messages = $conversation->messages()->orderBy('id')->get();
        $other = DB::table('users')->where('custom_id', $conversation->otherParticipantId($userId))->first();

        $order = $conversation->order_id
            ? DB::table('transactions')->where('order_id', $conversation->order_id)->first()
            : null;

        return view('Chat.show', array_merge(
            $this->inboxData(Auth::user()),
            compact('conversation', 'messages', 'other', 'order')
        ));
    }

    public function store(Request $request, Conversation $conversation)
    {
        $userId = Auth::user()->custom_id;
        abort_unless($conversation->involves($userId), 403);

        $validated = $request->validate([
            'body' => ['required', 'string', 'max:2000'],
        ]);

        $message = $conversation->messages()->create([
            'sender_id' => $userId,
            'body' => trim($validated['body']),
        ]);

        $conversation->forceFill(['last_message_at' => now()])->save();

        try {
            broadcast(new MessageSent($message));
        } catch (\Throwable $e) {
            report($e);
        }

        Notifier::send(
            $conversation->otherParticipantId($userId),
            'Pesan Baru dari '.Auth::user()->name,
            Str::limit(trim($validated['body']), 60),
            route('chat.show', $conversation->id),
            'App\\Notifications\\ChatMessage'
        );

        if ($request->expectsJson()) {
            return response()->json(['message' => $this->messagePayload($message, $userId)]);
        }

        return redirect()->route('chat.show', $conversation->id);
    }

    /**
     * Endpoint polling untuk pesan baru.
     */
    public function fetch(Request $request, Conversation $conversation)
    {
        $userId = Auth::user()->custom_id;
        abort_unless($conversation->involves($userId), 403);

        $this->markIncomingAsRead($conversation, $userId);

        $after = (int) $request->query('after', 0);

        $messages = $conversation->messages()
            ->where('id', '>', $after)
            ->orderBy('id')
            ->get()
            ->map(fn (Message $message) => $this->messagePayload($message, $userId));

        return response()->json(['messages' => $messages]);
    }

    private function markIncomingAsRead(Conversation $conversation, string $userId): void
    {
        $conversation->messages()
            ->where('sender_id', '!=', $userId)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);
    }

    private function messagePayload(Message $message, string $userId): array
    {
        return [
            'id' => $message->id,
            'body' => $message->body,
            'is_mine' => $message->sender_id === $userId,
            'is_read' => $message->read_at !== null,
            'sender_id' => $message->sender_id,
            'time' => $message->created_at?->format('H:i') ?? '',
            'created_at' => $message->created_at?->toIso8601String(),
        ];
    }

    /**
     * Cuma pasangan role tertentu yang boleh chat satu sama lain.
     */
    private function conversationType(string $roleA, string $roleB): string
    {
        $pair = [$roleA, $roleB];
        sort($pair);

        return match (implode('|', $pair)) {
            'customer|seller' => 'buyer_seller',
            'lecturer|seller' => 'seller_lecturer',
            default => abort(403, 'Role ini tidak bisa saling chat.'),
        };
    }

    private function findOrCreate(string $a, string $b, string $type, ?string $orderId = null): Conversation
    {
        $participants = [$a, $b];
        sort($participants);

        $conversation = Conversation::firstOrCreate(
            [
                'type' => $type,
                'participant_one' => $participants[0],
                'participant_two' => $participants[1],
            ],
            ['order_id' => $orderId]
        );

        if ($orderId && $conversation->order_id !== $orderId) {
            $conversation->forceFill(['order_id' => $orderId])->save();
        }

        return $conversation;
    }

    private function contactsFor($user)
    {
        return match ($user->role) {
            'customer' => DB::table('transactions')
                ->join('users', 'users.custom_id', '=', 'transactions.SellerID')
                ->where('transactions.buyerID', $user->custom_id)
                ->distinct()
                ->select('users.custom_id', 'users.name', 'users.role', 'users.profile_photo')
                ->orderBy('users.name')
                ->get(),
            'seller' => DB::table('users')
                ->where('role', 'lecturer')
                ->select('custom_id', 'name', 'role', 'profile_photo')
                ->orderBy('name')
                ->get(),
            'lecturer' => DB::table('users')
                ->where('role', 'seller')
                ->select('custom_id', 'name', 'role', 'profile_photo')
                ->orderBy('name')
                ->get(),
            default => collect(),
        };
    }
}
