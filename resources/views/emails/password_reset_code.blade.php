@extends('emails.layout')

@section('content')
    <p class="text">Nous avons reçu une demande de réinitialisation du mot de passe pour votre compte DSIAwards.</p>
    <h1 class="title">Code de réinitialisation</h1>

    <div class="card">
        <p style="margin:0 0 12px; color:#111;">Utilisez ce code pour sécuriser votre nouveau mot de passe :</p>
        <div class="code">{{ $code }}</div>
    </div>

    <p class="text">Ce code est valable pendant 15 minutes. Si vous n'avez pas demandé cette réinitialisation, ignorez simplement cet email.</p>
    <a href="{{ config('app.frontend_url') }}" class="button">Retourner sur DSIAwards</a>
@endsection
