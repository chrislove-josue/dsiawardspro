@extends('layouts.app')

@section('title', $title . ' · DSI Awards')

@section('content')
    <section class="public-hero">
        <div class="public-hero-copy">
            <span class="eyebrow">{{ $eyebrow }}</span>
            <h1>{{ $title }}</h1>
            <p>{{ $intro }}</p>
            <div class="hero-actions">
                @if (in_array($slug, ['candidature', 'soumissionner'], true))
                    <a class="button button-primary" href="{{ route('login') }}">Accéder à mon espace</a>
                    <a class="button button-outline" href="{{ route('register') }}">Créer un compte</a>
                @elseif ($slug === 'participer')
                    @auth
                        <a class="button button-primary" href="#inscription">Choisir un programme</a>
                    @else
                        <a class="button button-primary" href="{{ route('login') }}">Se connecter pour participer</a>
                    @endauth
                @elseif ($slug === 'appel-experts')
                    <a class="button button-primary" href="#candidater">Proposer ma candidature</a>
                @elseif ($slug === 'parrainage' || $slug === 'partenaire')
                    <a class="button button-primary" href="#devenir-partenaire">Devenir partenaire</a>
                @elseif ($slug === 'contact')
                    <a class="button button-primary" href="#message">Envoyer un message</a>
                @elseif ($slug === 'categories')
                    <a class="button button-primary" href="{{ route('participant.submission.create') }}">Soumettre une candidature</a>
                @endif
            </div>
        </div>
        <div class="public-hero-art">
            <img src="{{ asset('images/DSI_3ed17.jpeg') }}" alt="DSI Awards">
        </div>
    </section>

    <section class="public-content">
        @if (in_array($slug, ['categories', 'candidature', 'soumissionner'], true))
            <div class="section-heading">
                <span class="eyebrow">Édition 2026</span>
                <h2>Catégories ouvertes</h2>
                <p>Les catégories et tarifs sont chargés depuis la base de données du projet.</p>
            </div>
            @if ($categories->isEmpty())
                <div class="empty-state panel">Aucune catégorie active n’est disponible pour le moment.</div>
            @else
                <div class="public-grid">
                    @foreach ($categories as $category)
                        <article class="public-card category-card">
                            <span class="card-mark">DSI</span>
                            <h3>{{ $category->nom }}</h3>
                            <p>Candidatez pour valoriser votre projet et son impact numérique.</p>
                            @if ($category->prix !== null)
                                <strong class="price">{{ number_format((float) $category->prix, 0, ',', ' ') }} FCFA</strong>
                            @endif
                        </article>
                    @endforeach
                </div>
            @endif
        @elseif ($slug === 'appel-experts')
            <div class="section-heading">
                <span class="eyebrow">Thématiques 2026</span>
                <h2>Panels ouverts aux candidatures</h2>
            </div>
            @forelse ($panels as $panel)
                <article class="public-card detail-card">
                    <h3>{{ $panel->titre }}</h3>
                    <p>{{ $panel->objectif }}</p>
                    @if (is_array($panel->axes_discussion) && count($panel->axes_discussion))
                        <h4>Axes de discussion</h4>
                        <ul>
                            @foreach ($panel->axes_discussion as $axis)
                                <li>{{ is_string($axis) ? $axis : ($axis['titre'] ?? json_encode($axis)) }}</li>
                            @endforeach
                        </ul>
                    @endif
                </article>
            @empty
                <div class="empty-state panel">Aucun panel actif n’est disponible.</div>
            @endforelse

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
                    <label>Organisation<input name="organisation" value="{{ old('organisation') }}"></label>
                    <label>Fonction actuelle<input name="fonction_actuelle" value="{{ old('fonction_actuelle') }}"></label>
                    <label>Rôle souhaité
                        <select name="role_souhaite" required>
                            <option value="paneliste">Panéliste</option>
                            <option value="moderateur">Modérateur</option>
                        </select>
                    </label>
                    <label>Photo professionnelle<input type="file" name="photo" accept="image/*" required></label>
                    <label>CV (PDF)<input type="file" name="cv" accept="application/pdf"></label>
                    <label class="field-wide">Motivation<textarea name="motivation" rows="4" required>{{ old('motivation') }}</textarea></label>
                    <button class="button button-primary" type="submit">Envoyer ma candidature</button>
                </form>
            </div>
            <div class="panel public-form-panel">
                <div class="section-heading">
                    <span class="eyebrow">Proposition de keynote</span>
                    <h2>Proposer une intervention</h2>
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
        @elseif ($slug === 'panels')
            <div class="section-heading">
                <span class="eyebrow">Édition 2026</span>
                <h2>Les sujets de discussion</h2>
            </div>
            <div class="public-grid">
                @forelse ($panels as $panel)
                    <article class="public-card">
                        <span class="card-mark">PANEL</span>
                        <h3>{{ $panel->titre }}</h3>
                        <p>{{ $panel->objectif }}</p>
                    </article>
                @empty
                    <div class="empty-state panel">Aucun panel actif n’est disponible pour le moment.</div>
                @endforelse
            </div>
        @elseif ($slug === 'keynotes')
            <div class="section-heading">
                <span class="eyebrow">Intervenants confirmés</span>
                <h2>Les voix de l’innovation</h2>
            </div>
            <div class="public-grid">
                @forelse ($keynotes as $keynote)
                    <article class="public-card speaker-card">
                        @if ($keynote->photo_path)
                            <img src="{{ asset('storage/' . $keynote->photo_path) }}" alt="{{ $keynote->nom_intervenant }}">
                        @else
                            <div class="speaker-placeholder" aria-hidden="true">{{ mb_substr($keynote->nom_intervenant, 0, 1) }}</div>
                        @endif
                        <span class="eyebrow">{{ $keynote->type }}</span>
                        <h3>{{ $keynote->nom_intervenant }}</h3>
                        <p class="muted">{{ $keynote->titre }}</p>
                        @if ($keynote->biographie)
                            <p>{{ $keynote->biographie }}</p>
                        @endif
                    </article>
                @empty
                    <div class="empty-state panel">Les intervenants seront annoncés prochainement.</div>
                @endforelse
            </div>
        @elseif ($slug === 'programme' || $slug === 'participer')
            <div class="section-heading" id="inscription">
                <span class="eyebrow">Programmes disponibles</span>
                <h2>Choisissez votre formule</h2>
            </div>
            @if ($programmes->isEmpty())
                <div class="empty-state panel">Aucun programme n’est actuellement ouvert aux participants.</div>
            @else
                <div class="public-grid">
                    @foreach ($programmes as $programme)
                        <article class="public-card">
                            <span class="card-mark">{{ $programme->periode ?: 'DSI Awards 2026' }}</span>
                            <h3>{{ $programme->title }}</h3>
                            @if ($programme->detail)
                                <p>{{ $programme->detail }}</p>
                            @endif
                            @if ($slug === 'participer' && auth()->check())
                                <label class="program-choice">
                                    <input type="checkbox" name="programme_ids[]" value="{{ $programme->id }}" form="participation-form">
                                    <span>Choisir ce programme</span>
                                </label>
                            @elseif ($slug === 'participer')
                                <a class="text-link" href="{{ route('login') }}">Connectez-vous pour choisir ce programme</a>
                            @endif
                            <div class="price-lines">
                                @if ($programme->prix_solo !== null)<span>Solo <strong>{{ number_format((float) $programme->prix_solo, 0, ',', ' ') }} FCFA</strong></span>@endif
                                @if ($programme->prix_couple !== null)<span>Couple <strong>{{ number_format((float) $programme->prix_couple, 0, ',', ' ') }} FCFA</strong></span>@endif
                            </div>
                        </article>
                    @endforeach
                </div>
                @if ($slug === 'participer' && auth()->check())
                    <div class="panel public-form-panel">
                        <h2>Enregistrer ma participation</h2>
                        <form class="public-form" id="participation-form" action="{{ route('public.participation.submit') }}" method="POST">
                            @csrf
                            <label>Profil
                                <select name="profil" required>
                                    <option value="Non membre">Non membre</option>
                                    <option value="Membre">Membre DSI</option>
                                    <option value="Sponsor">Sponsor</option>
                                </select>
                            </label>
                            <label>Nom du sponsor<input name="nom_sponsor" maxlength="100"></label>
                            <label>Formule<input name="formule" maxlength="100"></label>
                            <fieldset class="field-wide program-options">
                                <legend>Programmes souhaités</legend>
                                @foreach ($programmes as $programme)
                                    <label><input type="checkbox" name="programme_ids[]" value="{{ $programme->id }}"> {{ $programme->title }}</label>
                                @endforeach
                            </fieldset>
                            <button class="button button-primary" type="submit">Confirmer ma participation</button>
                        </form>
                    </div>
                @endif
            @endif
        @elseif ($slug === 'parrainage' || $slug === 'partenaire')
            <div class="partnership-intro panel">
                <span class="eyebrow">Construisons ensemble</span>
                <h2>Associez votre marque à l’innovation</h2>
                <p>Participez à la promotion des talents, des projets numériques et de l’écosystème technologique béninois.</p>
                <div class="benefit-row"><span>Visibilité</span><span>Rencontres professionnelles</span><span>Impact numérique</span></div>
            </div>
            @if ($slug === 'partenaire' && $sponsorLogos->isNotEmpty())
                <div class="partner-logos" aria-label="Partenaires des DSI Awards">
                    @foreach ($sponsorLogos as $logo)
                        <img src="{{ asset('images/sponsors/' . $logo) }}" alt="Partenaire des DSI Awards">
                    @endforeach
                </div>
            @endif
            <div class="panel public-form-panel" id="devenir-partenaire">
                <div class="section-heading">
                    <span class="eyebrow">Parrainage</span>
                    <h2>Demander un échange</h2>
                </div>
                <form class="public-form" action="{{ route('public.parrainage.submit') }}" method="POST">
                    @csrf
                    <label>Nom<input name="nom" value="{{ old('nom') }}" required maxlength="100"></label>
                    <label>Prénom<input name="prenom" value="{{ old('prenom') }}" required maxlength="100"></label>
                    <label>Email<input type="email" name="email" value="{{ old('email') }}" required></label>
                    <label>Entreprise<input name="entreprise" value="{{ old('entreprise') }}" required maxlength="255"></label>
                    <label class="field-wide">Téléphone<input name="numero" value="{{ old('numero') }}" required maxlength="255"></label>
                    <button class="button button-primary" type="submit">Être recontacté</button>
                </form>
            </div>
        @elseif ($slug === 'contact')
            <div class="contact-layout">
                <aside class="public-card contact-info">
                    <span class="eyebrow">DSI Awards</span>
                    <h2>Parlons de votre projet</h2>
                    <p>Notre équipe peut vous renseigner sur les candidatures, le programme et les partenariats.</p>
                    <a href="mailto:{{ config('mail.from.address') }}">{{ config('mail.from.address') }}</a>
                </aside>
                <div class="panel public-form-panel" id="message">
                    <form class="public-form" action="{{ route('public.contact.submit') }}" method="POST">
                        @csrf
                        <label>Nom complet<input name="name" value="{{ old('name') }}" required maxlength="150"></label>
                        <label>Email<input type="email" name="email" value="{{ old('email') }}" required></label>
                        <label class="field-wide">Objet<input name="subject" value="{{ old('subject') }}" required maxlength="180"></label>
                        <label class="field-wide">Message<textarea name="message" rows="6" required maxlength="5000">{{ old('message') }}</textarea></label>
                        <button class="button button-primary" type="submit">Envoyer le message</button>
                    </form>
                </div>
            </div>
        @elseif ($slug === 'vote')
            <div class="flash flash-error" role="status">Le vote est actuellement fermé. Aucun vote ni paiement ne sera accepté depuis cette page.</div>
            <div class="public-grid">
                @forelse ($nominees as $nominee)
                    <article class="public-card nominee-card">
                        @if ($nominee->soumission?->photo)
                            <img src="{{ asset('storage/' . $nominee->soumission->photo) }}" alt="{{ $nominee->soumission->nomPrenom }}">
                        @endif
                        <span class="eyebrow">{{ $nominee->categorie->nom ?? 'Candidat' }}</span>
                        <h3>{{ $nominee->soumission?->nomPrenom ?? 'Candidat' }}</h3>
                        @if ($nominee->soumission?->titreProjet)<p>{{ $nominee->soumission->titreProjet }}</p>@endif
                        <p class="muted">Code : {{ $nominee->code }} · {{ number_format((int) $nominee->nombre_vote) }} votes</p>
                    </article>
                @empty
                    <div class="empty-state panel">Aucun candidat n’est publié pour le moment.</div>
                @endforelse
            </div>
        @elseif ($slug === 'edition')
            <div class="public-grid edition-grid">
                @foreach ([
                    ['title' => 'Cinquième édition', 'edition' => '2025'],
                    ['title' => 'Quatrième édition', 'edition' => '2024'],
                    ['title' => 'Troisième édition', 'edition' => '2023'],
                    ['title' => 'Deuxième édition', 'edition' => '2022'],
                    ['title' => 'Première édition', 'edition' => '2021'],
                ] as $edition)
                    <article class="public-card">
                        <span class="card-mark">{{ $edition['edition'] }}</span>
                        <h3>{{ $edition['title'] }}</h3>
                        <p>Une édition consacrée aux acteurs et aux initiatives qui font avancer le numérique.</p>
                    </article>
                @endforeach
            </div>
        @elseif ($slug === 'dossier-presse')
            <div class="public-grid">
                <article class="public-card">
                    <span class="card-mark">PRESSE</span>
                    <h3>Dossier de presse officiel</h3>
                    <p>Consultez et téléchargez le dossier de présentation des DSI Awards 2026.</p>
                    <a class="button button-primary" href="{{ asset('documents/Dossier de presse - DSI 26.pdf') }}" target="_blank" rel="noopener">Ouvrir le dossier</a>
                </article>
                <article class="public-card">
                    <span class="card-mark">CANDIDATURE</span>
                    <h3>Dossier de candidature</h3>
                    <p>Retrouvez les informations utiles à la préparation de votre dossier.</p>
                    <a class="button button-outline" href="{{ asset('documents/Dossier de candidature 2026.pdf') }}" target="_blank" rel="noopener">Télécharger le dossier</a>
                </article>
            </div>
        @elseif ($slug === 'test')
            <div class="panel">
                <h2>Les paiements sont gérés depuis le parcours participant</h2>
                <p class="muted">Aucune transaction de test n’est lancée ici afin d’éviter tout débit accidentel.</p>
                <a class="button button-primary" href="{{ route('public.participer') }}">Voir les programmes</a>
            </div>
        @elseif ($slug === 'ma-candidature' || $slug === 'modifier-candidature')
            <div class="panel">
                <h2>Retrouver mon espace candidat</h2>
                <p class="muted">L’accès aux dossiers est réservé à leur propriétaire.</p>
                <div class="hero-actions">
                    <a class="button button-primary" href="{{ route('login') }}">Connexion</a>
                    <a class="button button-outline" href="{{ route('participant.submission.create') }}">Soumettre une candidature</a>
                </div>
            </div>
        @else
            <div class="public-grid">
                <article class="public-card">
                    <span class="card-mark">DSI AWARDS 2026</span>
                    <h2>Innovation, expertise et transformation numérique</h2>
                    <p>Les DSI Awards rassemblent les organisations et les talents qui conçoivent les solutions numériques de demain.</p>
                    <a class="button button-primary" href="{{ route('public.programme') }}">Découvrir le programme</a>
                </article>
                <article class="public-card">
                    <span class="card-mark">PARTICIPER</span>
                    <h2>Votre contribution compte</h2>
                    <p>Participez aux échanges, candidatez ou rejoignez les experts de cette édition.</p>
                    <a class="button button-outline" href="{{ route('public.appel.experts') }}">Rejoindre les experts</a>
                </article>
            </div>
        @endif

        @if ($errors->any())
            <div class="flash flash-error" role="alert">
                <strong>Vérifiez les informations saisies :</strong>
                <ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            </div>
        @endif
    </section>
@endsection
