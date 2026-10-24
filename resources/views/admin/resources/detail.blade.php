@extends('layouts.app')

@section('title', $title . ' · DSI Awards')

@section('content')
    <section class="dashboard-shell">
        <div class="page-heading">
            <div>
                <span class="eyebrow">Administration</span>
                <h1>{{ $title }}</h1>
            </div>
            <a class="button button-primary" href="{{ $backUrl }}">Retour aux candidatures</a>
        </div>

        <div class="panel">
            <dl class="admin-detail-grid">
                @foreach ($fields as $label => $value)
                    @if ($value !== null && $value !== '')
                        <div>
                            <dt>{{ $label }}</dt>
                            <dd>{{ is_scalar($value) ? $value : json_encode($value) }}</dd>
                        </div>
                    @endif
                @endforeach
            </dl>
        </div>

        @if ($evaluations->isNotEmpty())
            <div class="panel">
                <h2>Évaluations et présélection</h2>
                @foreach ($evaluations as $evaluation)
                    <article class="submission-summary">
                        <h3>{{ $evaluation->jury?->name ?? 'Évaluation' }}</h3>
                        <p><strong>Note :</strong> {{ $evaluation->total_note ?? $evaluation->decision ?? 'En attente' }}</p>
                        @if ($evaluation->criteria_scores ?? false)
                            <p>{{ json_encode($evaluation->criteria_scores, JSON_UNESCAPED_UNICODE) }}</p>
                        @endif
                        @if ($evaluation->criteria_reviews ?? false)
                            <p>{{ json_encode($evaluation->criteria_reviews, JSON_UNESCAPED_UNICODE) }}</p>
                        @endif
                        @if ($evaluation->commentaire)
                            <p>{{ $evaluation->commentaire }}</p>
                        @endif
                    </article>
                @endforeach
            </div>
        @endif
    </section>
@endsection
