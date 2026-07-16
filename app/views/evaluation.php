<?php ob_start(); ?>

<div class="container my-4">
    <div class="row">
        <div class="col-lg-10 mx-auto">

            <!-- Filtre sélection candidature -->
            <div class="mb-4">
                <label for="candidatureSelect" class="form-label fw-bold">Sélectionner une candidature</label>
                <select id="candidatureSelect" class="form-select">
                    <option value="">-- Choisir une candidature --</option>
                    <?php foreach ($candidatures as $c): ?>
                        <option value="<?= $c['id'] ?>" 
                            <?= ($c['id'] == $candidature_id) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($c['nom'].' '.$c['prenom'].' - '.$c['poste']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <form method="POST" action="/candidatures/evaluation/save" class="card shadow p-4">
                <input type="hidden" name="candidature_id" value="<?= $candidature_id ?>">
                <input type="hidden" name="evaluateur_id" value="<?= $evaluateur_id ?>">

                <h3 class="mb-3 text-center">Évaluation d'entretien</h3>

                <!-- Présentation -->
                <fieldset class="mb-4">
                    <legend class="fw-bold">Présentation et communication (20 pts)</legend>
                    <div class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label">Apparence (5)</label>
                            <input type="number" class="form-control" name="points[]" min="0" max="5" value="4" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Clarté (5)</label>
                            <input type="number" class="form-control" name="points[]" min="0" max="5" value="3" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Écoute (5)</label>
                            <input type="number" class="form-control" name="points[]" min="0" max="5" value="4" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Confiance (5)</label>
                            <input type="number" class="form-control" name="points[]" min="0" max="5" value="3" required>
                        </div>
                    </div>
                </fieldset>

                <!-- Motivation -->
                <fieldset class="mb-4">
                    <legend class="fw-bold">Motivation et adéquation (20 pts)</legend>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Motivation (10)</label>
                            <input type="number" class="form-control" name="points[]" min="0" max="10" value="8" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Intérêt (5)</label>
                            <input type="number" class="form-control" name="points[]" min="0" max="5" value="4" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Parcours (5)</label>
                            <input type="number" class="form-control" name="points[]" min="0" max="5" value="3" required>
                        </div>
                    </div>
                </fieldset>

                <!-- Compétences -->
                <fieldset class="mb-4">
                    <legend class="fw-bold">Compétences techniques (25 pts)</legend>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Maîtrise (10)</label>
                            <input type="number" class="form-control" name="points[]" min="0" max="10" value="7" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Expériences (10)</label>
                            <input type="number" class="form-control" name="points[]" min="0" max="10" value="6" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Apprentissage (5)</label>
                            <input type="number" class="form-control" name="points[]" min="0" max="5" value="4" required>
                        </div>
                    </div>
                </fieldset>

                <!-- Analyse -->
                <fieldset class="mb-4">
                    <legend class="fw-bold">Capacité d'analyse (15 pts)</legend>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Logique (5)</label>
                            <input type="number" class="form-control" name="points[]" min="0" max="5" value="4" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Cas pratiques (5)</label>
                            <input type="number" class="form-control" name="points[]" min="0" max="5" value="3" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Créativité (5)</label>
                            <input type="number" class="form-control" name="points[]" min="0" max="5" value="3" required>
                        </div>
                    </div>
                </fieldset>

                <!-- Relationnel -->
                <fieldset class="mb-4">
                    <legend class="fw-bold">Comportement et relationnel (15 pts)</legend>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Esprit d'équipe (5)</label>
                            <input type="number" class="form-control" name="points[]" min="0" max="5" value="4" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Autonomie (5)</label>
                            <input type="number" class="form-control" name="points[]" min="0" max="5" value="3" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Stress (5)</label>
                            <input type="number" class="form-control" name="points[]" min="0" max="5" value="4" required>
                        </div>
                    </div>
                </fieldset>

                <!-- Conclusion -->
                <fieldset class="mb-4">
                    <legend class="fw-bold">Conclusion (5 pts)</legend>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Questions (3)</label>
                            <input type="number" class="form-control" name="points[]" min="0" max="3" value="2" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Clôture (2)</label>
                            <input type="number" class="form-control" name="points[]" min="0" max="2" value="1" required>
                        </div>
                    </div>
                </fieldset>

                <!-- Commentaire -->
                <div class="mb-3">
                    <label class="form-label">Commentaire</label>
                    <textarea name="commentaire" class="form-control" rows="3" placeholder="Notes sur l'entretien, points forts, points à améliorer...">Bon candidat, compétences techniques solides mais manque d'expérience sur certains aspects spécifiques. Motivation évidente et bonne intégration en équipe.</textarea>
                </div>

                <!-- Tags -->
                <div class="mb-3">
                    <label class="form-label">Tag</label>
                    <select name="tag" class="form-select">
                        <option value="">-- Choisir un tag --</option>
                        <?php foreach ($tags as $t): ?>
                            <option value="<?= $t['id'] ?>" <?= ($t['libelle'] === 'À recontacter') ? 'selected' : '' ?>>
                                <?= htmlspecialchars($t['libelle']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Score total calculé -->
                <div class="alert alert-info">
                    <strong>Score total pré-rempli : 62/100</strong>
                    <small class="d-block">(Ce score est calculé automatiquement à partir des valeurs par défaut)</small>
                </div>

                <div class="text-end">
                    <button type="submit" class="btn btn-primary">Enregistrer</button>
                    <button type="reset" class="btn btn-outline-secondary">Réinitialiser</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- JS redirection -->
<script>
document.getElementById("candidatureSelect").addEventListener("change", function() {
    let id = this.value;
    if (id) {
        window.location.href = "/candidatures/" + id + "/evaluation";
    }
});

// Calcul automatique du score total
function calculerScoreTotal() {
    const inputs = document.querySelectorAll('input[type="number"]');
    let total = 0;
    inputs.forEach(input => {
        total += parseInt(input.value) || 0;
    });
    
    const scoreElement = document.getElementById('scoreTotal');
    if (scoreElement) {
        scoreElement.textContent = total + '/100';
    }
}

// Écouter les changements sur tous les inputs
document.querySelectorAll('input[type="number"]').forEach(input => {
    input.addEventListener('change', calculerScoreTotal);
    input.addEventListener('input', calculerScoreTotal);
});

// Initialiser le calcul au chargement
document.addEventListener('DOMContentLoaded', calculerScoreTotal);
</script>

<?php
$content = ob_get_clean();
include __DIR__ . '/layout.php';
?>