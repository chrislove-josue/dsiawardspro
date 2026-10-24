@extends('layouts.app')

@section('title', $title . ' · DSI Awards')

@section('content')
    @include('pages.public._hero', ['image' => 'images/dsi7.jpg', 'imageAlt' => 'Devenir partenaire des DSI Awards'])
    <section class="public-content official-page">
        <div class="panel public-form-panel official-partner-form" id="devenir-partenaire">
            <div class="section-heading">
                <span class="eyebrow">Parrainage</span>
                <h2>Formulaire de Parrainage</h2>
                <p>Remplissez ce formulaire pour télécharger le dossier de sponsoring 2026</p>
            </div>
            <form class="public-form" action="{{ route('public.parrainage.submit') }}" method="POST">
                @csrf
                <label>Nom *<input name="nom" value="{{ old('nom') }}" required maxlength="100"></label>
                <label>Prénom *<input name="prenom" value="{{ old('prenom') }}" required maxlength="100"></label>
                <label>Email *<input type="email" name="email" value="{{ old('email') }}" required></label>
                <label>Téléphone *<input name="numero" value="{{ old('numero') }}" required maxlength="255"></label>
                <label class="field-wide">Entreprise *<input name="entreprise" value="{{ old('entreprise') }}" required maxlength="255"></label>
                <button class="button button-primary" type="submit">Envoyer</button>
            </form>
            <a class="text-link" href="{{ asset('documents/DOSSIER DE SPONSORING DSI 2026.pdf') }}" target="_blank" rel="noopener">Consulter le dossier de sponsoring 2026</a>
        </div>
        @include('pages.public._errors')
    </section>
@endsection
