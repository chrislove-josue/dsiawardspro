@extends('layouts.app')

@section('title', 'Vérification · DSI Awards')

@section('content')
    <section class="auth-shell">
        <div class="auth-card">
            <div class="auth-logo">
                <img src="{{ asset('DSI_awardLogo.png') }}" alt="DSI Awards">
            </div>
            <span class="eyebrow">Vérification de sécurité</span>
            <h1>Vérifiez votre connexion</h1>
            @if ($localOtpCode)
                <p class="muted">Le code de vérification est destiné à <strong>{{ $email }}</strong>.</p>
                <div class="flash flash-error" role="status">
                    E-mail non envoyé : le serveur SMTP est inaccessible. Code de développement local :
                    <strong>{{ $localOtpCode }}</strong>
                </div>
            @else
                <p class="muted">Un code à six chiffres a été envoyé à <strong>{{ $email }}</strong>.</p>
            @endif

            @if ($errors->any())
                <div class="flash flash-error" role="alert">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('otp.verify') }}" class="form-stack">
                @csrf
                <label for="code">Code OTP</label>
                <input id="code" name="code" inputmode="numeric" autocomplete="one-time-code"
                       pattern="[0-9]{6}" maxlength="6" placeholder="000000"
                       class="otp-input" required autofocus>
                <button class="button button-primary button-full" type="submit">Valider le code</button>
            </form>

            <form method="POST" action="{{ route('otp.resend') }}" class="resend-form">
                @csrf
                <button class="text-link" type="submit">Renvoyer le code</button>
            </form>
            <p class="auth-footnote">Le code expire après 10 minutes. Vérifiez aussi votre dossier spam.</p>
        </div>
    </section>
@endsection
