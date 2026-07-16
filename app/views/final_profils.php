<?php
ob_start();
?>
<!-- Selecteur de profil -->
<div class="mb-3">
    <label for="profilSelect" class="form-label">Choisir un profil</label>
    <select id="profilSelect" class="form-select">
        <option value="">-- Sélectionner un profil --</option>
        <?php foreach ($annonces as $pf): ?>
        <option value="<?= $pf['id'] ?>" <?= (($_GET['profil'] ?? '') == $pf['id']) ? 'selected' : '' ?>>
            <?= htmlspecialchars($pf['titre']) ?>
        </option>
        <?php endforeach; ?>
    </select>
</div>

<form id="filterForm" class="mb-3" method="get">
    <div class="row g-2">
        <div class="col">
            <input type="text" class="form-control" name="nom" placeholder="Nom">
            <input type="hidden" name="profil" id="profilInput" value="<?= htmlspecialchars($_GET['profil'] ?? '') ?>">
        </div>
        <div class="col">
            <input type="text" class="form-control" name="email" placeholder="Email">
        </div>
        <div class="col">
            <input type="number" class="form-control" name="note_min" placeholder="Note min">
        </div>
        <div class="col">
            <button type="submit" class="btn btn-primary w-100">Filtrer</button>
        </div>
    </div>
</form>

<div id="profilsContainer" class="row g-3">

</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    // Changement de profil via le select
    const profilSelect = document.getElementById("profilSelect");
    
    // Fonction pour charger les profils
    function chargerProfils(profilId) {
        document.getElementById("profilInput").value = profilId;

        if (!profilId) {
            document.getElementById("profilsContainer").innerHTML = "<p class='text-muted'>Veuillez sélectionner un profil</p>";
            return;
        }

        // Recharger via AJAX
        fetch(`/api/final-profils?profil=${profilId}`)
            .then(res => res.json())
            .then(data => {
                const container = document.getElementById("profilsContainer");
                container.innerHTML = "";
                
                if (data.length === 0) {
                    container.innerHTML = "<p class='text-muted'>Aucun profil trouvé</p>";
                } else {
                    data.forEach(p => {
                        container.innerHTML += `
                            <div class="col-12 col-sm-6 col-md-4">
                                <div class="card shadow-sm h-100 text-center" style="cursor:pointer;"
                                    data-bs-toggle="modal" data-bs-target="#profilModal${p.id}">
                                    <img src="/assets/img/user.jpg"
                                        class="card-img-top rounded-circle mx-auto mt-3"
                                        style="width:100px;height:100px;object-fit:cover;" 
                                        >
                                    <div class="card-body">
                                        <h6 class="card-title mb-1">${p.nom} ${p.prenom}</h6>
                                        <p class="small text-muted mb-2">${p.email ?? ''}</p>
                                        <span class="badge bg-primary">Note: ${Number(p.note_general).toFixed(2)}</span>
                                    </div>
                                </div>
                            </div> 

                            <!-- Modal Profil Détails -->
                            <div class="modal fade" id="profilModal${p.id}" tabindex="-1" aria-labelledby="profilModalLabel${p.id}" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="profilModalLabel${p.id}">${p.nom} ${p.prenom}</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body text-center">
                                            <img src="/assets/img/user.jpg"
                                                class="rounded-circle mb-3"
                                                style="width:120px;height:120px;object-fit:cover;" 
                                                 alt="photo">
                                            <p><strong>Email :</strong> ${p.email ?? '-'}</p>
                                            <p><strong>Téléphone :</strong> ${p.telephone ?? '-'}</p>
                                            <hr>
                                            <p><strong>Note Générale :</strong> ${Number(p.note_general).toFixed(2)}</p>
                                            <p><strong>Score Test :</strong> ${Number(p.score_test).toFixed(2)}</p>
                                            <p><strong>Note Entretien :</strong> ${p.note_entretien ? Number(p.note_entretien).toFixed(2) : 'En attente'}</p>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                                            <button type="button" class="btn btn-success validate-btn" 
                                                data-bs-toggle="modal" 
                                                data-bs-target="#confirmModal${p.id}"
                                                data-bs-dismiss="modal">
                                                Valider
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Modal Confirmation -->
                            <div class="modal fade" id="confirmModal${p.id}" tabindex="-1" aria-labelledby="confirmModalLabel${p.id}" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="confirmModalLabel${p.id}">Confirmation</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body text-center">
                                            <p>Voulez-vous vraiment valider <strong>${p.nom} ${p.prenom}</strong> pour ce poste ?</p>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                                            <form method="POST" action="/employes/embaucher" class="d-inline">
                                                <input type="hidden" name="candidat_id" value="${p.candidat_id}">
                                                <input type="hidden" name="poste_id" value="${profilId}">
                                                <button type="submit" class="btn btn-success">Oui, valider</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        `;
                    });
                }
            })
            .catch(error => {
                console.error('Erreur:', error);
                document.getElementById("profilsContainer").innerHTML = "<p class='text-danger'>Erreur lors du chargement des profils</p>";
            });
    }

    // Chargement initial si un profil est déjà sélectionné
    if (profilSelect.value) {
        chargerProfils(profilSelect.value);
    }

    // Écouteur de changement sur le select
    profilSelect.addEventListener("change", function() {
        chargerProfils(this.value);
    });

    // Gestion de la soumission du formulaire de filtre
    document.getElementById("filterForm").addEventListener("submit", function(e) {
        e.preventDefault();
        chargerProfils(profilSelect.value);
    });

    // Gestion des événements de modal pour une meilleure expérience utilisateur
    document.addEventListener('show.bs.modal', function(e) {
        // Fermer tous les autres modals ouverts
        document.querySelectorAll('.modal.show').forEach(modal => {
            if (modal !== e.target) {
                bootstrap.Modal.getInstance(modal).hide();
            }
        });
    });

    // Gestion de la navigation entre modals
    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('validate-btn')) {
            const candidatId = e.target.getAttribute('data-id');
            const posteId = profilSelect.value;
            
            if (!posteId) {
                alert('Veuillez sélectionner un profil avant de valider.');
                return;
            }
            
            // Transition fluide entre les modals
            const currentModal = e.target.closest('.modal');
            if (currentModal) {
                const bsModal = bootstrap.Modal.getInstance(currentModal);
                bsModal.hide();
                
                // Attendre la fermeture complète avant d'ouvrir le suivant
                currentModal.addEventListener('hidden.bs.modal', function() {
                    const confirmModal = document.getElementById(`confirmModal${candidatId}`);
                    if (confirmModal) {
                        const confirmBsModal = new bootstrap.Modal(confirmModal);
                        confirmBsModal.show();
                    }
                }, { once: true });
            }
        }
    });
});
</script>

<?php
$content = ob_get_clean();
include __DIR__ . '/layout.php';
?>