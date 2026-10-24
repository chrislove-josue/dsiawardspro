@extends('emails.layout')

@section('content')
    <p class="text">Bonjour {{ $data['nom'] ?? 'cher.e participant.e' }},</p>
    <h1 class="title">Inscription confirmée</h1>

    <p class="text">Votre inscription aux DSIAwards 2026 a bien été enregistrée. Merci pour votre participation et votre confiance.</p>

    <div class="card">
        <p style="margin:0 0 10px; font-weight:700; color:#111;">Résumé de votre inscription</p>
        <ul style="margin:0; padding-left:18px; color:#0f766e; font-size:15px; line-height:1.8;">
            <li><strong>Programme :</strong> {{ $data['titres'] }}</li>
            <li><strong>Formule :</strong> {{ $data['formule'] }}</li>
            <li><strong>Transaction :</strong> {{ $data['transaction_id'] }}</li>
        </ul>
    </div>

    <p class="text">Nous reviendrons vers vous très prochainement avec la suite du processus et les prochaines étapes de votre participation.</p>
@endsection
