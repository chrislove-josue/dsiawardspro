@extends('emails.layout')

@section('content')
    <p class="text">Bonjour <strong>{{ $candidateName }}</strong>,</p>
    <h1 class="title">Un petit complément à votre candidature</h1>
    <p class="text">Nous vous remercions d’avoir soumis votre candidature <strong>« {{ $projectTitle }} »</strong> aux DSI Awards.</p>
    <p class="text">Lors de la vérification de votre dossier, nous avons constaté que certains fichiers ne sont pas accessibles de notre côté. Nous sommes sincèrement désolés pour ce problème technique et vous remercions par avance de votre aide pour compléter votre dossier.</p>

    <div class="card">
        <p class="text" style="margin-top:0"><strong>Fichiers à transmettre</strong></p>
        <ul style="padding-left:22px;line-height:1.8">
            @foreach ($missingFiles as $file)
                <li>{{ $file['label'] }}@if (!empty($file['name'])) — {{ $file['name'] }}@endif</li>
            @endforeach
        </ul>
        <p class="text" style="margin-bottom:0">Vous pouvez ajouter de 1 à 5 fichiers par demande. Chaque fichier peut peser jusqu’à <strong>10 Mo</strong>, dans la limite de <strong>50 Mo au total</strong>.</p>
    </div>

    <p class="text">Votre candidature est bien conservée : il n’est pas nécessaire de la soumettre à nouveau. Le lien sécurisé ci-dessous est personnel et ne permet que le dépôt des fichiers demandés.</p>
    <p style="text-align:center;margin:28px 0">
        <a href="{{ $recoveryUrl }}" class="button">Déposer mes fichiers</a>
    </p>
    <div class="card" style="background:#fff7ed;border-left-color:#f59e0b">
        <p class="text" style="margin:0"><strong>À noter :</strong> ce lien expirera le <strong>{{ $expiresAt }}</strong>, soit 24 heures après l’envoi de ce courriel. Merci de déposer vos fichiers avant cette échéance.</p>
    </div>
    <p class="text">Si vous avez une question ou rencontrez une difficulté, répondez simplement à ce courriel : nous serons heureux de vous aider.</p>
    <p class="text">Merci pour votre compréhension et votre précieuse collaboration.</p>
    <p class="text">Bien cordialement,<br><strong>L’équipe DSI Awards</strong></p>
@endsection
