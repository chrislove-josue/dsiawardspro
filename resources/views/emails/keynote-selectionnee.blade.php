@extends('emails.layout')

@section('content')
    <p class="text">Bonjour {{ $data['nom_intervenant'] ?? 'cher.e intervenant.e' }},</p>
    <h1 class="title">Votre proposition de keynote a été sélectionnée !</h1>

    <p class="text">Nous avons le plaisir de vous informer que votre proposition de keynote pour les DSI Awards 2026 a été sélectionnée.</p>

    <div class="card">
        <p style="margin:0 0 12px; font-weight:700; color:#111;">Détails de votre sélection</p>
        <p style="margin:0 0 6px; color:#0f766e;"><strong>Titre du keynote :</strong> {{ $data['titre'] }}</p>
        <p style="margin:0 0 6px; color:#0f766e;"><strong>Type :</strong> {{ $data['type'] }}</p>
        @if(isset($data['organisateur']))
        <p style="margin:0; color:#0f766e;"><strong>Organisation :</strong> {{ $data['organisateur'] }}</p>
        @endif
    </div>

    <p class="text">Vous pourrez donc présider la conférence avec votre keynote "{{ $data['titre'] }}". Pour plus de détails, n'hésitez pas à contacter le <strong>01 91 47 55 55</strong>.</p>

    <p class="text">Nous sommes ravis de vous compter parmi les intervenants des DSI Awards 2026 et reviendrons vers vous très bientôt avec les prochaines étapes.</p>
@endsection
