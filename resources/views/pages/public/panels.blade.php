@extends('layouts.app')

@section('title', $title . ' · DSI Awards')

@section('content')
    @include('pages.public._hero', ['image' => 'images/expert.png', 'imageAlt' => 'Panels DSI Awards 2026'])
    <section class="public-content official-page">
        <div class="section-heading"><h2>Découvrez nos thématiques de panels</h2></div>
        @if ($panels->isEmpty())
            <div class="empty-state panel official-empty-state">Aucun panel disponible pour le moment.</div>
        @else
            <div class="public-grid">
                @foreach ($panels as $panel)
                    <article class="public-card detail-card">
                        <span class="card-mark">PANEL</span>
                        <h3>{{ $panel->titre }}</h3>
                        <p>{{ $panel->objectif }}</p>
                        @if (is_array($panel->axes_discussion) && count($panel->axes_discussion))
                            <ul>@foreach ($panel->axes_discussion as $axis)<li>{{ is_string($axis) ? $axis : ($axis['titre'] ?? json_encode($axis)) }}</li>@endforeach</ul>
                        @endif
                    </article>
                @endforeach
            </div>
        @endif
        <a class="button button-primary" href="{{ route('public.appel.experts') }}">Devenir paneliste ou modérateur</a>
    </section>
@endsection
