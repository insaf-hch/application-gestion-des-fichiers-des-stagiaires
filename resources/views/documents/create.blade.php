<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter un Document</title>
    <link rel="stylesheet" href="{{ asset('css/create.css') }}">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <div class="form-container">
        <div class="header">
            <h1>Ajouter une convention de stage des stagiaires PDF</h1>
        </div>

        <div class="form-content">
            @if (session('success'))
                <div id="success-message" class="success-message">
                    {{ session('success') }}
                </div>
                <script>
                    setTimeout(function() {
                        document.getElementById('success-message').style.display = 'none';
                    }, 2000);
                </script>
            @endif

            @if ($errors->any())
                <div class="error-message">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('documents.store') }}" method="POST" enctype="multipart/form-data" id="document-form">
                @csrf

                <!-- Établissement -->
                <div class="form-group">
                    <label for="title">Établissement :</label>
                    <input type="text" name="title" id="title" required value="{{ old('title') }}">
                </div>

                <!-- Poste -->
                <div class="form-group">
                    <label for="poste">Poste :</label>
                    <select name="poste" id="poste" required onchange="affichermemeInput()">
                        <option value=""></option>
                        <option value="Informatique" {{ old('poste') == 'Informatique' ? 'selected' : '' }}>Informatique</option>
                        <option value="Mécanique" {{ old('poste') == 'Mécanique' ? 'selected' : '' }}>Mécanique</option>
                        <option value="Électrique" {{ old('poste') == 'Électrique' ? 'selected' : '' }}>Électrique</option>
                        <option value="Électromécanique" {{ old('poste') == 'Électromécanique' ? 'selected' : '' }}>Électromécanique</option>
                        <option value="hse" {{ old('poste') == 'hse' ? 'selected' : '' }}>Hse</option>
                        <option value="Autre" {{ old('poste') == 'Autre' ? 'selected' : '' }}>Autre</option>
                    </select>
                </div>

                <!-- Champ "Autre" -->
                <div id="autrePosteInput" class="autre-poste-input" style="display: {{ old('poste') == 'Autre' ? 'block' : 'none' }};">
                    <label for="nouveauPoste">Spécifiez le poste :</label>
                    <input type="text" name="nouveauPoste" id="nouveauPoste" 
                           placeholder="Entrez le nouveau poste" 
                           value="{{ old('nouveauPoste') }}" 
                           onkeypress="ajouterSurEntree(event)">
                    <small style="color: #6c757d;">Appuyez sur Entrée pour ajouter le poste</small>
                </div>

                <!-- Fichier -->
                <div class="form-group">
                    <label for="file">Fichier PDF :</label>
                    <div class="file-input-wrapper">
                        <input type="file" name="file" id="file" accept="application/pdf" required>
                    </div>
                </div>

                <!-- Bouton Ajouter -->
                <div>
                    <button type="submit" class="btn-submit"> <i class="fas fa-plus-circle"></i> Ajouter </button>
                </div>
            </form>

            <!-- Bouton Annuler -->
            <div class="button-group">
                <button type="button" class="btn-cancel" onclick="window.location.href='{{ route('documents.index') }}'">
                    <i class="fas fa-times-circle"></i> Annuler
                </button>
            </div>
        </div>
    </div>

    <script>
    // Affiche ou cache le champ "Autre" selon la sélection du poste
    function affichermemeInput() {
        const select = document.getElementById('poste');
        const autreInput = document.getElementById('autrePosteInput');
        const nouveauPoste = document.getElementById('nouveauPoste');

        if (select.value === 'Autre') {
            autreInput.style.display = 'block';
            nouveauPoste.focus();
        } else {
            autreInput.style.display = 'none';
            nouveauPoste.value = ''; // Réinitialiser le champ
        }
    }

    // Ajoute un nouveau poste à la liste au pressage de la touche "Entrée"
    function ajouterSurEntree(event) {
        if (event.key === 'Enter') {
            event.preventDefault(); // Empêche l'envoi du formulaire

            const input = document.getElementById('nouveauPoste');
            const select = document.getElementById('poste');
            const value = input.value.trim();

            if (value !== "") {
                // Créer une nouvelle option
                const option = document.createElement('option');
                option.value = value;
                option.textContent = value;

                // Ajouter à la liste
                select.appendChild(option);

                // Sélectionner la nouvelle option
                select.value = value;

                // Vider le champ texte
                input.value = "";

                // Masquer le champ "Autre"
                document.getElementById('autrePosteInput').style.display = 'none';
            }
        }
    }

    // Validation côté client du fichier PDF
    document.querySelector('#document-form').addEventListener('submit', function(event) {
        var fileInput = document.getElementById('file');
        if (fileInput.files.length > 0) {
            var file = fileInput.files[0];
            if (file.type !== 'application/pdf') {
                alert('Veuillez télécharger un fichier PDF.');
                event.preventDefault(); // Empêche la soumission du formulaire
            }
        }
    });
    </script>
</body>
</html>
