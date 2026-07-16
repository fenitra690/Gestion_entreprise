<!doctype html>
<html lang="fr">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>Inscription · Système de Gestion</title>
   
</head>

<body>
    <style>
        /* =======================================================
   STYLE_HOME.CSS — Thème noir/vert/blanc moderne
   Version GOAT Edition ✨
   ======================================================= */

:root {
    --bg-dark: #0d0f10;
    --bg-card: rgba(255, 255, 255, 0.08);
    --primary: #10b981;
    --primary-light: #34d399;
    --text-light: #f9fafb;
    --text-muted: #9ca3af;
    --radius: 10px;
    --transition: all 0.3s ease;
    --shadow: 0 4px 20px rgba(0,0,0,0.4);
}

/* =======================================================
   GLOBAL
   ======================================================= */
html, body {
    background: var(--bg-dark);
    color: var(--text-light);
    font-family: "Inter", "Poppins", sans-serif;
    margin: 0;
    padding: 0;
    height: 100%;
}

a {
    text-decoration: none;
    color: var(--primary-light);
    transition: var(--transition);
}

a:hover {
    color: #fff;
    text-shadow: 0 0 8px var(--primary-light);
}

/* =======================================================
   HEADER
   ======================================================= */
header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 16px 40px;
    background: rgba(255,255,255,0.05);
    backdrop-filter: blur(10px);
    border-bottom: 1px solid rgba(255,255,255,0.1);
    box-shadow: var(--shadow);
    position: sticky;
    top: 0;
    z-index: 10;
}

header .logo {
    display: flex;
    align-items: center;
    gap: 8px;
    color: var(--primary-light);
    font-weight: 700;
    font-size: 1.1rem;
}

header svg {
    width: 22px;
    height: 22px;
    color: var(--primary);
}

header nav .small-link {
    color: var(--text-light);
    font-weight: 500;
    transition: var(--transition);
}

header nav .small-link:hover {
    color: var(--primary);
}

#theme-toggle {
    background: none;
    border: 1px solid rgba(255,255,255,0.2);
    color: var(--text-light);
    border-radius: 50%;
    width: 36px;
    height: 36px;
    font-size: 18px;
    cursor: pointer;
    transition: var(--transition);
}

#theme-toggle:hover {
    background: var(--primary);
    color: var(--bg-dark);
    transform: rotate(15deg);
}

/* =======================================================
   LAYOUT PRINCIPAL
   ======================================================= */
.container {
    max-width: 1200px;
    margin: 50px auto;
    padding: 0 20px;
}

.grid {
    display: grid;
    grid-template-columns: 1.1fr 0.9fr;
    gap: 60px;
    align-items: center;
}

/* =======================================================
   SECTION HERO
   ======================================================= */
.hero h1 {
    font-size: 2.4rem;
    font-weight: 700;
    color: #fff;
    margin-bottom: 12px;
}

.hero p {
    color: var(--text-muted);
    font-size: 1rem;
    line-height: 1.5;
}

.hero ul {
    list-style: none;
    margin-top: 20px;
    padding-left: 0;
}

.hero li {
    color: var(--text-muted);
    padding-left: 22px;
    position: relative;
    margin-bottom: 8px;
}

.hero li::before {
    content: "✔";
    position: absolute;
    left: 0;
    color: var(--primary);
    font-weight: bold;
}

/* =======================================================
   FORMULAIRE (CARD)
   ======================================================= */
.card {
    background: var(--bg-card);
    backdrop-filter: blur(18px);
    border-radius: var(--radius);
    padding: 32px;
    box-shadow: var(--shadow);
    border: 1px solid rgba(255,255,255,0.1);
    transition: var(--transition);
    animation: fadeInUp 0.8s ease-out;
}

.card:hover {
    border-color: rgba(16,185,129,0.3);
    box-shadow: 0 0 25px rgba(16,185,129,0.2);
    transform: translateY(-4px);
}

.card h3 {
    text-align: center;
    color: #fff;
}

/* =======================================================
   FORMULAIRE CHAMPS
   ======================================================= */
.form-group {
    margin-bottom: 18px;
    display: flex;
    flex-direction: column;
}

.form-group label {
    color: #e5e7eb;
    font-size: 0.9rem;
    margin-bottom: 6px;
    letter-spacing: 0.03em;
    text-transform: uppercase;
}

input, select {
    background: rgba(255,255,255,0.08);
    border: 1px solid rgba(255,255,255,0.15);
    border-radius: var(--radius);
    padding: 10px 14px;
    color: #fff;
    font-size: 1rem;
    outline: none;
    transition: var(--transition);
}

input:focus, select:focus {
    border-color: var(--primary);
    box-shadow: 0 0 0 4px rgba(16,185,129,0.2);
    transform: scale(1.02);
}

/* =======================================================
   BOUTONS
   ======================================================= */
