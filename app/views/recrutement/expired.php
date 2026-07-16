<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>Annonces Expirées</title>
<link rel="stylesheet" href="/assets/css/style_home.css" />
</head>
<body>
<header>
    <div class="logo">
        <svg viewBox="0 0 16 16" fill="currentColor" aria-hidden="true"><path d="M8 0C3.58 0 0 3.58 0 8c0 3.54 2.29 6.53 5.47 7.59.4.07.55-.17.55-.38 0-.19-.01-.82-.01-1.49-2.01.37-2.53-.49-2.69-.94-.09-.23-.48-.94-.82-1.13-.28-.15-.68-.52-.01-.53.63-.01 1.08.58 1.23.82.72 1.21 1.87.87 2.33.66.07-.52.28-.87.51-1.07-1.78-.2-3.64-.89-3.64-3.95 0-.87.31-1.59.82-2.15-.08-.2-.36-1.02.08-2.12 0 0 .67-.21 2.2.82.64-.18 1.32-.27 2-.27s1.36.09 2 .27c1.53-1.04 2.2-.82 2.2-.82.44 1.1.16 1.92.08 2.12.51.56.82 1.28.82 2.15 0 3.07-1.87 3.75-3.65 3.95.29.25.54.73.54 1.48 0 1.07-.01 1.93-.01 2.19 0 .21.15.46.55.38C13.71 14.53 16 11.54 16 8c0-4.42-3.58-8-8-8z"/></svg>
        <strong>GitHub-like</strong>
    </div>
    <nav>
        <a href="/" class="small-link">Accueil</a>
        <a href="/recrutement" class="small-link">Recrutement</a>
        <a href="/profil" class="small-link">Profils</a>
        <a href="/employes" class="small-link">Employés</a>
    </nav>
    <button id="theme-toggle" class="btn">🌙</button>
</header>

<main class="container">
    <div class="grid">
        <div class="hero">
            <h1>Annonces de Recrutement Expirées</h1>
            <p>Liste des annonces expirées - Ces annonces ne sont plus disponibles pour les candidatures.</p>
        </div>
        <aside>
            <div class="card">
                <h3>Actions</h3>
                <a href="/recrutement" class="btn btn-primary">Voir les annonces actives</a>
                <a href="/recrutement/form" class="btn btn-primary">Créer un nouveau poste</a>
                <a href="/profil" class="btn btn-primary" style="margin-top: 10px;">Gérer les profils</a>
                <a href="/employes" class="btn btn-primary" style="margin-top: 10px;">Voir les employés</a>
                <a href="/recrutement/history" class="btn btn-primary">Voir l'historique</a>
            </div>
        </aside>
    </div>

    <div class="card" style="margin-top: 20px;">
        <table class="table">
            <thead>
                <tr>
                    <th>Titre</th>
                    <th>Description</th>
                    <th>Statut Validation</th>
                    <th>Date d'Expiration</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($postes as $poste): ?>
                    <tr style="opacity: 0.7;">
                        <td><?php echo htmlspecialchars($poste['titre']); ?></td>
                        <td><?php echo htmlspecialchars($poste['description']); ?></td>
                        <td><?php echo htmlspecialchars($poste['validation_status']); ?></td>
                        <td><?php echo date('d/m/Y H:i', strtotime($poste['date_expiration'])); ?></td>
                        <td>
                            <a href="/recrutement/clone/<?php echo $poste['id']; ?>" class="btn btn-info" onclick="return confirm('Voulez-vous vraiment cloner cette annonce ?')">Cloner</a>
                            <a href="/recrutement/form/<?php echo $poste['id']; ?>" class="btn btn-primary">Éditer</a>
                            <span class="text-muted" style="font-size: 0.9em;">(Expiré)</span>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (empty($postes)): ?>
                    <tr>
                        <td colspan="5" style="text-align: center; padding: 20px;">
                            Aucune annonce expirée trouvée.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</main>

<script src="/assets/js/js_home.js"></script>
</body>
</html>
