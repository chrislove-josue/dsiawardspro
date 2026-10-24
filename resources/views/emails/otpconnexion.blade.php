@extends('emails.layout')

@section('content')
    <p class="text">Une tentative de connexion a été enregistrée pour votre compte DSIAwards.</p>
    <h1 class="title">Votre code de connexion</h1>

    <div class="card">
        <p style="margin:0 0 12px; color:#111;">Saisissez le code ci-dessous pour confirmer votre identité :</p>
        <div class="code">{{ $code }}</div>
    </div>

    <p class="text">Ce code expire dans 10 minutes. Si vous n'avez pas initié cette demande, vous pouvez ignorer ce message.</p>
    <a href="{{ config('app.frontend_url') }}" class="button">Accéder à DSIAwards</a>
@endsection
