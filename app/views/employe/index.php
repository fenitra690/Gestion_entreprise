<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>Gestion des Employés</title>
    <link rel="stylesheet" href="/assets/css/style_home.css" />
    <style>
        .employe-card {
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 15px;
            background-color: #fff;
        }
        .employe-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
        }
        .employe-actions {
            display: flex;
            gap: 10px;
        }
        .statut-badge {
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 0.8em;
            font-weight: bold;
        }
        .statut-actif { background-color: #28a745; color: white; }
        .statut-inactif { background-color: #dc3545; color: white; }
    </style>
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
    <?php if (isset($_GET['message']) && $_GET['message'] === 'employe_cree'): ?>
        <div style="background-color: #d4edda; color: #155724; padding: 15px; margin-bottom: 20px; border: 1px solid #c3e6cb; border-radius: 5px;">
            <strong>Succès :</strong> L'employé a été créé avec succès !
            <?php if (isset($_GET['candidat_id'])): ?>
                <br><small>Candidat ID: <?php echo htmlspecialchars($_GET['candidat_id']); ?></small>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <?php if (isset($_GET['error'])): ?>
        <div style="background-color: #f8d7da; color: #721c24; padding: 15px; margin-bottom: 20px; border: 1px solid #f5c6cb; border-radius: 5px;">
            <strong>Erreur :</strong> <?php echo htmlspecialchars($_GET['error']); ?>
        </div>
    <?php endif; ?>

    <div class="grid">
        <div class="hero">
            <h1>Gestion des Employés</h1>
            <p>Liste de tous les employés de l'entreprise</p>
        </div>
        <aside>
            <div class="card">
                <h3>Actions</h3>
                <p>Utilisez le lien d'embauche depuis les candidatures pour ajouter de nouveaux employés.</p>
                <a href="/recrutement" class="btn btn-primary">Voir les candidatures</a>
            </div>
        </aside>
    </div>

    <div class="grid">
        <?php if (empty($employes)): ?>
            <div class="card">
                <p>Aucun employé trouvé.</p>
                <p>Les employés sont créés automatiquement lors de l'embauche d'un candidat depuis la section recrutement.</p>
            </div>
        <?php else: ?>
            <?php foreach ($employes as $employe): ?>
                <div class="employe-card">
                    <div class="employe-header">
                        <h3><?php echo htmlspecialchars($employe['prenom'] . ' ' . $employe['nom']); ?></h3>
                        <span class="statut-badge statut-actif">Actif</span>
                    </div>

                    <p><strong>Email:</strong> <?php echo htmlspecialchars($employe['email']); ?></p>
                    <p><strong>Poste:</strong> <?php echo htmlspecialchars($employe['poste_titre']); ?></p>
                    <p><strong>Département:</strong> <?php echo htmlspecialchars($employe['departement_nom'] ?? 'Non assigné'); ?></p>
                    <p><strong>Date d'embauche:</strong> <?php echo date('d/m/Y', strtotime($employe['date_embauche'])); ?></p>

                    <div class="employe-actions">
                        <a href="/employes/show/<?php echo $employe['id']; ?>" class="btn btn-primary">Voir détails</a>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</main>

<script src="/assets/js/js_home.js"></script>
</body>
</html>
