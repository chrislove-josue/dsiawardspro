@extends('emails.layout')

@section('content')
    <p class="text">Bonjour <strong>{{ $user->name }}</strong>,</p>
    <h1 class="title">Votre candidature n'a pas encore été déposée</h1>
    <p class="text">
        Vous vous êtes inscrit(e) aux DSI Awards, mais aucun dossier de candidature n'est actuellement associé à votre compte.
    </p>
    <p class="text">
        Si votre inscription avait pour objectif de déposer un dossier de candidature,
         nous vous invitons à le faire avant la clôture des candidatures au plus tard le jeudi 17 septembre 2026 à 12h00.
    </p>
    <p class="text">
        Sans dossier déposé, votre inscription seule ne pourra pas être prise en compte lors de l'étude des candidatures.
    </p>
    <p style="text-align:center; margin:24px 0;">
        <a href="{{ config('app.frontend_url') }}/login" style="display:inline-block; background:#0f766e; color:#fff; padding:12px 22px; border-radius:8px; text-decoration:none; font-weight:700;">
            Se connecter
        </a>
    </p>
    <p class="text">Si vous vous êtes inscrit(e) pour une autre raison, vous pouvez ignorer ce message.</p>
@endsection
