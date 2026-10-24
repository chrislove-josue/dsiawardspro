@extends('layouts.app')

@section('title', 'Réinitialiser le mot de passe · DSI Awards')

@section('content')
    <section class="auth-shell">
        <div class="auth-card">
            <div class="auth-logo"><img src="{{ asset('DSI_awardLogo.png') }}" alt="DSI Awards"></div>
            <span class="eyebrow">Récupération du compte</span>
            <h1>Mot de passe oublié ?</h1>
            <p class="muted">Entrez l’adresse email de votre compte pour recevoir un code de réinitialisation.</p>
            @if ($errors->any())
                <div class="flash flash-error" role="alert">{{ $errors->first() }}</div>
            @endif
            <form method="POST" action="{{ route('password.email') }}" class="form-stack">
                @csrf
                <label for="email">Adresse email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus>
                <button class="button button-primary button-full" type="submit">Envoyer le code</button>
            </form>
            <p class="auth-footnote"><a href="{{ route('login') }}">Retour à la connexion</a></p>
        </div>
    </section>
@endsection
