@extends('emails.layout')

@section('content')
    <p class="text">Bonjour {{ $data['prenom'] ?? 'cher.e expert.e' }} {{ $data['nom'] ?? '' }},</p>
    <h1 class="title">Votre candidature au panel "{{ $data['panel_titre'] }}" a été sélectionnée !</h1>

    <p class="text">Nous avons le plaisir de vous informer que votre candidature au panel "{{ $data['panel_titre'] }}" pour les DSI Awards 2026 a été sélectionnée.</p>

    <div class="card">
        <p style="margin:0 0 12px; font-weight:700; color:#111;">Détails de votre sélection</p>
        <p style="margin:0 0 6px; color:#0f766e;"><strong>Panel :</strong> {{ $data['panel_titre'] }}</p>
        <p style="margin:0 0 6px; color:#0f766e;"><strong>Rôle :</strong> {{ $data['role_souhaite'] }}</p>
        <p style="margin:0; color:#0f766e;"><strong>Numéro du panel :</strong> {{ $data['panel_numero'] }}</p>
    </div>

    <p class="text">Vous pourrez donc intervenir pour ce panel dans le rôle de {{ $data['role_souhaite'] }}. Pour plus de détails, n'hésitez pas à contacter le <strong>01 91 47 55 55</strong>.</p>

    <p class="text">Nous sommes ravis de vous compter parmi les experts qui animeront les panels des DSI Awards 2026 et reviendrons vers vous très bientôt avec les prochaines étapes.</p>
@endsection
