@extends('layouts.app')

@section('title', 'Vérifier le code · DSI Awards')

@section('content')
    <section class="auth-shell">
        <div class="auth-card">
            <div class="auth-logo"><img src="{{ asset('DSI_awardLogo.png') }}" alt="DSI Awards"></div>
            <span class="eyebrow">Récupération du compte</span>
            <h1>Vérifiez votre code</h1>
            <p class="muted">Saisissez le code envoyé à <strong>{{ $email }}</strong>.</p>
            @if ($errors->any())
                <div class="flash flash-error" role="alert">{{ $errors->first() }}</div>
            @endif
            <form method="POST" action="{{ route('password.verify.submit') }}" class="form-stack">
                @csrf
                <label for="code">Code de réinitialisation</label>
                <input id="code" name="code" inputmode="numeric" autocomplete="one-time-code"
                       pattern="[0-9]{6}" maxlength="6" class="otp-input" required autofocus>
                <button class="button button-primary button-full" type="submit">Vérifier le code</button>
            </form>
            <p class="auth-footnote"><a href="{{ route('password.request') }}">Demander un autre code</a></p>
        </div>
    </section>
@endsection
