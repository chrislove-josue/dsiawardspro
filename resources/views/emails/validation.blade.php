@extends('emails.layout')

@section('content')
    <p class="text">Bonjour {{ $data['nom'] ?? 'cher.e participant.e' }},</p>
    <h1 class="title">Inscription validée</h1>

    <p class="text">Votre inscription pour les DSIAwards 2026 a été validée avec succès.</p>

    <div class="card">
        <p style="margin:0 0 12px; font-weight:700; color:#111;">Détails de la validation</p>
        <p style="margin:0 0 6px; color:#0f766e;"><strong>Programme(s) :</strong> {{ $data['titres'] }}</p>
        <p style="margin:0; color:#0f766e;"><strong>Formule :</strong> {{ $data['formule'] }}</p>
    </div>

    <p class="text">Nous sommes ravis de vous compter parmi les participants et reviendrons vers vous très bientôt avec les prochaines étapes.</p>
    <a href="{{ config('app.frontend_url') }}" class="button">Découvrir DSIAwards 2026</a>
@endsection
