@extends('emails.layout')

@section('content')
    <p class="text">Bonjour <strong>{{ $soumission->nomPrenom }}</strong>,</p>
    <h1 class="title">Clarification importante - DSI Awards 2026</h1>

    <p class="text">Nous vous contactons concernant votre candidature aux DSI Awards 2026 dans la catégorie <strong>{{ $soumission->categorie }}</strong>.</p>

    <p class="text">Suite à un précédent courriel de rappel concernant les champs "Lien du site web" et "Lien de la vidéo de démonstration", nous souhaitons vous apporter une précision importante.</p>

    <p class="text">Votre candidature appartient à la famille <strong>"Projets Prometteurs"</strong> (projets en cours de développement). Par conséquent, les champs "Lien du site web" et "Lien de la vidéo de démonstration" sont <strong>optionnels</strong> pour vous.</p>

    <p class="text">Les projets en cours de développement n'ont pas toujours un site web ou une vidéo de démonstration, et c'est tout à fait normal. Votre candidature sera prise en compte et étudiée par notre jury selon les critères de votre catégorie, avec ou sans ces informations.</p>

    <p class="text">Si vous avez déjà rempli ces champs, cela ne pose aucun problème. Si vous ne l'avez pas fait, votre candidature reste parfaitement valide.</p>

    <p class="text">Nous vous prions de nous excuser pour la confusion créée par notre précédent message.</p>

    <p class="text">Nous vous invitons toutefois à effectuer une dernière vérification de votre candidature avant la clôture des soumissions fixée au <strong>jeudi 17 septembre 2026 à 12h00</strong>.</p>

    <p class="text">N'hésitez pas à nous contacter si vous avez des questions.</p>

    <p class="text">Cordialement,<br>
    L'équipe DSI Awards</p>
@endsection
