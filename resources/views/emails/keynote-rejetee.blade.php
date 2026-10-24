@extends('emails.layout')

@section('content')
    <p class="text">Bonjour {{ $data['nom_intervenant'] ?? 'cher.e intervenant.e' }},</p>
    <h1 class="title">Votre proposition de keynote a été rejetée</h1>

    <p class="text">Nous vous remercions pour l'intérêt que vous avez porté aux DSI Awards 2026 en soumettant votre proposition de keynote.</p>

    <div class="card">
        <p style="margin:0 0 12px; font-weight:700; color:#111;">Détails de votre proposition</p>
        <p style="margin:0 0 6px; color:#0f766e;"><strong>Titre du keynote :</strong> {{ $data['titre'] }}</p>
        <p style="margin:0 0 6px; color:#0f766e;"><strong>Type :</strong> {{ $data['type'] }}</p>
        @if(isset($data['organisateur']))
        <p style="margin:0; color:#0f766e;"><strong>Organisation :</strong> {{ $data['organisateur'] }}</p>
        @endif
    </div>

    <p class="text">Après examen attentif de votre proposition, nous regrettons de vous informer qu'elle n'a pas été retenue pour cette édition.</p>

    <p class="text">Nous vous encourageons vivement à rester connecté aux DSI Awards et à soumettre de nouvelles propositions pour les futures éditions. Votre expertise reste précieuse pour notre communauté.</p> 
@endsection
