@extends('layouts.app')

@section('title', $title . ' · DSI Awards')

@section('content')
    @include('pages.public._hero', ['image' => 'images/laureat7.jpg', 'imageAlt' => 'Programme DSI Awards 2026'])
    <section class="public-content official-page programme-page">
        <div class="section-heading">
            <h2>Programme – DSI Awards 2026</h2>
            <p>Découvrez le calendrier complet de la 6ème édition des DSI Awards.</p>
        </div>
        @if ($programmes->isEmpty())
            <div class="empty-state panel official-empty-state">Aucun programme disponible pour le moment.</div>
        @else
            <div class="public-grid">
                @foreach ($programmes as $programme)
                    <article class="public-card programme-card">
                        <span class="card-mark">{{ $programme->periode ?: 'DSI Awards 2026' }}</span>
                        <h3>{{ $programme->title }}</h3>
                        @if ($programme->detail)<p>{{ $programme->detail }}</p>@endif
                        <div class="price-lines">
                            @if ($programme->prix_solo !== null)<span>Solo <strong>{{ number_format((float) $programme->prix_solo, 0, ',', ' ') }} FCFA</strong></span>@endif
                            @if ($programme->prix_couple !== null)<span>Couple <strong>{{ number_format((float) $programme->prix_couple, 0, ',', ' ') }} FCFA</strong></span>@endif
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </section>
@endsection
