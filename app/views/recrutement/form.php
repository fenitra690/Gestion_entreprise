<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title><?php echo $poste ? 'Éditer' : 'Créer'; ?> Poste</title>
<link rel="stylesheet" href="/assets/css/style_home.css" />
</head>
<body>
<header>
    <div class="logo">
        <svg viewBox="0 0 16 16" fill="currentColor" aria-hidden="true"><path d="M8 0C3.58 0 0 3.58 0 8c0 3.54 2.29 6.53 5.47 7.59.4.07.55-.17.55-.38 0-.19-.01-.82-.01-1.49-2.01.37-2.53-.49-2.69-.94-.09-.23-.48-.94-.82-1.13-.28-.15-.68-.52-.01-.53.63-.01 1.08.58 1.23.82.72 1.21 1.87.87 2.33.66.07-.52.28-.87.51-1.07-1.78-.2-3.64-.89-3.64-3.95 0-.87.31-1.59.82-2.15-.08-.2-.36-1.02.08-2.12 0 0 .67-.21 2.2.82.64-.18 1.32-.27 2-.27s1.36.09 2 .27c1.53-1.04 2.2-.82 2.2-.82.44 1.1.16 1.92.08 2.12.51.56.82 1.28.82 2.15 0 3.07-1.87 3.75-3.65 3.95.29.25.54.73.54 1.48 0 1.07-.01 1.93-.01 2.19 0 .21.15.46.55.38C13.71 14.53 16 11.54 16 8c0-4.42-3.58-8-8-8z"/></svg>
        <strong>GitHub-like</strong>
    </div>
    <nav>
        <a href="#" class="small-link">Features</a>
    </nav>
    <button id="theme-toggle" class="btn">🌙</button>
</header>

<main class="container">
    <div class="grid">
        <div class="hero">
            <h1><?php echo $poste ? 'Éditer' : 'Créer'; ?> un Poste</h1>
            <p><?php echo $poste ? 'Modifiez les détails du poste.' : 'Ajoutez un nouveau poste de recrutement.'; ?></p>
        </div>
        <aside>
            <div class="card">
                <h3>Navigation</h3>
                <a href="/recrutement" class="btn btn-primary">Retour à la liste</a>
            </div>
        </aside>
    </div>
    <div class="card" style="margin-top: 20px;">
        <?php if (!$poste && !empty($existingPostes)): // Only show for new posts ?>
        <div class="form-group">
            <label for="clone_from">Cloner depuis une annonce existante (optionnel):</label>
            <select id="clone_from" name="clone_from">
                <option value="">Créer une nouvelle annonce</option>
                <?php foreach ($existingPostes as $existingPoste): ?>
                    <option value="<?php echo $existingPoste['id']; ?>"><?php echo htmlspecialchars($existingPoste['titre']); ?></option>
                <?php endforeach; ?>
            </select>
            <button type="button" id="clone_now_btn" class="btn btn-info" style="display:none; margin-left: 10px;">Cloner maintenant</button>
        </div>
        <?php endif; ?>

        <form method="post" action="/recrutement/save">
            <input type="hidden" name="id" value="<?php echo $poste['id'] ?? ''; ?>">
            <div class="form-group">
                <label for="titre">Intitulé (Titre):</label>
                <input id="titre" type="text" name="titre" value="<?php echo htmlspecialchars($poste['titre'] ?? ''); ?>" required />
            </div>
            <div class="form-group">
                <label for="description">Missions (Description):</label>
                <textarea id="description" name="description"><?php echo htmlspecialchars($poste['description'] ?? ''); ?></textarea>
            </div>
            <div class="form-group">
                <label for="departement_id">Département:</label>
                <select id="departement_id" name="departement_id" required>
                    <option value="">Sélectionner un département</option>
                    <?php foreach ($departements as $dep): ?>
                        <option value="<?php echo $dep['id']; ?>" <?php echo ($poste['departement_id'] ?? '') == $dep['id'] ? 'selected' : ''; ?>><?php echo htmlspecialchars($dep['nom']); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label for="salaire_min">Salaire Min:</label>
                <input id="salaire_min" type="number" step="0.01" name="salaire_min" value="<?php echo $poste['salaire_min'] ?? ''; ?>" />
            </div>
            <div class="form-group">
                <label for="salaire_max">Salaire Max:</label>
                <input id="salaire_max" type="number" step="0.01" name="salaire_max" value="<?php echo $poste['salaire_max'] ?? ''; ?>" />
            </div>
            <div class="form-group">
                <label for="statut_poste_id">Statut Poste:</label>
                <select id="statut_poste_id" name="statut_poste_id" required>
                    <option value="">Sélectionner un statut</option>
                    <?php foreach ($statuts_poste as $statut): ?>
                        <option value="<?php echo $statut['id']; ?>" <?php echo ($poste['statut_poste_id'] ?? '') == $statut['id'] ? 'selected' : ''; ?>><?php echo htmlspecialchars($statut['libelle']); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label for="date_expiration">Date d'expiration:</label>
                <input id="date_expiration" type="date" name="date_expiration" value="<?php echo htmlspecialchars($poste['date_expiration'] ?? ''); ?>" />
            </div>
            <button type="submit" class="btn btn-primary">Sauvegarder</button>
        </form>
    </div>
</main>

<script src="/assets/js/js_home.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const cloneFromSelect = document.getElementById('clone_from');
    const cloneNowBtn = document.getElementById('clone_now_btn');

    if (cloneFromSelect && cloneNowBtn) {
        cloneFromSelect.addEventListener('change', function() {
            if (this.value) {
                cloneNowBtn.style.display = 'inline-block';
                cloneNowBtn.onclick = function() {
                    window.location.href = '/recrutement/clone/' + cloneFromSelect.value;
                };
            } else {
                cloneNowBtn.style.display = 'none';
            }
        });
    }
});
</script>
</body>
</html>
