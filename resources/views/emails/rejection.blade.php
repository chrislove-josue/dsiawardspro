@extends('emails.layout')

@section('content')
    <p class="text">Bonjour {{ $data['nom'] ?? 'cher.e participant.e' }},</p>
    <h1 class="title">Candidature non retenue</h1>

    <p class="text">{{ $data['reason'] }}</p>
    <p class="text">Nous vous remercions pour votre engagement et restons à votre disposition pour toute question.</p>

    <a href="{{ config('app.frontend_url') }}" class="button">En savoir plus sur DSIAwards 2026</a>
@endsection
