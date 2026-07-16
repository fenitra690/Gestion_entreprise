<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>Liste des Postes</title>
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
            <h1>Liste des Postes de Recrutement</h1>
            <p>Gérez les besoins de recrutement de votre entreprise.</p>
        </div>
        <aside>
            <div class="card">
                <h3>Actions</h3>
                <a href="/recrutement/form" class="btn btn-primary">Créer un nouveau poste</a>
                <a href="/profil" class="btn btn-primary">Gérer les profils</a>
                <a href="/employes" class="btn btn-primary">Voir les employés</a>
                <a href="/recrutement/toutes-candidatures" class="btn btn-primary" style="margin-top: 10px;">Toutes les candidatures</a>
                <a href="/recrutement/expired" class="btn btn-primary" style="margin-top: 10px;">Voir les annonces expirées</a>
                <a href="/recrutement/history" class="btn btn-primary">Voir l'historique</a>
                </aside>
            </div>
    </div>

    <?php if (isset($_GET['message']) && $_GET['message'] === 'employe_cree'): ?>
        <div class="alert alert-success" role="alert" style="margin-top: 20px;">
            Candidat admis avec succès !
            <?php if (isset($_GET['candidat_id']) && isset($_GET['show_contrat'])): ?>
                <br>
                <a href="/employes/contrat-pdf/<?php echo htmlspecialchars($_GET['candidat_id']); ?>" target="_blank" class="btn btn-primary" style="margin-top: 10px;">
                    Voir son contrat d'essai
                </a>
            <?php endif; ?>
        </div>
    <?php endif; ?>
    <div class="card" style="margin-top: 20px;">
        <table class="table">
            <thead>
                <tr>
                    <th>Titre</th>
                    <th>Description</th>
                    <th>Statut Validation</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($postes as $poste): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($poste['titre']); ?></td>
                        <td><?php echo htmlspecialchars($poste['description']); ?></td>
                        <td><?php echo htmlspecialchars($poste['validation_status']); ?></td>
                        <td>
                            <a href="/recrutement/clone/<?php echo $poste['id']; ?>" class="btn btn-info" onclick="return confirm('Voulez-vous vraiment cloner cette annonce ?')">Cloner</a>
                            <a href="/recrutement/form/<?php echo $poste['id']; ?>" class="btn btn-primary">Éditer</a>
                            <?php if ($poste['validation_status'] == 'En attente'): ?>
                                <form method="post" action="/recrutement/validate/<?php echo $poste['id']; ?>" style="display:inline;">
                                    <input type="hidden" name="validation_status" value="Validé">
                                    <button type="submit" class="btn btn-success">Valider</button>
                                </form>
                                <form method="post" action="/recrutement/validate/<?php echo $poste['id']; ?>" style="display:inline;">
                                    <input type="hidden" name="validation_status" value="Rejeté">
                                    <button type="submit" class="btn btn-danger">Rejeter</button>
                                </form>
                            <?php endif; ?>
                            <?php if ($poste['validation_status'] == 'Validé' && (!$poste['date_expiration'] || strtotime($poste['date_expiration']) >= time())): ?>
                                <a href="/recrutement/apply/<?php echo $poste['id']; ?>" class="btn btn-primary" onclick="return confirm('Voulez-vous postuler à cette annonce ?')">Postuler</a>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</main>

<script src="/assets/js/js_home.js"></script>
</body>
</html>
