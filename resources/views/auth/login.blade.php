@extends('layouts.app')

@section('title', 'Connexion · DSI Awards')

@section('content')
    <section class="auth-shell">
        <div class="auth-card">
            <div class="auth-logo">
                <img src="{{ asset('DSI_awardLogo.png') }}" alt="DSI Awards">
            </div>
            <span class="eyebrow">Espace participant</span>
            <h1>Connexion</h1>
            <p class="muted">Entrez vos identifiants pour recevoir votre code de vérification.</p>

            @if ($errors->any())
                <div class="flash flash-error" role="alert">{{ $errors->first() }}</div>
            @endif

            <form id="login-form" method="POST" action="{{ route('login.submit') }}" class="form-stack">
                @csrf
                <input id="captcha-token" name="captcha" type="hidden" value="">
                <label for="email">Adresse email</label>
                <input id="email" name="email" type="email" autocomplete="username"
                       value="{{ old('email') }}" placeholder="votre@email.com" required autofocus>

                <label for="password">Mot de passe</label>
                <input id="password" name="password" type="password" autocomplete="current-password"
                       placeholder="Votre mot de passe" required>

                <a class="text-link forgot-link" href="{{ route('password.request') }}">Mot de passe oublié ?</a>

                @if (config('services.recaptcha.site_key'))
                    <div class="captcha-container">
                        <div class="g-recaptcha"
                             data-sitekey="{{ config('services.recaptcha.site_key') }}"
                             data-callback="onLoginCaptcha"
                             data-expired-callback="onLoginCaptchaExpired"></div>
                    </div>
                    <p id="captcha-error" class="flash flash-error" role="alert" hidden>
                        Veuillez valider le reCAPTCHA avant de continuer.
                    </p>
                    <script>
                        window.onLoginCaptcha = function (token) {
                            document.getElementById('captcha-token').value = token;
                            document.getElementById('captcha-error').hidden = true;
                        };

                        window.onLoginCaptchaExpired = function () {
                            document.getElementById('captcha-token').value = '';
                        };

                        document.getElementById('login-form').addEventListener('submit', function (event) {
                            if (!document.getElementById('captcha-token').value) {
                                event.preventDefault();
                                document.getElementById('captcha-error').hidden = false;
                            }
                        });
                    </script>
                    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
                @endif

                <button class="button button-primary button-full" type="submit">Se connecter</button>
            </form>

            <p class="auth-footnote">Pas encore de compte ? <a href="{{ route('register') }}">S’inscrire</a></p>
        </div>
    </section>
@endsection
