<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Home · Gestion RH</title>
    <link rel="stylesheet" href="./assets/css/style_home.css">
</head>
<body>
    <header>
        <div class="logo">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-briefcase" viewBox="0 0 16 16">
                <path d="M6.5 1A1.5 1.5 0 0 0 5 2.5V3H1.5A1.5 1.5 0 0 0 0 4.5v8A1.5 1.5 0 0 0 1.5 14h13a1.5 1.5 0 0 0 1.5-1.5v-8A1.5 1.5 0 0 0 14.5 3H11v-.5A1.5 1.5 0 0 0 9.5 1h-3zm0 1h3a.5.5 0 0 1 .5.5V3H6v-.5a.5.5 0 0 1 .5-.5zm1.5 4a1 1 0 0 1 1-1h1a1 1 0 0 1 1 1v1a1 1 0 0 1-1 1H9a1 1 0 0 1-1-1V6zM1.5 4h13a.5.5 0 0 1 .5.5v8a.5.5 0 0 1-.5.5h-13a.5.5 0 0 1-.5-.5v-8a.5.5 0 0 1 .5-.5z"/>
            </svg>
            <strong>Gestion RH</strong>
        </div>

        <div class="search">
            <input placeholder="Search candidates or jobs..." />
        </div>

        <div class="nav-actions">
            <a href="/login" class="muted">Connexion</a>
            <a href="/register" class="muted">Inscription</a>
            <a href="/profils" class="muted">Profils</a>
            <div class="avatar" id="profile-btn" title="Profile"></div>
        </div>

        <button id="theme-toggle" class="btn">🌙</button>
    </header>

    <div class="layout">
        <aside class="sidebar">
            <h4>Menu RH</h4>
            <ul style="margin-top:10px;list-style:none">
                <li><a href="/profils" class="muted">Gestion des profils</a></li>
                <li><a href="/deposer-dossier/1" class="muted">Déposer une candidature</a></li>
                <li><a href="/filtres-cv/1" class="muted">Filtrer les CV</a></li>
                <li><a href="/candidats-satisfaisants/1" class="muted">Candidats satisfaisants</a></li>
                <li><a href="/verifier-candidats/1" class="muted">Vérifier candidats</a></li>
                <li><a href="/showTest" class="muted">Tests RH</a></li>
            </ul>
            <div style="margin-top:12px"><a href="/deposer-dossier/1">Nouveau poste</a></div>
        </aside>

        <main class="main">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px">
                <h2>Activité récente</h2>
                <div class="muted">Connecté en tant que <span id="current-user">Directeur RH</span></div>
            </div>

            <div class="repo">
                <h3>Poste: Développeur Senior</h3>
                <p class="muted">Nouveau poste ouvert pour recrutement. <a href="/deposer-dossier/1">Voir détails</a></p>
            </div>

            <div class="repo">
                <h3>Filtrage CV: Analyste RH</h3>
                <p class="muted">10 CV filtrés pour le poste d'Analyste RH. <a href="/filtres-cv/1">Voir résultats</a></p>
            </div>

            <div class="repo">
                <h3>Candidats satisfaisants</h3>
                <p class="muted">5 candidats retenus pour le poste de Manager RH. <a href="/candidats-satisfaisants/1">Voir la liste</a></p>
            </div>
        </main>
    </div>

    <script src="./assets/js/js_home.js"></script>
</body>
</html>