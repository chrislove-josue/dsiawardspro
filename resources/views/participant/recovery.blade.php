@extends('layouts.app')

@section('title', 'Compléter les pièces · DSI Awards')

@section('content')
    <main class="recovery-shell" id="recovery-app"
          data-endpoint="{{ url('/api/soumission-file-recovery') }}/{{ rawurlencode($token) }}">
        <section class="recovery-card">
            <span class="eyebrow">Lien sécurisé de récupération</span>
            <h1 id="recovery-title">Compléter les pièces de candidature</h1>
            <p id="recovery-intro" class="muted">Vérification du lien sécurisé...</p>
            <div id="recovery-error" class="flash flash-error" role="alert" hidden></div>
            <div id="recovery-success" class="flash flash-success" role="status" hidden></div>
            <div id="recovery-content" hidden>
                <p id="recovery-expiry" class="muted"></p>
                <div class="recovery-missing">
                    <h2>Pièces manquantes à compléter</h2>
                    <ul id="recovery-files"></ul>
                </div>
                <label class="recovery-file-picker" for="recovery-input">
                    Choisir plusieurs fichiers
                    <span>Jusqu’à 5 fichiers par envoi, 10 Mo maximum par fichier et 50 Mo au total. Associez une seule image à la photo et les documents aux pièces demandées.</span>
                    <input id="recovery-input" type="file" multiple>
                </label>
                <div id="recovery-selection" class="recovery-selection"></div>
                <p id="recovery-size" class="muted"></p>
                <button id="recovery-submit" class="button button-primary" type="button" disabled>Envoyer les pièces</button>
            </div>
            <p class="recovery-help">Si vous avez besoin d’aide, répondez au courriel reçu de l’équipe DSI Awards.</p>
        </section>
    </main>

    <script>
        (() => {
            const app = document.getElementById('recovery-app');
            const endpoint = app.dataset.endpoint;
            const title = document.getElementById('recovery-title');
            const intro = document.getElementById('recovery-intro');
            const error = document.getElementById('recovery-error');
            const success = document.getElementById('recovery-success');
            const content = document.getElementById('recovery-content');
            const expiry = document.getElementById('recovery-expiry');
            const fileList = document.getElementById('recovery-files');
            const input = document.getElementById('recovery-input');
            const selection = document.getElementById('recovery-selection');
            const sizeLabel = document.getElementById('recovery-size');
            const submit = document.getElementById('recovery-submit');
            let recovery = null;
            let selectedFiles = [];

            const showError = (message) => {
                error.textContent = message;
                error.hidden = !message;
            };

            const renderRecovery = (data) => {
                recovery = data;
                content.hidden = false;
                intro.textContent = `Bonjour ${data.candidateName}. Pour votre projet « ${data.projectTitle} », transmettez uniquement les pièces listées ci-dessous. Votre candidature et son numéro restent inchangés.`;
                expiry.textContent = `Ce lien expire le ${new Date(data.expiresAt).toLocaleString('fr-FR')}.`;
                fileList.replaceChildren();
                data.files.forEach((file) => {
                    const item = document.createElement('li');
                    item.textContent = `${file.label} — ${file.name}`;
                    fileList.append(item);
                });
                if (!data.files.length) {
                    content.hidden = true;
                    title.textContent = 'Vos fichiers ont bien été reçus';
                    success.textContent = 'Toutes les pièces demandées ont été ajoutées à votre candidature.';
                    success.hidden = false;
                }
            };

            const renderSelection = () => {
                selection.replaceChildren();
                selectedFiles.forEach((file, index) => {
                    const row = document.createElement('label');
                    row.className = 'recovery-selection-row';
                    const name = document.createElement('span');
                    name.textContent = file.name;
                    const target = document.createElement('select');
                    target.required = true;
                    target.setAttribute('aria-label', `Pièce demandée pour ${file.name}`);
                    const placeholder = document.createElement('option');
                    placeholder.value = '';
                    placeholder.textContent = 'Choisir la pièce correspondante';
                    placeholder.disabled = true;
                    target.append(placeholder);
                    recovery.files.forEach((requested) => {
                        const option = document.createElement('option');
                        option.value = String(requested.index);
                        option.textContent = `${requested.label} — ${requested.name}`;
                        option.disabled = requested.type === 'photo'
                            && selectedFiles.some((other, otherIndex) => otherIndex !== index && other.target === requested.index);
                        target.append(option);
                    });
                    target.value = selectedFiles[index].target === null ? '' : String(selectedFiles[index].target);
                    target.addEventListener('change', () => {
                        selectedFiles[index].target = Number(target.value);
                        renderSelection();
                    });
                    row.append(name, target);
                    selection.append(row);
                });
                const total = selectedFiles.reduce((sum, file) => sum + file.size, 0);
                sizeLabel.textContent = `Taille sélectionnée : ${(total / (1024 * 1024)).toFixed(2)} Mo / 50 Mo.`;
                submit.disabled = selectedFiles.length === 0;
            };

            const parseResponse = async (response) => {
                const data = await response.json().catch(() => ({}));
                if (!response.ok) {
                    const messages = Object.values(data.errors || {}).flat();
                    throw new Error([data.message, ...messages].filter(Boolean).join(' ') || `Erreur ${response.status}. Réessayez.`);
                }
                return data;
            };

            input.addEventListener('change', () => {
                selectedFiles = Array.from(input.files || []).map((file) => ({
                    file,
                    name: file.name,
                    size: file.size,
                    type: file.type,
                    target: null,
                }));
                showError('');
                success.hidden = true;

                if (selectedFiles.length > 5) {
                    showError('Vous pouvez sélectionner jusqu’à 5 fichiers par envoi.');
                    selectedFiles = [];
                } else if (selectedFiles.some((file) => file.size > 10 * 1024 * 1024)) {
                    showError('Chaque fichier doit peser 10 Mo maximum.');
                    selectedFiles = [];
                } else if (selectedFiles.reduce((sum, file) => sum + file.size, 0) > 50 * 1024 * 1024) {
                    showError('La taille totale des fichiers dépasse 50 Mo.');
                    selectedFiles = [];
                }

                selectedFiles.forEach((file) => {
                    const firstProject = recovery.files.find((requested) => requested.type === 'project');
                    const firstAvailable = file.type.startsWith('image/')
                        ? recovery.files.find((requested) => requested.type === 'photo') || firstProject
                        : firstProject || recovery.files.find((requested) => requested.type === 'photo');
                    file.target = firstAvailable?.index ?? null;
                });
                input.value = '';
                renderSelection();
            });

            submit.addEventListener('click', async () => {
                if (!recovery || !selectedFiles.length || selectedFiles.some((file) => file.target === null)) {
                    showError('Associez chaque fichier à une pièce demandée.');
                    return;
                }
                const photoTargets = selectedFiles.filter((file) =>
                    recovery.files.find((requested) => requested.index === file.target)?.type === 'photo'
                );
                if (photoTargets.length > 1) {
                    showError('Une seule photo peut être transmise pour la pièce « Photo du candidat ».');
                    return;
                }
                if (selectedFiles.some((file) =>
                    recovery.files.find((requested) => requested.index === file.target)?.type === 'photo'
                    && !file.type.startsWith('image/')
                )) {
                    showError('Le fichier associé à la photo doit être une image.');
                    return;
                }

                submit.disabled = true;
                submit.textContent = 'Envoi des pièces...';
                showError('');
                const form = new FormData();
                selectedFiles.forEach((file, index) => {
                    form.append(`files[${index}]`, file.file);
                    form.append(`requested_indexes[${index}]`, String(file.target));
                });

                try {
                    const result = await parseResponse(await fetch(endpoint, {
                        method: 'POST',
                        headers: { Accept: 'application/json' },
                        body: form,
                        cache: 'no-store',
                    }));
                    success.textContent = result.message || 'Vos pièces ont été reçues.';
                    success.hidden = false;
                    selectedFiles = [];
                    renderSelection();
                    if (result.completed) {
                        content.hidden = true;
                        title.textContent = 'Merci, vos fichiers ont bien été reçus';
                    } else if (result.files) {
                        renderRecovery({ ...recovery, files: result.files });
                    }
                } catch (requestError) {
                    showError(requestError.message || 'L’envoi a échoué. Vérifiez votre connexion et réessayez.');
                } finally {
                    submit.textContent = 'Envoyer les pièces';
                    submit.disabled = selectedFiles.length === 0;
                }
            });

            fetch(endpoint, { headers: { Accept: 'application/json' }, cache: 'no-store' })
                .then(parseResponse)
                .then(renderRecovery)
                .catch((requestError) => {
                    intro.textContent = '';
                    showError(requestError.message || 'Ce lien est invalide ou a expiré. Contactez l’équipe DSI Awards.');
                });
        })();
    </script>
@endsection
