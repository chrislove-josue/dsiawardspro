@extends('layouts.app')

@section('title', $title . ' · DSI Awards')

@section('content')
    @include('pages.public._hero', ['image' => 'images/dsi5.jpg', 'imageAlt' => 'Nos partenaires'])
    <section class="public-content official-page">
        <div class="section-heading">
            <p class="official-lead">L’E-agriculture, catalyseur d’une nouvelle génération d’agriculteurs.</p>
        </div>
        @foreach ($partnerGroups as $groupName => $logos)
            <section class="partner-group">
                <div class="section-heading"><h2>{{ $groupName }}</h2></div>
                <div class="partner-logo-grid">
                    @foreach ($logos as $logo)
                        <div class="partner-logo-card"><img src="{{ asset('images/sponsors/' . $logo) }}" alt="Partenaire des DSI Awards" loading="lazy"></div>
                    @endforeach
                </div>
            </section>
        @endforeach
        <section class="panel public-form-panel official-partner-cta" id="devenir-partenaire">
            <span class="eyebrow">Devenir Partenaire</span>
            <h2>Formulaire de Parrainage</h2>
            <p>Remplissez ce formulaire pour télécharger le dossier de sponsoring 2026</p>
            <a class="button button-gold" href="{{ route('public.parrainage') }}">Accéder au formulaire</a>
            <a class="text-link" href="{{ asset('documents/DOSSIER DE SPONSORING DSI 2026.pdf') }}" target="_blank" rel="noopener">Télécharger le dossier de sponsoring</a>
        </section>
    </section>
@endsection
