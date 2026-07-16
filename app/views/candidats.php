<div class="card shadow-sm mb-4">
    <div class="card-body">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-start gap-3">
            <div>
                <h5 class="mb-1">Candidats (test #<?= htmlspecialchars($test_id) ?>)</h5>
                <p class="text-muted mb-0"><?= count($candidats) ?> candidat(s)</p>
            </div>

            <!-- Filtres -->
            <div class="filters d-flex flex-column flex-sm-row gap-2 align-items-start">
                <!-- Qualification -->
                <div class="btn-group" role="group" aria-label="qualifie">
                    <button type="button" class="btn btn-outline-secondary btn-sm" data-qualifie="null" onclick="selectQualifie(null)">Tous</button>
                    <button type="button" class="btn btn-outline-success btn-sm" data-qualifie="1" onclick="selectQualifie(true)">Qualifiés</button>
                    <button type="button" class="btn btn-outline-danger btn-sm" data-qualifie="0" onclick="selectQualifie(false)">Non qualifiés</button>
                </div>


                <!-- Diplôme -->
                <div class="input-group input-group-sm">
                    <label class="input-group-text">Diplôme ≤</label>
                    <select id="filter-diplome" class="form-select form-select-sm">
                        <option value="">Tous</option>
                        <?php foreach ($diplomes_list ?? [] as $d): ?>
                            <option value="<?= (int)$d['id'] ?>" <?= ($current_diplome == $d['id']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($d['libelle']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Expérience -->
                <div class="input-group input-group-sm">
                    <span class="input-group-text">Min années exp.</span>
                    <input id="filter-minexp" type="number" min="0" class="form-control form-control-sm"
                        placeholder="ex: 2" value="<?= htmlspecialchars($current_experience ?? '') ?>">

                </div>

                <!-- Compétences -->
                <div class="input-group input-group-sm flex-column" style="min-width:220px;">
                    <label class="input-group-text mb-1">Compétences</label>
                    <div class="d-flex gap-1 mb-1">
                        <select id="filter-competences-select" class="form-select form-select-sm">
                            <option value="" disabled>Choisir une compétence</option>
                            <?php foreach ($competences_list ?? [] as $comp): ?>
                                <option value="<?= (int)$comp['id'] ?>"
                                    <?= in_array($comp['id'], $current_competences ?? []) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($comp['libelle']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <button type="button" class="btn btn-outline-primary btn-sm" onclick="addCompetenceTag()">+</button>
                    </div>
                    <div id="filter-competences-tags" class="d-flex flex-wrap gap-1">
                        <?php if (!empty($current_competences)): ?>
                            <?php foreach ($current_competences as $compId):
                                $compName = '';
                                foreach ($competences_list as $c) {
                                    if ($c['id'] == $compId) $compName = $c['libelle'];
                                }
                            ?>
                                <div class="badge bg-secondary d-flex align-items-center gap-1">
                                    <?= htmlspecialchars($compName) ?>
                                    <span style="cursor:pointer;" onclick="removeCompetenceTag('<?= $compId ?>')">&times;</span>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Bouton Filtrer -->
                <button class="btn btn-primary btn-sm mt-2 mt-sm-0" onclick="applyFilters(<?= $test_id ?>)">Filtrer</button>
            </div>
        </div>
    </div>
</div>

<!-- Zone candidats -->
<div id="candidats-container" class="row g-3" data-test-id="<?= $test_id ?>">
    <?php foreach ($candidats as $c): ?>
        <div class="col-12 col-sm-6 col-md-4">
            <div class="card candidate-card h-100 shadow-sm" style="cursor:pointer;"
                onclick="loadCandidat(<?= $c['candidat_id'] ?>)">
                <div class="card-body d-flex align-items-center gap-3">
                    <img src="<?= htmlspecialchars($c['photo'] ?: '/assets/img/logo.png') ?>" alt="photo"
                        class="rounded-circle" style="width:64px;height:64px;object-fit:cover;">
                    <div class="flex-fill">
                        <div class="d-flex justify-content-between align-items-start">
                            <h6 class="mb-1"><?= htmlspecialchars($c['nom'] . ' ' . $c['prenom']) ?></h6>
                            <small class="text-muted"><?= htmlspecialchars($c['total_experience_years'] ?? '0') ?> ans</small>
                        </div>
                        <p class="mb-1 small text-muted"><?= htmlspecialchars($c['email'] ?? '') ?></p>
                        <div class="d-flex gap-2 align-items-center mt-2">
                            <span class="badge bg-primary">Score: <?= $c['score'] ?? '-' ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal fade" id="profilModal<?= $c['candidat_id'] ?>" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title"><?= htmlspecialchars($c['nom'] . ' ' . $c['prenom']) ?></h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body" id="profil-container-<?= $c['candidat_id'] ?>">
                        <!-- Contenu chargé dynamiquement -->
                        <div class="text-center py-5">
                            <div class="spinner-border text-primary" role="status">
                                <span class="visually-hidden">Chargement...</span>
                            </div>
                            <p class="mt-2">Chargement du profil...</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>