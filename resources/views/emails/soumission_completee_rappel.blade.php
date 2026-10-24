@extends('emails.layout')

@section('content')
    <p class="text">Bonjour <strong>{{ $soumission->nomPrenom }}</strong>,</p>
    <h1 class="title">Complétez votre candidature</h1>
    <p class="text">Afin que votre candidature puisse être étudiée, merci d'ajouter le lien vers le site web de votre projet et le lien vers sa vidéo de démonstration avant le jeudi 17 septembre 2026 à 12h00.</p>
    <p style="text-align:center; margin:28px 0;">
        <a href="{{ $modificationUrl }}" style="display:inline-block; background:#0f766e; color:#fff; padding:14px 24px; border-radius:8px; text-decoration:none; font-weight:700;">Se connecter et modifier ma candidature</a>
    </p>
    <p class="text">Connectez-vous avec le compte utilisé lors du dépôt, puis ouvrez votre candidature pour compléter ces informations.</p>
@endsection
