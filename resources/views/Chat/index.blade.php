@extends('layouts.app')

@section('title', 'Pesan - Binusian Market')

@section('content')
    @include('Chat.partials.shell', [
        'conversations' => $conversations,
        'contacts' => $contacts,
        'conversation' => null,
        'messages' => collect(),
        'other' => null,
        'order' => null,
    ])
@endsection
