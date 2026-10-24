@extends('emails.layout')

@section('content')
    <p class="text">Bonjour {{ $data['prenom'] ?? 'cher.e expert.e' }} {{ $data['nom'] ?? '' }},</p>
    <h1 class="title">Votre candidature auu panel "{{ $data['panel_titre'] }}" a été rejetée</h1>

    <p class="text">Nous vous remercions pour l'intérêt que vous avez porté aux DSI Awards 2026 en soumettant votre candidature.</p>

    <div class="card">
        <p style="margin:0 0 12px; font-weight:700; color:#111;">Détails de votre candidature</p>
        <p style="margin:0 0 6px; color:#0f766e;"><strong>Panel :</strong> {{ $data['panel_titre'] }}</p>
        <p style="margin:0 0 6px; color:#0f766e;"><strong>Rôle souhaité :</strong> {{ $data['role_souhaite'] }}</p>
        <p style="margin:0; color:#0f766e;"><strong>Statut :</strong> Non retenue</p>
    </div>

    <p class="text">Après examen attentif de votre dossier, nous regrettons de vous informer que votre candidature n'a pas été retenue pour cette édition.</p>

    <p class="text">Nous vous encourageons vivement à rester connecté aux DSI Awards et à soumettre de nouvelles candidatures pour les futures éditions. Votre expertise reste précieuse pour notre communauté.</p>
@endsection
