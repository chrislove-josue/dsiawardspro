@extends('layouts.app')

@section('title', 'DSI Awards 2026 · Célébrer l’innovation numérique')

@section('content')
    <section class="home-hero" data-hero-carousel aria-label="DSI Awards 2026">
        <div class="home-hero-slides" aria-hidden="true">
            @foreach (['images/dsi.jpg', 'images/dsi-awards.png', 'images/dsi2.jpg', 'images/gala.jpg'] as $index => $image)
                <img class="home-hero-image{{ $index === 0 ? ' is-active' : '' }}" src="{{ asset($image) }}" alt="" @if ($index > 0) loading="lazy" @endif>
            @endforeach
        </div>
        <div class="home-hero-overlay">
            <div class="home-hero-mark">
                <img src="{{ asset('images/Profil.png') }}" alt="DSI Awards Bénin">
            </div>
            <span class="eyebrow">6ème Édition · Save the Date</span>
            <h1><span>DSI Awards</span> <span class="home-hero-year">2026</span></h1>
            <p>6ème édition — Soumettez votre candidature et célébrons l’excellence et l’innovation numérique au Bénin.</p>
            <div class="hero-actions">
                <a class="button button-gold" href="{{ route('public.appel.experts') }}">Appel à Experts <span aria-hidden="true">→</span></a>
                <a class="button button-outline home-hero-outline" href="{{ route('public.categories') }}">Découvrir les catégories <span aria-hidden="true">→</span></a>
            </div>
            <span class="home-hero-date">30 juillet 2026 · Cotonou</span>
        </div>
        <div class="home-hero-indicators" role="group" aria-label="Choisir une image du bandeau">
            @foreach (['Cérémonie', 'DSI Awards', 'Édition', 'Gala'] as $index => $label)
                <button type="button" data-slide-to="{{ $index }}" aria-label="Afficher l’image {{ $label }}" aria-pressed="{{ $index === 0 ? 'true' : 'false' }}" class="{{ $index === 0 ? 'is-active' : '' }}"></button>
            @endforeach
        </div>
        <span class="home-hero-scroll" aria-hidden="true">Défiler <span>↓</span></span>
    </section>

    <div class="home-content">
        <section class="home-about">
            <div>
                <span class="eyebrow">DSI Awards 2026</span>
                <h2>À propos de l’événement</h2>
                <p>Notre pays le Bénin poursuit inexorablement sa marche vers la transformation de sa société en s’appuyant sur les atouts indéniables des technologies du numérique. Depuis 2021, le Club des DSI du Bénin a initié un événement, les trophées de l’innovation et de l’excellence dénommés les DSI AWARDS. C’est une occasion unique dans notre secteur pour célébrer les femmes et les hommes qui s’illustrent de par leur savoir-faire et leur impact positif sur l’évolution des technologies du numérique dans notre pays à travers des distinctions honorifiques.</p>
                <p>Fort du succès des précédentes éditions, le <strong>Club des DSI du Bénin</strong> organise la <strong>sixième édition des DSI AWARDS 2026</strong>. Lancée le <strong>30 juillet 2026</strong> à Cotonou, cette édition met à l’honneur les initiatives, les projets et les acteurs qui contribuent au développement du numérique au Bénin. Les DSI AWARDS 2026 récompenseront, à travers <strong>11 catégories</strong>, les meilleures réalisations au sein de la communauté des DSI, des administrations publiques, des entreprises privées, des fournisseurs de solutions, des acteurs de l’éducation et de la société civile.</p>
                <a class="button button-gold" href="{{ route('public.dossier.presse') }}">En savoir plus</a>
            </div>
            <img src="{{ asset('dsi-awards5.PNG') }}" alt="DSI Awards 2026">
        </section>

        <section class="home-video-section" data-reveal>
            <div class="home-video-copy">
                <span class="eyebrow">DSI Awards 2026</span>
                <h2>L’innovation mérite d’être célébrée.</h2>
                <p>Découvrez l’énergie, les visages et les ambitions qui font vivre la sixième édition des DSI Awards.</p>
            </div>
            <button class="home-video-trigger" type="button" data-video-open aria-label="Lire la vidéo des DSI Awards 2026">
                <img src="{{ asset('dsi-awards5.PNG') }}" alt="Découvrez la vidéo des DSI Awards 2026" loading="lazy">
                <span class="home-video-play" aria-hidden="true">▶</span>
            </button>
        </section>

        <section class="home-section">
            <div class="section-heading">
                <span class="eyebrow">Avantages</span>
                <h2>Pourquoi participer aux DSI Awards ?</h2>
                <p>Rejoignez l’écosystème numérique pour propulser votre vision technologique et connectez-vous avec les leaders de l’innovation au Bénin.</p>
            </div>
            <div class="home-benefit-grid">
                <article><span>01</span><h3>Valoriser son expertise</h3><p>Mettez en lumière vos réalisations et votre contribution au numérique.</p></article>
                <article><span>02</span><h3>Gagner en visibilité</h3><p>Bénéficiez d’une visibilité auprès des décideurs et des médias.</p></article>
                <article><span>03</span><h3>Partager son expérience</h3><p>Partagez votre expérience avec l’écosystème numérique béninois.</p></article>
                <article><span>04</span><h3>Rejoindre une communauté</h3><p>Rencontrez les acteurs engagés dans l’innovation au Bénin.</p></article>
            </div>
        </section>

        <section class="home-section home-categories">
            <div class="section-heading">
                <span class="eyebrow">Catégories</span>
                <h2>Découvrez nos catégories</h2>
                <p>11 catégories prestigieuses pour récompenser l’excellence et propulser l’innovation au cœur de nos territoires.</p>
            </div>
            <div class="home-category-grid">
                @foreach ([
                    ['DSI Innovant', 'Récompense une transformation digitale remarquable', 'dsi_innovant.jpg'],
                    ['Administration Territoriale Intelligente', 'Des services publics rapprochés des citoyens', 'administration_territoriale_intelligente.jpg'],
                    ['Cybersécurité des Territoires', 'Protection des infrastructures numériques', 'cybersecurite_des_territoires.jpg'],
                    ['Inclusion Numérique et Accès Équitable aux Services', 'Un accès équitable aux services numériques', 'inclusion_numerique.jpg'],
                ] as [$name, $description, $image])
                    <article class="home-category-card">
                        <img src="{{ asset('images/categories/' . $image) }}" alt="{{ $name }}" loading="lazy">
                        <div><h3>{{ $name }}</h3><p>{{ $description }}</p></div>
                    </article>
                @endforeach
            </div>
            <div class="official-cta"><a class="button button-outline" href="{{ route('public.categories') }}">Voir toutes les catégories <span aria-hidden="true">→</span></a></div>
        </section>

        <section class="home-expert-call">
            <img src="{{ asset('images/expert.png') }}" alt="Appel à Experts DSI Awards 2026" loading="lazy">
            <div>
                <span class="eyebrow">Appel à Experts</span>
                <h2>Devenez paneliste ou modérateur</h2>
                <p>Participez aux panels DSI Awards 2026 et partagez votre expertise sur les thématiques de l’innovation numérique au Bénin.</p>
                <a class="button button-gold" href="{{ route('public.appel.experts') }}">Découvrir l’appel à experts</a>
            </div>
        </section>

        <section class="home-application-section" data-reveal>
            <div class="home-application-content">
                <span class="home-application-badge">Candidature</span>
                <h2>Soumettez votre candidature</h2>
                <p class="home-application-intro">La soumission de candidature est gratuite pour la 6ème édition des <strong>DSI Awards 2026</strong>. Participez à l’excellence numérique au Bénin.</p>
                <ol class="home-application-steps">
                    <li><span class="home-application-step-number">1</span><div><strong>Choisissez votre catégorie</strong><span>Sélectionnez parmi les 11 catégories disponibles</span></div></li>
                    <li><span class="home-application-step-number">2</span><div><strong>Remplissez le formulaire</strong><span>Complétez les informations sur votre projet</span></div></li>
                    <li><span class="home-application-step-number">3</span><div><strong>Soumettez votre dossier</strong><span>Envoyez votre candidature avant la date limite</span></div></li>
                </ol>
                <div class="home-application-actions">
                    <a class="button button-gold" href="{{ route('participant.submission.create') }}">Candidater en ligne</a>
                    <a class="button home-application-download" href="{{ asset('documents/Dossier de candidature 2026.pdf') }}" target="_blank" rel="noopener noreferrer" download>Télécharger le dossier</a>
                </div>
            </div>
            <aside class="home-application-benefits">
                <div class="home-application-benefits-heading">
                    <h3>Pourquoi candidater ?</h3>
                    <span aria-hidden="true"></span>
                    <p>Rejoignez les leaders de l’innovation numérique</p>
                </div>
                <ul>
                    <li><span aria-hidden="true">✓</span>Valoriser son expertise et ses réalisations</li>
                    <li><span aria-hidden="true">✓</span>Bénéficier d’une visibilité auprès des décideurs et des médias</li>
                    <li><span aria-hidden="true">✓</span>Partager son expérience avec l’écosystème numérique</li>
                    <li><span aria-hidden="true">✓</span>Rejoindre une communauté d’acteurs engagés dans l’innovation</li>
                    <li><span aria-hidden="true">✓</span>Concourir pour une distinction de référence au Bénin</li>
                </ul>
            </aside>
        </section>

        <section class="home-section">
            <div class="section-heading">
                <span class="eyebrow">Lauréats 2025</span>
                <h2>Découvrez nos lauréats de l’édition précédente</h2>
                <p>Félicitations aux gagnants de la 5ème édition des DSI Awards 2025. Ces excellents professionnels ont été récompensés pour leur contribution exceptionnelle à l’innovation numérique au Bénin.</p>
            </div>
            <div class="home-laureate-grid">
                @foreach ([
                    ['Thierry AHOUASSOU', 'DSI INNOVANT', 'ePASS', 'laureat1.jpg', 'description1.jpg'],
                    ['Wilfried GANDAHO', 'ADMINISTRATION INTELLIGENTE', 'Dispositif intégré pour une Administration Publique de proximité 2.0', 'laureat2.jpg', 'description2.jpg'],
                    ['Ramanou BIAOU', 'LEADER DES SERVICES NUMÉRIQUES', 'Spectorly', 'laureat3.jpg', 'description3.jpg'],
                    ['Consola Monsoi Nevinas HODONOU', 'DATA INTELLIGENCE & IA', 'DOXA', 'laureat4.jpg', 'description4.jpg'],
                    ['François LEGBANON', 'ÉDUCATION ET NUMÉRIQUE', 'Digital School', 'laureat5.jpg', 'description5.jpg'],
                    ['Djima Rodolphe FADONOUGBO', 'E-AGRICULTURE', 'BEN AGRO', 'laureat6.jpg', 'description6.jpg'],
                    ['Fawaz MOUSSOUGAN', 'PRODUCTEUR DE CONTENU', 'Africa Cybersecurity Mag', 'laureat7.jpg', 'description7.jpg'],
                    ['Elisé FADE', 'INNOVATION TECHNIQUE ET SCIENTIFIQUE', 'Table Chauffante Néonatale Solaire', 'laureat8.jpg', 'description8.jpg'],
                    ['Consola Monsoi Nevinas HODONOU', 'LEADERSHIP FÉMININ ET INCLUSION NUMÉRIQUE', 'Be Proud And Shine', 'laureat9.jpg', 'description9.jpg'],
                    ['Wilfried GANDAHO', 'COUP DE CŒUR DU PUBLIC', 'Dispositif intégré pour une Administration Publique de proximité 2.0', 'laureat10.jpg', 'description10.jpg'],
                ] as [$name, $category, $project, $portrait, $projectImage])
                    <article class="home-laureate-card" data-flip-card tabindex="0" role="button" aria-pressed="false" aria-label="Découvrir le projet {{ $project }} de {{ $name }}">
                        <div class="home-laureate-card-inner">
                            <div class="home-laureate-face home-laureate-front">
                                <img src="{{ asset('images/' . $portrait) }}" alt="{{ $name }}" loading="lazy">
                                <div><span>{{ $category }}</span><h3>{{ $name }}</h3><p>Survolez pour découvrir le projet</p></div>
                            </div>
                            <div class="home-laureate-face home-laureate-back">
                                <img src="{{ asset('images/' . $projectImage) }}" alt="Projet {{ $project }}" loading="lazy">
                                <div><span>{{ $category }}</span><h3>{{ $project }}</h3><p>{{ $name }}</p></div>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </section>

        <section class="home-section home-sponsors">
            <div class="section-heading">
                <span class="eyebrow">Partenaires 2026</span>
                <h2>Nos Sponsors</h2>
                <p>« L’excellence est une quête collective. Merci à ceux qui rendent cette vision possible. »</p>
            </div>
            <div class="home-sponsor-grid">
                @foreach ([
                    'ASWorldTech.png', 'CELTIIS.jpg', 'veone.png', 'LogoAmbassadedesPays-Bas.jpg',
                    'LogoACMA3.png', 'LogoIFDC.jpg', 'LogoCAREInternational.jpg', 'LogoKITInstitute.jpg',
                    'Fortinet-logo-rgb-black-red.png', 'MTN.png', 'LOGO_CANALBOX.png', 'sfpgroupe.png',
                    'DWT.jpg', 'LOGO_COMTEL_VF.png', 'Isocel.png', 'Grafnet.png', 'NUMEXIO.png',
                    'ASTERIA.jpg', 'BeninData.jpeg', 'Premiumcompany.jpg', 'LogoIZICHANGE.png',
                    '1635933072_Ministere.png', 'MAEP.png',
                ] as $logo)
                    <div><img src="{{ asset('images/sponsors/2025/' . $logo) }}" alt="Partenaire DSI Awards 2026" loading="lazy"></div>
                @endforeach
            </div>
            <p class="home-sponsor-note">Soutenu par les leaders du numérique territorial</p>
            <div class="official-cta"><a class="button button-outline" href="{{ route('public.partenaire') }}">Découvrir nos partenaires</a></div>
        </section>

        <section class="home-faq-section" id="faqs">
            <div class="section-heading">
                <span class="eyebrow">FAQ</span>
                <h2>Questions fréquentes</h2>
                <p>Tout ce que vous devez savoir sur l’événement et les modalités de participation.</p>
            </div>
            <div class="home-faq-list">
                <details>
                    <summary>Qu’est-ce que le DSI AWARDS ?</summary>
                    <p>Après le succès des précédentes éditions des DSI AWARDS, le Club DSI BENIN s’engage pour une nouvelle édition de l’événement. DSI Club veut rassembler les Décideurs des Systèmes d’Information du Bénin autour d’une compétition de présentation de projets numériques, de distinctions et d’activités connexes, de réseautage et d’une soirée de gala.</p>
                </details>
                <details>
                    <summary>Qui peut participer ?</summary>
                    <p>Toute entreprise publique ou privée, agence gouvernementale ou personne physique intervenant dans le domaine du numérique et de la digitalisation peut postuler dans l’une des catégories. Le dossier de candidature est à soumettre sur le site web.</p>
                </details>
                <details open>
                    <summary>Quelles sont les conditions de participation ?</summary>
                    <p>Afin de préparer votre demande, veuillez respecter les critères d’éligibilité ci-dessous. Les dossiers incomplets ne seront pas présentés au jury et toute candidature ne répondant pas aux critères énoncés ne sera pas prise en considération pour l’attribution d’un prix.</p>
                    <ol>
                        <li>Être de nationalité béninoise.</li>
                        <li>Être un acteur de l’écosystème numérique à titre individuel, professionnel (privé ou public) ou associatif.</li>
                        <li>Avoir une ancienneté de trois ans minimum dans le domaine du numérique (uniquement pour les DSI).</li>
                        <li>Pouvoir apporter une preuve matérielle et récente qui supporte la candidature.</li>
                    </ol>
                </details>
                <details>
                    <summary>Comment soumettre une candidature ?</summary>
                    <p>Créez un compte, connectez-vous à votre espace personnel et cliquez sur « Soumettre ma candidature » pour accéder au formulaire.</p>
                    <a href="{{ route('public.candidature') }}">Découvrir le parcours candidat</a>
                </details>
                <details>
                    <summary>Je suis à l’extérieur du Bénin, mais je suis béninois(e). Puis-je participer ?</summary>
                    <p>Pour toute question sur les modalités de participation, contactez l’équipe des DSI Awards.</p>
                </details>
                <details>
                    <summary>Quels sont les frais de dossier ?</summary>
                    <p>La soumission de candidature est gratuite.</p>
                </details>
                <details>
                    <summary>Quelle est la date de clôture des candidatures ?</summary>
                    <p>Les inscriptions sont ouvertes du 30 juillet au 10 septembre 2026.</p>
                </details>
                <details>
                    <summary>Comment savoir si ma candidature est sélectionnée ?</summary>
                    <p>Les candidatures sont examinées selon les critères d’éligibilité. Les candidats retenus sont informés par l’équipe des DSI Awards et les résultats sont communiqués lors de la cérémonie de remise des trophées.</p>
                </details>
            </div>
            <p class="home-faq-contact">Vous ne trouvez pas votre réponse ? <a href="{{ route('public.contact') }}">Contactez notre équipe support</a></p>
        </section>
    </div>

    <dialog class="home-video-dialog" data-video-dialog aria-label="Vidéo des DSI Awards 2026">
        <form method="dialog"><button class="home-video-close" aria-label="Fermer la vidéo">×</button></form>
        <video controls playsinline preload="none" data-video-player>
            <source src="{{ asset('videos/dsi-awards-2026.mp4') }}" type="video/mp4">
            Votre navigateur ne prend pas en charge la lecture vidéo.
        </video>
    </dialog>
@endsection
