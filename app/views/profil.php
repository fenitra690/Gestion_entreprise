<?php
// views/profil.php
// attend $profil (array)
?>
<div class="card shadow-sm">
    <div class="card-body">
        <div class="d-flex gap-3">
            <img src="<?= htmlspecialchars($profil['photo'] ?? '/assets/img/logo.png') ?>" alt="photo" class="rounded-circle" style="width:120px;height:120px;object-fit:cover;">
            <div class="flex-fill">
                <h4 class="mb-1"><?= htmlspecialchars(($profil['nom'] ?? '') . ' ' . ($profil['prenom'] ?? '')) ?></h4>
                <p class="text-muted mb-1"><?= htmlspecialchars($profil['email'] ?? '') ?> — <?= htmlspecialchars($profil['telephone'] ?? '') ?></p>
                <p class="mb-1"><strong>Adresse :</strong> <?= htmlspecialchars($profil['adresse'] ?? '-') ?></p>
                <p class="mb-1"><strong>Date naissance :</strong> <?= htmlspecialchars($profil['date_naissance'] ?? '-') ?></p>
                <p class="mb-1"><strong>Type utilisateur :</strong> <?= htmlspecialchars($profil['type_utilisateur_id'] ?? '-') ?> |
                    <strong>Genre :</strong> <?= htmlspecialchars($profil['genre_id'] ?? '-') ?>
                </p>
                <p class="mb-1"><strong>Total années expérience :</strong> <?= (int)($profil['total_experience_years'] ?? 0) ?></p>
            </div>
        </div>

        <hr>
  
        <div class="row">
            <div class="col-md-6">
                <h6>Diplômes</h6>
                <?php if (!empty($profil['diplomes'])): ?>
                    <ul class="list-unstyled">
                        <?php foreach ($profil['diplomes'] as $d): ?>
                            <li class="mb-2">
                                <strong><?= htmlspecialchars($d['type_diplome'] ?? 'Diplôme') ?></strong>
                                <?= $d['filiere'] ? ' — ' . htmlspecialchars($d['filiere']) : '' ?>
                                <br><small class="text-muted"><?= htmlspecialchars($d['ecole']) ?> (<?= htmlspecialchars($d['annee_debut']) ?> - <?= htmlspecialchars($d['annee_fin'] ?? '') ?>)</small>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php else: ?>
                    <p class="text-muted">Aucun diplôme renseigné.</p>
                <?php endif; ?>
            </div>

            <div class="col-md-6">
                <h6>Compétences</h6>
                <?php if (!empty($profil['competences'])): ?>
                    <div class="d-flex flex-wrap gap-2">
                        <?php foreach ($profil['competences'] as $comp): ?>
                            <span class="badge bg-secondary"><?= htmlspecialchars($comp['libelle']) ?></span>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <p class="text-muted">Aucune compétence renseignée.</p>
                <?php endif; ?>

                <hr>
                <h6>Expérience</h6>
                <?php if (!empty($profil['experience'])): ?>
                    <p class="mb-1"><strong><?= htmlspecialchars($profil['experience']['poste']) ?></strong></p>
                    <p class="text-muted mb-1"><?= htmlspecialchars($profil['experience']['lieu'] ?? '') ?></p>
                    <p class="mb-0"><small><?= htmlspecialchars($profil['experience']['annee_debut']) ?> — <?= htmlspecialchars($profil['experience']['annee_fin'] ?? 'En cours') ?></small></p>
                <?php else: ?>
                    <p class="text-muted">Aucune expérience détaillée.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>