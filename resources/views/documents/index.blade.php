<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des conventions de stage</title>
    <link rel="stylesheet" href="{{ asset('css/index.css') }}">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">

</head>
<body>
    
    <div class="container">
        <div class="header">
            <div class="header-content">
                <h1><i class="fas fa-file-contract"></i> Liste des conventions de stage</h1>
                <p>Gestion des documents de stage des stagiaires</p>
            </div>
        </div>
<!-- Cartes Statistiques -->
<div class="stats-container" style="display:flex; gap:20px; margin-bottom:20px; flex-wrap:wrap;">
    
    <!-- Carte Documents Totaux -->
    <div class="stat-card" style="flex:1; min-width:200px; background:#fff; border-radius:10px; padding:20px; text-align:center; box-shadow:0 4px 6px rgba(0,0,0,0.1); border-left:5px solid #28a745;">
        <div class="stat-number" style="font-size:2rem; font-weight:bold; color:#28a745;">
            {{ $documents->count() }}
        </div>
        <div class="stat-label" style="color:#555;">Documents totaux</div>
    </div>

    <!-- Carte Postes Actifs avec menu -->
    <div class="stat-card clickable" onclick="togglePostesDropdown()" style="flex:1; min-width:200px; background:#fff; border-radius:10px; padding:20px; text-align:center; box-shadow:0 4px 6px rgba(0,0,0,0.1); border-left:5px solid #17a2b8; position:relative; cursor:pointer;">
        <div class="stat-number" style="font-size:2rem; font-weight:bold; color:#17a2b8;">
            {{ $documents->pluck('poste')->filter()->unique()->count() }}
        </div>
        <div class="stat-label" style="color:#555;">Postes actifs <i class="fas fa-chevron-down" style="font-size:0.9rem;"></i></div>

        <!-- Menu déroulant -->
        <div id="postesDropdown" style="display:none; position:absolute; top:100%; left:0; background:#fff; box-shadow:0 4px 6px rgba(0,0,0,0.2); border-radius:8px; margin-top:5px; padding:10px; width:100%; text-align:left; z-index:9999;">
            @foreach ($documents->groupBy('poste') as $poste => $docs)
                @if($poste)
                    <div onclick="filterByPoste('{{ addslashes($poste) }}')" style="padding:5px 10px; border-bottom:1px solid #eee; display:flex; justify-content:space-between; cursor:pointer;">
                        <span>{{ $poste }}</span>
                        <span style="font-weight:bold; color:#17a2b8;">{{ $docs->count() }}</span>
                    </div>
                @endif
            @endforeach
        </div>
    </div>

</div>

<script>
// Afficher / cacher le menu des postes
function togglePostesDropdown() {
    const dropdown = document.getElementById('postesDropdown');
    dropdown.style.display = (dropdown.style.display === 'none' || dropdown.style.display === '') ? 'block' : 'none';
}

// Fermer le menu si on clique ailleurs
document.addEventListener('click', function(event) {
    const card = document.querySelector('.stat-card.clickable');
    const dropdown = document.getElementById('postesDropdown');
    if (!card.contains(event.target)) {
        dropdown.style.display = 'none';
    }
});

