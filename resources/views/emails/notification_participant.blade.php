@extends('emails.layout')

@section('content')
    <p class="text">Bonjour {{ $data['nom'] ?? 'cher.e participant.e' }},</p>
    <h1 class="title">Notification DSIAwards 2026</h1>

    <p class="text">{{ $data['message_mail'] }}</p>

    <a href="{{ config('app.frontend_url') }}" class="button">Voir DSIAwards 2026</a>
@endsection
