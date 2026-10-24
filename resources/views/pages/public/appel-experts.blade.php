@extends('layouts.app')

@section('title', $title . ' · DSI Awards')

@section('content')
    @include('pages.public._hero', ['image' => 'images/expert.png', 'imageAlt' => 'Appel à Experts - DSI Awards 2026'])
    <section class="public-content official-page">
        <div class="section-heading">
            <span class="eyebrow">Panels Disponibles</span>
            <h2>Choisissez votre thématique</h2>
            <p>Sélectionnez le panel sur lequel vous souhaitez intervenir et soumettez votre candidature</p>
        </div>
        @if ($panels->isEmpty())
            <div class="empty-state panel official-empty-state">Aucun panel disponible pour le moment.</div>
        @else
            <div class="public-grid">
                @foreach ($panels as $panel)
                    <article class="public-card">
                        <span class="card-mark">Panel</span>
                        <h3>{{ $panel->titre }}</h3>
                        <p>{{ $panel->objectif }}</p>
                        @if (is_array($panel->axes_discussion) && count($panel->axes_discussion))
                            <ul>@foreach ($panel->axes_discussion as $axis)<li>{{ is_string($axis) ? $axis : ($axis['titre'] ?? json_encode($axis)) }}</li>@endforeach</ul>
                        @endif
                    </article>
                @endforeach
            </div>
        @endif

        <div class="expert-benefits">
            <article><span aria-hidden="true">🎯</span><h3>Expertise Reconnue</h3><p>Valorisez votre expérience et vos compétences dans le domaine numérique</p></article>
            <article><span aria-hidden="true">🤝</span><h3>Networking</h3><p>Rencontrez des leaders et décideurs de l’écosystème numérique béninois</p></article>
            <article><span aria-hidden="true">🌟</span><h3>Visibilité</h3><p>Bénéficiez d’une exposition auprès des médias et des professionnels</p></article>
        </div>

        @if ($panels->isNotEmpty())
            <div class="panel public-form-panel" id="candidater">
                <div class="section-heading">
                    <span class="eyebrow">Appel à experts</span>
                    <h2>Déposer une candidature</h2>
                </div>
                <form class="public-form" action="{{ route('public.experts.submit') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <label>Panel
                        <select name="panel_id" required>
                            <option value="">Choisir un panel</option>
                            @foreach ($panels as $panel)
                                <option value="{{ $panel->id }}" @selected(old('panel_id') == $panel->id)>{{ $panel->titre }}</option>
                            @endforeach
                        </select>
                    </label>
                    <label>Nom<input name="nom" value="{{ old('nom') }}" required maxlength="150"></label>
                    <label>Prénom<input name="prenom" value="{{ old('prenom') }}" required maxlength="150"></label>
                    <label>Email<input type="email" name="email" value="{{ old('email') }}" required></label>
                    <label>Téléphone<input name="telephone" value="{{ old('telephone') }}" required></label>
                    <label>Pays<input name="pays" value="{{ old('pays') }}"></label>
                    <label>Ville<input name="ville" value="{{ old('ville') }}"></label>
                    <label>Organisation<input name="organisation" value="{{ old('organisation') }}"></label>
                    <label>Fonction actuelle<input name="fonction_actuelle" value="{{ old('fonction_actuelle') }}"></label>
                    <label>Domaine d’expertise<input name="domaine_expertise" value="{{ old('domaine_expertise') }}"></label>
                    <label>Années d’expérience<input type="number" name="annees_experience" min="0" max="80" value="{{ old('annees_experience') }}"></label>
                    <label>Profil LinkedIn<input type="url" name="linkedin" value="{{ old('linkedin') }}"></label>
                    <label>Site web<input type="url" name="site_web" value="{{ old('site_web') }}"></label>
                    <label>Rôle souhaité
                        <select name="role_souhaite" required>
                            <option value="paneliste" @selected(old('role_souhaite') === 'paneliste')>Panéliste</option>
                            <option value="moderateur" @selected(old('role_souhaite') === 'moderateur')>Modérateur</option>
                        </select>
                    </label>
                    <label>Photo professionnelle<input type="file" name="photo" accept="image/*" required></label>
                    <label>CV (PDF)<input type="file" name="cv" accept="application/pdf"></label>
                    <label class="field-wide">Biographie<textarea name="biographie" rows="4" maxlength="5000">{{ old('biographie') }}</textarea></label>
                    <label class="field-wide">Motivation<textarea name="motivation" rows="4" required maxlength="5000">{{ old('motivation') }}</textarea></label>
                    <button class="button button-primary" type="submit">Envoyer ma candidature</button>
                </form>
            </div>
        @endif

        <div class="panel public-form-panel">
            <div class="section-heading">
                <span class="eyebrow">Keynotes</span>
                <h2>Proposez votre Keynote</h2>
                <p>Partagez votre vision et votre expertise avec l’écosystème numérique béninois à travers une présentation inspirante.</p>
            </div>
            <div class="expert-benefits expert-keynote-benefits">
                <article><span aria-hidden="true">🏢</span><h3>En tant que Sponsor</h3><p>Présentez vos innovations, vos produits ou vos services à un public qualifié de décideurs et professionnels.</p></article>
                <article><span aria-hidden="true">🎤</span><h3>En tant qu’Expert</h3><p>Partagez vos connaissances, vos expériences et vos insights sur les tendances du numérique.</p></article>
            </div>
            <form class="public-form" action="{{ route('public.keynotes.submit') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <label>Titre de l’intervention<input name="titre" value="{{ old('titre') }}" required maxlength="255"></label>
                <label>Type
                    <select name="type" required>
                        <option value="expert">Expert</option>
                        <option value="sponsor">Sponsor</option>
                    </select>
                </label>
                <label>Organisation<input name="organisateur" value="{{ old('organisateur') }}" maxlength="255"></label>
                <label>Nom de l’intervenant<input name="nom_intervenant" value="{{ old('nom_intervenant') }}" required maxlength="255"></label>
                <label>Email<input type="email" name="email" value="{{ old('email') }}" required></label>
                <label>Durée (minutes)<input type="number" name="duree" min="1" max="240" value="{{ old('duree') }}"></label>
                <label class="field-wide">Biographie<textarea name="biographie" rows="3">{{ old('biographie') }}</textarea></label>
                <label>Problématique abordée<textarea name="probleme_aborde" rows="3">{{ old('probleme_aborde') }}</textarea></label>
                <label>Solution présentée<textarea name="solution_presentee" rows="3">{{ old('solution_presentee') }}</textarea></label>
                <label class="field-wide">Photo de l’intervenant<input type="file" name="photo" accept="image/*"></label>
                <button class="button button-primary" type="submit">Envoyer la proposition</button>
            </form>
        </div>
        @include('pages.public._errors')
    </section>
@endsection
