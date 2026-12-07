@extends('layouts.app')

@section('title', 'Chat dengan ' . ($other->name ?? 'Pengguna') . ' - Binusian Market')

@section('content')
    @include('Chat.partials.shell', [
        'conversations' => $conversations,
        'contacts' => $contacts,
        'conversation' => $conversation,
        'messages' => $messages,
        'other' => $other,
        'order' => $order,
    ])
@endsection