.btn-primary {
    background: linear-gradient(135deg, var(--primary), #047857);
    border: none;
    color: white;
    padding: 12px 18px;
    font-weight: 700;
    border-radius: var(--radius);
    font-size: 1rem;
    cursor: pointer;
    transition: var(--transition);
    width: 100%;
    box-shadow: 0 4px 15px rgba(16,185,129,0.3);
    text-transform: uppercase;
    letter-spacing: 0.05em;
}

.btn-primary:hover {
    background: linear-gradient(135deg, #059669, #065f46);
    box-shadow: 0 0 25px rgba(16,185,129,0.4);
    transform: translateY(-2px);
}

/* =======================================================
   LIENS SECONDAIRES
   ======================================================= */
.create {
    text-align: center;
    margin-top: 10px;
    color: var(--text-muted);
    font-size: 0.9rem;
}

.create a {
    color: var(--primary-light);
    font-weight: 600;
    transition: var(--transition);
}

.create a:hover {
    color: #fff;
    text-shadow: 0 0 10px var(--primary-light);
}

/* =======================================================
   ANIMATIONS
   ======================================================= */
@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* =======================================================
   RESPONSIVE DESIGN
   ======================================================= */
@media (max-width: 900px) {
    .grid {
        grid-template-columns: 1fr;
        gap: 30px;
        text-align: center;
    }

    .hero h1 {
        font-size: 2rem;
    }

    .card {
        padding: 24px;
    }
}

@media (max-width: 600px) {
    header {
        flex-direction: column;
        gap: 12px;
        text-align: center;
    }

    .hero h1 {
        font-size: 1.7rem;
    }

    .btn-primary {
        font-size: 0.95rem;
    }
}

    </style>
    <header>
        <div class="logo">
        <div class="logo">
            <!-- SVG modifié pour représenter une entreprise -->
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-building" viewBox="0 0 16 16">
            <path d="M4 2.5a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5h-1a.5.5 0 0 1-.5-.5zm3 0a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5h-1a.5.5 0 0 1-.5-.5zm3.5-.5a.5.5 0 0 0-.5.5v1a.5.5 0 0 0 .5.5h1a.5.5 0 0 0 .5-.5v-1a.5.5 0 0 0-.5-.5zM4 5.5a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5h-1a.5.5 0 0 1-.5-.5zM7.5 5a.5.5 0 0 0-.5.5v1a.5.5 0 0 0 .5.5h1a.5.5 0 0 0 .5-.5v-1a.5.5 0 0 0-.5-.5zm2.5.5a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5h-1a.5.5 0 0 1-.5-.5zM4.5 8a.5.5 0 0 0-.5.5v1a.5.5 0 0 0 .5.5h1a.5.5 0 0 0 .5-.5v-1a.5.5 0 0 0-.5-.5zm2.5.5a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5h-1a.5.5 0 0 1-.5-.5zm3.5-.5a.5.5 0 0 0-.5.5v1a.5.5 0 0 0 .5.5h1a.5.5 0 0 0 .5-.5v-1a.5.5 0 0 0-.5-.5z"/>
            <path d="M2 1a1 1 0 0 1 1-1h10a1 1 0 0 1 1 1v14a1 1 0 0 1-1 1H3a1 1 0 0 1-1-1zm11 0H3v14h3v-2.5a.5.5 0 0 1 .5-.5h3a.5.5 0 0 1 .5.5V15h3z"/>
            </svg>
   
        </div>
            <strong>Enterprise Manager</strong>
        </div>
        <nav>
            <a href="/login" class="small-link">Connexion</a>
        </nav>
        <button id="theme-toggle" class="btn">🌙</button>
    </header>

    <main class="container"> 
        <div class="grid">
            <div class="hero">
                <h1>Créer un compte</h1>
                <p>Rejoignez notre plateforme de gestion d'entreprise pour accéder à toutes les fonctionnalités.</p>
                <ul style="margin-top:12px;color:#586069;line-height:1.6">
                    <li>Gestion des ressources humaines</li>
                    <li>Suivi des recrutements</li>
                    <li>Administration de la paie</li>
                    <li>Gestion des contrats</li>
                </ul>
            </div>

            <aside>
                <div class="card" id="signup-card">
                    <h3 style="margin-bottom:12px">Créer un compte</h3>
                    <form id="register-form" action="/register" method="POST">
                        <div class="form-group">
                            <label for="nom">Nom</label>
                            <input id="nom" name="nom" type="text" required />
                        </div>
                        <div class="form-group">
                            <label for="prenom">Prénom</label>
                            <input id="prenom" name="prenom" type="text" required />
                        </div>
                        <div class="form-group">
                            <label for="email">Email</label>
                            <input id="email" name="email" type="email" required />
                        </div>
                        <div class="form-group">
                            <label for="password">Mot de passe</label>
                            <input id="password" name="password" type="password" required />
                        </div>
                        <div class="form-group">
                            <label for="confirm_password">Confirmer le mot de passe</label>
                            <input id="confirm_password" name="confirm_password" type="password" required />
                        </div>
                        <div class="form-group">
                            <label for="genre_id">Genre</label>
                            <select id="genre_id" name="genre_id" required>
                                <option value="">Sélectionner un genre</option>
                                <option value="1">Homme</option>
                                <option value="2">Femme</option>
                                <option value="3">Autre</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="telephone">Téléphone</label>
                            <input id="telephone" name="telephone" type="tel" />
                        </div>
                        <div style="margin:12px 0">
                            <button class="btn btn-primary" type="submit">S'inscrire</button>
                        </div>
                        <div class="create muted">Déjà inscrit? <a class="small-link" href="/login">Se connecter</a>
                        </div>
                    </form>
                </div>
            </aside>
        </div>
    </main>

    <script>
        document.getElementById('register-form').addEventListener('submit', function(e) {
            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('confirm_password').value;
            
            if (password !== confirmPassword) {
                e.preventDefault();
                alert('Les mots de passe ne correspondent pas.');
            }
        });
    </script>
    <script src="../assets/js/js_home.js"></script>

</body>

</html>