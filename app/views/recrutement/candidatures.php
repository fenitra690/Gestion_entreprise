<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>Mes Candidatures</title>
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
            <h1>Mes Candidatures</h1>
            <p>Suivez l'état de vos candidatures aux postes de l'entreprise.</p>
        </div>
        <aside>
            <div class="card">
                <h3>Actions</h3>
                <a href="/recrutement" class="btn btn-primary">Voir les annonces</a>
                <a href="/profil" class="btn btn-primary" style="margin-top: 10px;">Gérer mon profil</a>
            </div>
        </aside>
    </div>

    <div class="card" style="margin-top: 20px;">
        <table class="table">
            <thead>
                <tr>
                    <th>Poste</th>
                    <th>Description</th>
                    <th>Statut</th>
                    <th>Date de Candidature</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($candidatures as $candidature): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($candidature['poste_titre']); ?></td>
                        <td><?php echo htmlspecialchars(substr($candidature['poste_description'], 0, 100)) . '...'; ?></td>
                        <td>
                            <span class="statut-badge statut-<?php echo strtolower(str_replace(' ', '-', $candidature['statut_candidature'])); ?>">
                                <?php echo htmlspecialchars($candidature['statut_candidature']); ?>
                            </span>
                        </td>
                        <td><?php echo date('d/m/Y H:i', strtotime($candidature['date_candidature'])); ?></td>
                    </tr>
                <?php endforeach; ?>
                <?php if (empty($candidatures)): ?>
                    <tr>
                        <td colspan="4" style="text-align: center; padding: 20px;">
                            Vous n'avez encore postulé à aucun poste.
                            <br><br>
                            <a href="/recrutement" class="btn btn-primary">Voir les annonces disponibles</a>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</main>

<style>
    .statut-badge {
        padding: 4px 8px;
        border-radius: 4px;
        font-size: 0.8em;
        font-weight: bold;
        color: white;
    }
    .statut-en-attente { background-color: #ffc107; color: black; }
    .statut-accepté { background-color: #28a745; }
    .statut-rejeté { background-color: #dc3545; }
    .statut-en-cours { background-color: #17a2b8; }
</style>

<script src="/assets/js/js_home.js"></script>
</body>
</html>