// Filtrer par poste
function filterByPoste(poste) {
    const rows = document.querySelectorAll('.documents-table tbody tr');
    rows.forEach(row => {
        const posteCell = row.querySelector('.position-tag');
        if (posteCell && posteCell.textContent.trim() === poste) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
    // Fermer le menu après sélection
    document.getElementById('postesDropdown').style.display = 'none';
}
</script>


        <div class="top-actions" style="margin-bottom:20px; display:flex; justify-content:space-between; flex-wrap:wrap; gap:10px;">
            <a href="{{ route('documents.create') }}" class="add-file-btn">
                <i class="fas fa-plus"></i> Ajouter une convention
            </a>

            <div class="search-container">
                <input type="text" class="search-input" placeholder="Rechercher..." />
                <button class="search-btn"><i class="fas fa-search"></i></button>
            </div>
        </div>


        <div class="table-container">
            <table class="documents-table">
                <thead>
                    <tr>
                        <th>N°</th>
                        <th>Établissement</th>
                        <th>Poste</th>
                        <th>Fichier</th>
                        <th>Modifié le</th>
                        <th>Taille</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($documents as $index => $document)
                        <tr>
                            <td><div class="row-number">{{ $index + 1 }}</div></td>
                            <td><span class="title-tag">{{ $document->title }}</span></td>
                            <td><span class="position-tag">{{ $document->poste }}</span></td>
                            <td>
                                <a href="{{ asset('storage/' . $document->file_path) }}" target="_blank" class="view-link" rel="noopener noreferrer">
                                    <i class="fas fa-eye"></i> Voir
                                </a>
                            </td>
                            <td><span class="date-modified">{{ $document->updated_at->format('d/m/Y H:i') }}</span></td>
                            <td><span class="file-size">{{ number_format($document->file_size) }} Ko</span></td>

                           <td>
                                <div class="actions-menu">
                                    <button class="actions-btn" type="button" onclick="toggleDropdown(this)">
                                        <i class="fas fa-ellipsis-v"></i>
                                    </button>
                                    <div class="actions-dropdown">
                                       <a href="#" class="edit-button" data-id="{{ $document->id }}" data-poste="{{ $document->poste }}" data-title="{{ $document->title }}">
                                        <i class="fas fa-edit"></i> Modifier
                                    </a>

                                        <a href="{{ asset('storage/' . $document->file_path) }}" download>
                                            <i class="fas fa-download"></i> Télécharger
                                        </a>
                                        <form action="{{ route('documents.destroy', $document->id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" onclick="return confirm('Voulez-vous vraiment supprimer ce document ?')">
                                                <i class="fas fa-trash"></i> Supprimer
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="text-align:center;">Aucun document trouvé.</td>
                        </tr>
                    @endforelse
                    <div id="editModal" class="modal" style="display:none;">
    <div class="modal-content">
        <span class="close">&times;</span>
        <h2>Modifier le document</h2>
        <form id="editForm" method="POST" action="/documents/update">
            @csrf
            <input type="hidden" name="id" id="doc-id">

            <div>
                <label for="doc-title">Titre</label>
                <input type="text" name="title" id="doc-title" required>
            </div>

            <div>
                <label for="doc-poste">Poste</label>
                <input type="text" name="poste" id="doc-poste" required>
            </div>

            <button type="submit">Enregistrer</button>
        </form>
    </div>
</div>

                </tbody>
            </table>
        </div>

        {{ $documents->links() }}

    </div>

    <script>
        // Gestion des dropdowns des actions
        function toggleDropdown(button) {
            const dropdown = button.nextElementSibling;
            const isVisible = dropdown.classList.contains('show');

            // Fermer tous les dropdowns ouverts
            document.querySelectorAll('.actions-dropdown.show').forEach(d => {
                if(d !== dropdown) d.classList.remove('show');
            });

            // Basculer visibilité du dropdown actuel
            if (!isVisible) {
                dropdown.classList.add('show');
                dropdown.setAttribute('aria-hidden', 'false');
            } else {
                dropdown.classList.remove('show');
                dropdown.setAttribute('aria-hidden', 'true');
            }
        }

        // Fermer dropdowns en cliquant ailleurs
        document.addEventListener('click', function(e) {
            if (!e.target.closest('.actions-menu')) {
                document.querySelectorAll('.actions-dropdown.show').forEach(d => {
                    d.classList.remove('show');
                    d.setAttribute('aria-hidden', 'true');
                });
            }
        });

        // Recherche en temps réel
        const searchInput = document.querySelector('.search-input');
        if (searchInput) {
            searchInput.addEventListener('input', function(e) {
                const searchTerm = e.target.value.toLowerCase();
                const rows = document.querySelectorAll('.documents-table tbody tr');

                rows.forEach(row => {
                    const text = row.textContent.toLowerCase();
                    if (text.includes(searchTerm)) {
                        row.style.display = '';
                        row.style.animation = 'fadeIn 0.3s ease';
                    } else {
                        row.style.display = 'none';
                    }
                });
            });
        }
        function toggleDropdown(button) {
    const dropdown = button.nextElementSibling;
    const isVisible = dropdown.classList.contains('show');

    // Fermer tous les dropdowns ouverts
    document.querySelectorAll('.actions-dropdown.show').forEach(d => {
        if(d !== dropdown) d.classList.remove('show');
    });

    // Basculer visibilité du dropdown actuel
    if (!isVisible) {
        dropdown.classList.add('show');
        
        // Vérifier si le menu dépasse en bas de l'écran
        const rect = dropdown.getBoundingClientRect();
        if (rect.bottom > window.innerHeight) {
            dropdown.style.top = 'auto';
            dropdown.style.bottom = '100%';
        } else {
            dropdown.style.top = 'calc(100% + 5px)';
            dropdown.style.bottom = 'auto';
        }
    } else {
        dropdown.classList.remove('show');
    }
}
    </script>
    <script>
document.addEventListener("DOMContentLoaded", function() {
    document.querySelectorAll('.edit-button').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault(); // empêcher le lien de naviguer
            const id = this.dataset.id;
            const poste = this.dataset.poste;
            const title = this.dataset.title;

            // Exemple d'action : ouvrir une modale ou afficher une alerte
            alert("Modifier le document :\nID: " + id + "\nPoste: " + poste + "\nTitre: " + title);

            // OU ouvrir une modale personnalisée ici
            // document.querySelector('#editModal').classList.add('show');
            // Remplir les champs du formulaire si tu as une modale
        });
    });
});
</script>

</body>
</html>