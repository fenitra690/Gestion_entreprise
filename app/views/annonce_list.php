<!doctype html>
<html lang="fr"> 

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>Offres d'emploi</title>
    <link rel="stylesheet" href="./assets/css/style_home.css">
    <style>
    .profil-card {
        border: 1px solid #e1e4e8;
        border-radius: 6px;
        padding: 16px;
        margin-bottom: 16px;
        background-color: #fff;
    }

    .profil-card:hover {
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }

    .profil-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 12px;
    }

    .profil-title {
        font-size: 18px;
        font-weight: 600;
        margin: 0;
        color: #0366d6;
    }

    .urgence-badge {
        padding: 4px 8px;
        border-radius: 12px;
        font-size: 12px;
        font-weight: 500;
    }

    .urgence-elevee {
        background-color: #ffdfe0;
        color: #d73a49;
    }

    .urgence-moyenne {
        background-color: #fff5b1;
        color: #dbab09;
    }

    .urgence-faible {
        background-color: #e6ffed;
        color: #22863a;
    }

    .profil-details {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
        gap: 12px;
        margin-bottom: 16px;
    }

    .detail-item {
        display: flex;
        flex-direction: column;
    }

    .detail-label {
        font-size: 12px;
        color: #586069;
    }

    .detail-value {
        font-size: 14px;
        font-weight: 500;
    }

    .btn-postuler {
        background-color: #2ea44f;
        color: white;
        border: none;
        padding: 8px 16px;
        border-radius: 6px;
        cursor: pointer;
        font-weight: 500;
    }

    .btn-postuler:hover {
        background-color: #2c974b;
    }

    .date-limite {
        color: #d73a49;
        font-weight: 500;
    }

    .departements-list li {
        margin-top: 10px;
        list-style: none;
        display: flex;
        flex-direction: column;
        gap: 18px;
    }
    </style>
</head>

<body>
    <header>
        <div class="logo">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-building"
                viewBox="0 0 16 16">
                <path
                    d="M4 2.5a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5h-1a.5.5 0 0 1-.5-.5zm3 0a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5h-1a.5.5 0 0 1-.5-.5zm3.5-.5a.5.5 0 0 0-.5.5v1a.5.5 0 0 0 .5.5h1a.5.5 0 0 0 .5-.5v-1a.5.5 0 0 0-.5-.5zM4 5.5a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5h-1a.5.5 0 0 1-.5-.5zM7.5 5a.5.5 0 0 0-.5.5v1a.5.5 0 0 0 .5.5h1a.5.5 0 0 0 .5-.5v-1a.5.5 0 0 0-.5-.5zm2.5.5a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5h-1a.5.5 0 0 1-.5-.5zM4.5 8a.5.5 0 0 0-.5.5v1a.5.5 0 0 0 .5.5h1a.5.5 0 0 0 .5-.5v-1a.5.5 0 0 0-.5-.5zm2.5.5a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5h-1a.5.5 0 0 1-.5-.5zm3.5-.5a.5.5 0 0 0-.5.5v1a.5.5 0 0 0 .5.5h1a.5.5 0 0 0 .5-.5v-1a.5.5 0 0 0-.5-.5z" />
                <path
                    d="M2 1a1 1 0 0 1 1-1h10a1 1 0 0 1 1 1v14a1 1 0 0 1-1 1H3a1 1 0 0 1-1-1zm11 0H3v14h3v-2.5a.5.5 0 0 1 .5-.5h3a.5.5 0 0 1 .5.5V15h3z" />
            </svg>
            <strong>Enterprise Manager</strong>
        </div>

        <div class="search"><input placeholder="Rechercher un poste..." /></div>

        <nav>
            <a href="#" class="small-link">Fonctionnalités</a>
        </nav>

        <button id="theme-toggle" class="btn">🌙</button>
    </header>

    <div class="layout">
        <aside class="sidebar">
            <h4>Départements</h4>
            <ul class="departements-list">
                <li>Tous les départements</li>
                <?php foreach ($departementsNames as $departement): ?>

                <li class="muted">

                    <?php echo htmlspecialchars($departement['nom']); ?>

                </li>
                <?php endforeach; ?>
            </ul>
        </aside>

        <main class="main">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px">
                <h2>Offres d'emploi</h2>
                <div>Nombre d'offres: <?php echo count($profils); ?></div>
            </div>

            <?php if (empty($profils)): ?>
            <div class="profil-card">
                <p>Aucune offre d'emploi disponible pour le moment.</p>
            </div>
            <?php else: ?>
            <?php foreach ($profils as $profil): ?>
            <div class="profil-card">
                <div class="profil-header">
                    <h3 class="profil-title"><?php echo htmlspecialchars($profil['titre']); ?></h3>
                    <?php if (!empty($profil['niveau_urgence'])): ?>
                    <span class="urgence-badge urgence-<?php echo strtolower($profil['niveau_urgence']); ?>">
                        <?php echo htmlspecialchars($profil['niveau_urgence']); ?>
                    </span>
                    <?php endif; ?>
                </div>

                <div class="profil-details">
                    <div class="detail-item">
                        <span class="detail-label">Département</span>
                        <span class="detail-value"><?php echo htmlspecialchars($profil['departement']); ?></span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Salaire</span>
                        <span class="detail-value">
                            <?php 
                                    echo number_format($profil['salaire_min'], 0, ',', ' ') . ' - ' . 
                                         number_format($profil['salaire_max'], 0, ',', ' ') . ' FCFA';
                                    ?>
                        </span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Date limite</span>
                        <span class="detail-value date-limite">
                            <?php echo date('d/m/Y', strtotime($profil['date_limite'])); ?>
                        </span>
                    </div>
                </div>

                <!-- Dans la boucle foreach des profils, ajoutez ce bouton -->
                <div style="text-align: right; margin-top: 10px;">
                    <a href="/filtres-cv/<?php echo $profil['id']; ?>" style="text-decoration: none;">
                        <button
                            style="background: #6c757d; color: white; padding: 5px 10px; border: none; border-radius: 4px; cursor: pointer;">
                            📊 Voir les CV
                        </button>
                    </a>
                    <a href="/profil/<?php echo $profil['id']; ?>">
                        <button class="btn-postuler">Postuler</button>
                    </a>
                </div>
            </div>


            <?php endforeach; ?>
            <?php endif; ?>
        </main>
    </div>

    <script src="./assets/js/js_home.js"></script>
</body>

</html>