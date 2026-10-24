@extends('layouts.app')

@section('title', 'Nouveau mot de passe · DSI Awards')

@section('content')
    <section class="auth-shell">
        <div class="auth-card">
            <div class="auth-logo"><img src="{{ asset('DSI_awardLogo.png') }}" alt="DSI Awards"></div>
            <span class="eyebrow">Récupération du compte</span>
            <h1>Nouveau mot de passe</h1>
            <p class="muted">Choisissez un nouveau mot de passe pour votre compte.</p>
            @if ($errors->any())
                <div class="flash flash-error" role="alert">{{ $errors->first() }}</div>
            @endif
            <form method="POST" action="{{ route('password.reset.submit') }}" class="form-stack">
                @csrf
                <label for="password">Nouveau mot de passe</label>
                <input id="password" name="password" type="password" minlength="4" maxlength="20"
                       autocomplete="new-password" required autofocus>
                <label for="password_confirmation">Confirmer le mot de passe</label>
                <input id="password_confirmation" name="password_confirmation" type="password"
                       minlength="4" maxlength="20" autocomplete="new-password" required>
                <button class="button button-primary button-full" type="submit">Enregistrer le mot de passe</button>
            </form>
        </div>
    </section>
@endsection
