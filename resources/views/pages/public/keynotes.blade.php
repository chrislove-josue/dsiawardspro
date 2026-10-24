@extends('layouts.app')

@section('title', $title . ' · DSI Awards')

@section('content')
    <section class="keynotes-banner" style="background-image: linear-gradient(90deg, #062f2be8, #062f2b48), url('{{ asset('images/keynote.jpg') }}')">
        <span class="eyebrow">Keynotes</span>
        <h1>{{ $title }}</h1>
        <p>{{ $intro }}</p>
    </section>
    <section class="public-content official-page">
        <div class="section-heading"><h2>Les Keynotes</h2><p>{{ $intro }}</p></div>
        @if ($keynotes->isEmpty())
            <div class="empty-state panel official-empty-state">Les keynotes seront annoncées prochainement.</div>
        @else
            <div class="public-grid">
                @foreach ($keynotes as $keynote)
                    <article class="public-card speaker-card">
                        @if ($keynote->photo_path)
                            <img src="{{ asset('storage/' . $keynote->photo_path) }}" alt="{{ $keynote->nom_intervenant }}" loading="lazy">
                        @else
                            <div class="speaker-placeholder" aria-hidden="true">{{ mb_substr($keynote->nom_intervenant, 0, 1) }}</div>
                        @endif
                        <span class="eyebrow">{{ $keynote->type }}</span>
                        <h3>{{ $keynote->nom_intervenant }}</h3>
                        <p class="muted">{{ $keynote->titre }}</p>
                        @if ($keynote->biographie)<p>{{ $keynote->biographie }}</p>@endif
                    </article>
                @endforeach
            </div>
        @endif
    </section>
@endsection
