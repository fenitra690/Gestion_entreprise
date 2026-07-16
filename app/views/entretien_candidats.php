<?php ob_start(); ?>

<div class="container py-5">
    <h1 class="mb-4 text-center">Candidats pour le poste <?= htmlspecialchars($poste_id) ?></h1>

    <?php if (empty($candidats)): ?>
        <div class="alert alert-info text-center">
            Aucun candidat pour ce poste.
        </div>
    <?php else: ?>
        <div class="row row-cols-1 row-cols-md-2 g-4">
            <?php foreach ($candidats as $c): ?>
                <div class="col">
                    <div class="card h-100 shadow-sm">
                        <div class="card-body d-flex justify-content-between align-items-center">
                            <div class="card-body d-flex align-items-center gap-3">
                                <img src="<?= htmlspecialchars($c['photo_candidat']) ?>" alt="<?= htmlspecialchars($c['nom_candidat']) ?>" class="rounded-circle" style="width:60px; height:60px; object-fit:cover;">
                                <div>
                                    <h5 class="card-title mb-1"><?= htmlspecialchars($c['prenom_candidat']) ?> <?= htmlspecialchars($c['nom_candidat']) ?></h5>
                                    <p class="card-text mb-0"><strong>Evaluateur : </strong> <?= htmlspecialchars($c['nom_evaluateur']) ?> <?= htmlspecialchars($c['prenom_evaluateur']) ?></p>
                                    <p class="card-text mb-0"><strong>A </strong> <?= htmlspecialchars($c['heure_entretien']) ?></p>
                                </div>

                            </div>
                            <a href="#" class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#candidatModal"
                                data-candidature="<?= $c['candidatureID'] ?>" data-poste="<?= $poste_id ?>">
                                <i class="bi bi-person-circle fs-4"></i>
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<!-- Modal -->
<div class="modal fade" id="candidatModal" tabindex="-1" aria-labelledby="candidatModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="candidatModalLabel">Infos du candidat</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
            </div>
            <div class="modal-body text-center">
                <img id="modal-photo" src="" class="rounded-circle mb-3" style="width:100px; height:100px; object-fit:cover;">
                <h5 id="modal-nom"></h5>
                <p id="modal-prenom"></p>
                <div id="modal-notes" class="mt-3"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
            </div>
        </div>
    </div>
</div>


<?php
$content = ob_get_clean();
include __DIR__ . '/layout.php';
?>