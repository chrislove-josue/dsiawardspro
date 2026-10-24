@extends('layouts.app')

@section('title', 'Inscription · DSI Awards')

@section('content')
    <section class="auth-shell">
        <div class="auth-card auth-card-wide">
            <div class="auth-logo">
                <img src="{{ asset('DSI_awardLogo.png') }}" alt="DSI Awards">
            </div>
            <span class="eyebrow">Rejoignez l’événement</span>
            <h1>Créer un compte</h1>
            <p class="muted">Renseignez vos informations pour participer aux DSI Awards.</p>

            @if ($errors->any())
                <div class="flash flash-error" role="alert">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('register.submit') }}" class="form-stack">
                @csrf
                <label for="name">Nom et prénom</label>
                <input id="name" name="name" value="{{ old('name') }}" autocomplete="name" required>

                <label for="telephone">Téléphone</label>
                <input id="telephone" name="telephone" type="tel" value="{{ old('telephone') }}"
                       placeholder="+22998765432" autocomplete="tel" required>

                <label for="email">Adresse email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}"
                       autocomplete="email" required>

                <label for="password">Mot de passe</label>
                <input id="password" name="password" type="password" minlength="4" maxlength="20"
                       autocomplete="new-password" required>

                <label for="password_confirmation">Confirmer le mot de passe</label>
                <input id="password_confirmation" name="password_confirmation" type="password"
                       minlength="4" maxlength="20" autocomplete="new-password" required>

                <button class="button button-primary button-full" type="submit">Créer mon compte</button>
            </form>

            <p class="auth-footnote">Vous avez déjà un compte ? <a href="{{ route('login') }}">Se connecter</a></p>
        </div>
    </section>
@endsection
