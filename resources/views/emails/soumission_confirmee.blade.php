@extends('emails.layout')

@section('content')
    <p class="text">Bonjour <strong>{{ $data['nomPrenom'] ?? 'cher.e participant.e' }}</strong>,</p>
    <h1 class="title">Soumission confirmée</h1>

    <p class="text">Votre projet a bien été reçu pour les DSIAwards 2026. Merci d'avoir soumis votre candidature.</p>

    <div class="card">
        <p style="margin:0 0 10px; font-weight:700; color:#111;">Détails de la soumission</p>
        <p style="margin:0; color:#0f766e;"><strong>Nom :</strong> {{ $data['nomPrenom'] ?? '-' }}</p>
        @if(!empty($data['email']))<p style="margin:6px 0 0; color:#0f766e;"><strong>Email :</strong> {{ $data['email'] }}</p>@endif
    </div>

    <p class="text">Nous vous contacterons prochainement pour vous informer de l’étape suivante.</p>
@endsection
