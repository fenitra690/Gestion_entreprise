<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Détails de l'offre - Système de Gestion</title>
    <link rel="shortcut icon" type="image/png" href="../assets/images/logos/favicon.png" />
    <link rel="stylesheet" href="../assets/css/neoflux.min.css" />
    <style>
/* ========================================
   PROFIL DETAIL - GOAT EDITION
   Compatible avec styles1.css - Design premium
   Glassmorphism, animations, micro-interactions
   Dark mode, responsive, 100% pro
   ======================================== */

/* ========================================
   CONTENEUR PRINCIPAL
   ======================================== */
   .profil-detail-container {
    max-width: 90rem;
    margin: 2rem auto;
    display: flex;
    gap: 1.625rem;
    padding: 0 1rem;
    flex-wrap: wrap;
}

/* ========================================
   SECTION DÉTAIL - GLASS CARD
   ======================================== */
.detail-section {
    flex: 1;
    min-width: 18.75rem;
    background: var(--color-surface);
    border: 1px solid var(--color-border);
    border-radius: var(--radius-xl);
    padding: 1.5rem;
    margin-bottom: 1.5rem;
    box-shadow: var(--shadow-sm);
    transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    position: relative;
    overflow: hidden;
    backdrop-filter: blur(8px);
    -webkit-backdrop-filter: blur(8px);
}

.detail-section::before {
    content: '';
    position: absolute;
    top: 0; left: 0; right: 0; bottom: 0;
    background: linear-gradient(135deg, rgba(255,255,255,0.05), transparent 50%);
    pointer-events: none;
    z-index: -1;
    opacity: 0;
    transition: opacity 0.4s ease;
}

.detail-section:hover::before {
    opacity: 1;
}

.detail-section:hover {
    transform: translateY(-8px) scale(1.01);
    box-shadow: var(--shadow-xl),
                0 0 30px rgba(16, 185, 129, 0.15);
    border-color: var(--primary-light);
}

/* ========================================
   HEADER SECTION
   ======================================== */
.detail-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 1.25rem;
    flex-wrap: wrap;
    gap: 1rem;
}

.detail-title {
    font-size: 1.5rem;
    font-weight: 700;
    margin: 0;
    color: var(--primary-dark);
    letter-spacing: -0.03em;
    text-shadow: 0 1px 1px rgba(0,0,0,0.05);
}

.detail-subtitle {
    color: var(--color-muted);
    margin: 0.3125rem 0 0.9375rem;
    font-size: 0.9375rem;
    font-style: italic;
}

/* ========================================
   GRILLE DÉTAILS
   ======================================== */
.detail-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(15.625rem, 1fr));
    gap: 1rem;
    margin-bottom: 1.25rem;
}

.detail-item {
    display: flex;
    flex-direction: column;
    background: var(--color-bg-secondary);
    padding: 0.875rem;
    border-radius: var(--radius-md);
    border: 1px solid var(--color-border);
    transition: var(--transition-fast);
}

.detail-item:hover {
    background: var(--color-hover);
    border-color: var(--primary-light);
    transform: translateY(-2px);
}

.detail-label {
    font-size: 0.75rem;
    color: var(--color-muted);
    margin-bottom: 0.25rem;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    font-weight: 600;
}

.detail-value {
    font-size: 1rem;
    font-weight: 600;
    color: var(--color-text);
}

/* ========================================
   TITRE SECTION
   ======================================== */
.section-title {
    font-size: 1.125rem;
    font-weight: 700;
    margin: 1.25rem 0 0.625rem;
    padding-bottom: 0.625rem;
    border-bottom: 2px solid var(--primary);
    color: var(--primary-dark);
    position: relative;
}

.section-title::after {
    content: '';
    position: absolute;
    bottom: -2px;
    left: 0;
    width: 3.75rem;
    height: 2px;
    background: var(--primary);
    border-radius: 1px;
}

/* ========================================
   LISTE COMPÉTENCES
   ======================================== */
.competence-list {
    list-style: none;
    padding: 0;
    margin: 0;
}

.competence-item {
    padding: 0.625rem 0;
    border-bottom: 1px dashed var(--color-border);
    display: flex;
    justify-content: space-between;
    align-items: center;
    transition: var(--transition-fast);
}

.competence-item:hover {
    background: var(--color-hover);
    padding-left: 0.5rem;
    border-radius: var(--radius-sm);
}

.competence-obligatoire::after {
    content: " *";
    color: var(--danger);
    font-weight: bold;
    animation: pulse 2s infinite;
}

@keyframes pulse {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.5; }
}

/* ========================================
   BOUTON DÉPOSER
   ======================================== */
.btn-deposer {
    background: linear-gradient(135deg, var(--primary), var(--primary-dark));
    color: white;
    border: none;
    padding: 0.75rem 1.5rem;
    border-radius: var(--radius-lg);
    cursor: pointer;
    font-weight: 600;
    font-size: 1rem;
    margin-top: 1.25rem;
    width: 100%;
    position: relative;
    overflow: hidden;
    transition: all 0.4s ease;
    box-shadow: var(--shadow-md);
    text-transform: uppercase;
    letter-spacing: 0.05em;
}

.btn-deposer::before {
    content: '';
    position: absolute;
    top: 0; left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
    transition: left 0.6s;
}

.btn-deposer:hover {
    background: linear-gradient(135deg, var(--primary-dark), #047857);
    transform: translateY(-3px);
    box-shadow: var(--shadow-xl),
                0 0 20px rgba(16, 185, 129, 0.3);
}

.btn-deposer:hover::before {
    left: 100%;
}

.btn-deposer:active {
    transform: translateY(0);
}

/* ========================================
   BADGES URGENCE
   ======================================== */
.urgence-badge {
    font-size: 0.75rem;
    font-weight: 700;
    padding: 0.25rem 0.5rem;
    border-radius: 0.25rem;
    color: white;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    box-shadow: 0 1px 3px rgba(0,0,0,0.2);
}

.urgence-haute {
    background: linear-gradient(135deg, #dc2626, #b91c1c);
    animation: urgentPulse 2s infinite;
}

.urgence-moyenne {
    background: linear-gradient(135deg, #f59e0b, #d97706);
}

.urgence-basse {
    background: linear-gradient(135deg, var(--primary), var(--primary-dark));
}

@keyframes urgentPulse {
    0%, 100% { box-shadow: 0 1px 3px rgba(0,0,0,0.2); }
    50% { box-shadow: 0 0 15px rgba(220, 38, 38, 0.6); }
}

/* ========================================
   DATE LIMITE & INFO
   ======================================== */
.date-limite {
    color: var(--danger);
    font-weight: 700;
    font-size: 1rem;
    display: flex;
    align-items: center;
    gap: 0.375rem;
}

.date-limite::before {
    content: "Warning";
    font-weight: bold;
}

.obligatoire-info {
    font-size: 0.875rem;
    color: var(--color-muted);
    margin-top: 0.625rem;
    font-style: italic;
    display: flex;
    align-items: center;
    gap: 0.375rem;
}

.obligatoire-info::before {
    content: "Info";
    color: var(--info);
}

/* ========================================
   DARK MODE
   ======================================== */
body.dark-theme .detail-section {
    background: var(--color-surface-dark);
    border-color: var(--color-border-dark);
}

body.dark-theme .detail-item {
    background: var(--color-bg-dark);
    border-color: var(--color-border-dark);
}

body.dark-theme .competence-item:hover {
    background: rgba(34, 197, 94, 0.1);
}

body.dark-theme .section-title {
    color: var(--primary-light);
    border-color: var(--primary-light);
}

body.dark-theme .section-title::after {
    background: var(--primary-light);
}

/* ========================================
   RESPONSIVE
   ======================================== */
@media (max-width: 992px) {
    .profil-detail-container {
        flex-direction: column;
    }
    
    .detail-section {
        min-width: 100%;
    }
}

@media (max-width: 576px) {
    .detail-grid {
        grid-template-columns: 1fr;
    }
    
    .detail-title {
        font-size: 1.375rem;
    }
    
    .btn-deposer {
        font-size: 0.9375rem;
        padding: 0.625rem 1rem;
    }
}
    </style>
</head>
<body>
    <!-- Body Wrapper -->
    <div class="page-wrapper" id="main-wrapper" data-layout="vertical" data-navbarbg="skin6" data-sidebartype="full"
        data-sidebar-position="fixed" data-header-position="fixed">

        <!-- App Topstrip -->
        <div class="app-topstrip bg-dark py-6 px-3 w-100 d-lg-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center justify-content-center gap-5 mb-2 mb-lg-0">
                <a class="d-flex justify-content-center" href="#">
                    <img src="../assets/images/logos/logo-wrappxel.svg" alt="" width="150">
                </a>
            </div>
            <div class="d-lg-flex align-items-center gap-2">
                <h3 class="text-white mb-2 mb-lg-0 fs-5 text-center">Détails de l'offre</h3>
            </div>
        </div>

        <!-- Sidebar Start -->
        <aside class="left-sidebar">
            <div>
                <div class="brand-logo d-flex align-items-center justify-content-between">
                    <a href="./index.html" class="text-nowrap logo-img">
                        <img class="logoimg" src="../assets/img/logo.png" alt="" />
                    </a>
                    <div class="close-btn d-xl-none d-block sidebartoggler cursor-pointer" id="sidebarCollapse">
                        <i class="ti ti-x fs-6"></i>
                    </div>
                </div>

                <!-- Sidebar navigation -->
                <nav class="sidebar-nav scroll-sidebar" data-simplebar="">
                    <ul id="sidebarnav">
                        <li class="nav-small-cap">
                            <iconify-icon icon="solar:menu-dots-linear" class="nav-small-cap-icon fs-4"></iconify-icon>
                            <span class="hide-menu">Tableau de Bord</span>
                        </li>
                        <li class="sidebar-item">
                            <a class="sidebar-link" href="/candidate/dashboard" aria-expanded="false">
                                <i class="ti ti-atom"></i>
                                <span class="hide-menu">Dashboard</span>
                            </a>
                        </li>

                        <li class="nav-small-cap">
                            <iconify-icon icon="solar:menu-dots-linear" class="nav-small-cap-icon fs-4"></iconify-icon>
                            <span class="hide-menu">Actions</span>
                        </li>
                        <li class="sidebar-item">
                            <a class="sidebar-link" href="/candidate/annonces" aria-expanded="false">
                                <i class="ti ti-news"></i>
                                <span class="hide-menu">Annonces</span>
                            </a>
                        </li>



                        <li class="nav-small-cap">
                            <iconify-icon icon="solar:menu-dots-linear" class="nav-small-cap-icon fs-4"></iconify-icon>
                            <span class="hide-menu">Compte</span>
                        </li>
                        <li class="sidebar-item">
                            <a class="sidebar-link" href="/logout" aria-expanded="false">
                                <i class="ti ti-logout"></i>
                                <span class="hide-menu">Déconnexion</span>
                            </a>
                        </li>
                    </ul>
                </nav>
                <!-- End Sidebar navigation -->
            </div>
        </aside>
        <!-- Sidebar End -->

        <!-- Main wrapper -->
        <div class="body-wrapper">
            <!-- Header Start -->
            <header class="app-header">
                <nav class="navbar navbar-expand-lg navbar-light">
                    <ul class="navbar-nav">
                        <li class="nav-item d-block d-xl-none">
                            <a class="nav-link sidebartoggler" id="headerCollapse" href="javascript:void(0)">
                                <i class="ti ti-menu-2"></i>
                            </a>
                        </li>
                    </ul>
                    <div class="navbar-collapse justify-content-end px-0" id="navbarNav">
                        <ul class="navbar-nav flex-row ms-auto align-items-center justify-content-end">
                            <li class="nav-item dropdown">
                                <a class="nav-link" href="javascript:void(0)" id="drop2" data-bs-toggle="dropdown"
                                    aria-expanded="false">
                                    <img src="../assets/images/profile/user-1.jpg" alt="" width="35" height="35"
                                        class="rounded-circle">
                                </a>
                                <div class="dropdown-menu dropdown-menu-end dropdown-menu-animate-up"
                                    aria-labelledby="drop2">
                                    <div class="message-body">
                                        <a href="javascript:void(0)"
                                            class="d-flex align-items-center gap-2 dropdown-item">
                                            <i class="ti ti-user fs-6"></i>
                                            <p class="mb-0 fs-3">Mon Profil</p>
                                        </a>
                                        <a href="/logout"
                                            class="btn btn-outline-primary mx-3 mt-2 d-block">Déconnexion</a>
                                    </div>
                                </div>
                            </li>
                        </ul>
                    </div>
                </nav>
            </header>
            <!-- Header End -->

            <div class="body-wrapper-inner">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="profil-detail-container">
                                <div class="detail-section">
                                    <div class="detail-header">
                                        <div>
                                            <h1 class="detail-title"><?php echo htmlspecialchars($profil['titre']); ?></h1>
                                            <p class="detail-subtitle"><?php echo htmlspecialchars($profil['departement']); ?></p>
                                        </div>
                                        <?php if (!empty($profil['niveau_urgence'])): ?>
                                        <span class="urgence-badge urgence-<?php echo strtolower($profil['niveau_urgence']); ?>">
                                            <?php echo htmlspecialchars($profil['niveau_urgence']); ?>
                                        </span>
                                        <?php endif; ?>
                                    </div>

                                    <div class="detail-grid">
                                        <div class="detail-item">
                                            <span class="detail-label">Salaire proposé</span>
                                            <span class="detail-value">
                                                <?php 
                                                echo number_format($profil['salaire_min'], 0, ',', ' ') . ' - ' . 
                                                     number_format($profil['salaire_max'], 0, ',', ' ') . ' FCFA';
                                                ?>
                                            </span>
                                        </div>
                                        <div class="detail-item">
                                            <span class="detail-label">Date limite de candidature</span>
                                            <span class="detail-value date-limite">
                                                <?php echo date('d/m/Y', strtotime($profil['date_limite'])); ?>
                                            </span>
                                        </div>
                                        <div class="detail-item">
                                            <span class="detail-label">Statut du poste</span>
                                            <span class="detail-value"><?php echo htmlspecialchars($profil['statut_poste']); ?></span>
                                        </div>
                                    </div>

                                    <h3 class="section-title">Description du poste</h3>
                                    <p><?php echo nl2br(htmlspecialchars($profil['description_poste'])); ?></p>

                                    <h3 class="section-title">Description du département</h3>
                                    <p><?php echo nl2br(htmlspecialchars($profil['description_departement'])); ?></p>

                                    <div style="text-align: right;">
                                        <a href="/deposer-dossier/<?php echo $profil['id']; ?>">
                                            <button class="btn-deposer">Déposer un dossier</button>
                                        </a>
                                    </div>
                                </div>

                                <div class="detail-section">
                                    <h2 class="section-title">Profil recherché</h2>

                                    <div class="detail-grid">
                                        <?php if (!empty($profil['annee_experience'])): ?>
                                        <div class="detail-item">
                                            <span class="detail-label">Années d'expérience</span>
                                            <span class="detail-value">
                                                <?php echo $profil['annee_experience']; ?> ans
                                                <?php if ($profil['annee_experience_obligatoire']): echo '*'; endif; ?>
                                            </span>
                                        </div>
                                        <?php endif; ?>

                                        <?php if (!empty($profil['age_min']) || !empty($profil['age_max'])): ?>
                                        <div class="detail-item">
                                            <span class="detail-label">Tranche d'âge</span>
                                            <span class="detail-value">
                                                <?php 
                                                if (!empty($profil['age_min']) && !empty($profil['age_max'])) {
                                                    echo $profil['age_min'] . ' - ' . $profil['age_max'] . ' ans';
                                                } elseif (!empty($profil['age_min'])) {
                                                    echo 'À partir de ' . $profil['age_min'] . ' ans';
                                                } elseif (!empty($profil['age_max'])) {
                                                    echo 'Jusqu\'à ' . $profil['age_max'] . ' ans';
                                                }
                                                if ($profil['age_obligatoire']): echo '*'; endif;
                                                ?>
                                            </span>
                                        </div>
                                        <?php endif; ?>

                                        <?php if (!empty($profil['genre'])): ?>
                                        <div class="detail-item">
                                            <span class="detail-label">Genre</span>
                                            <span class="detail-value">
                                                <?php echo htmlspecialchars($profil['genre']); ?>
                                                <?php if ($profil['genre_obligatoire']): echo '*'; endif; ?>
                                            </span>
                                        </div>
                                        <?php endif; ?>

                                        <?php if (!empty($profil['type_diplome'])): ?>
                                        <div class="detail-item">
                                            <span class="detail-label">Type de diplôme</span>
                                            <span class="detail-value">
                                                <?php echo htmlspecialchars($profil['type_diplome']); ?>
                                                <?php if (!empty($profil['filiere'])): ?>
                                                (<?php echo htmlspecialchars($profil['filiere']); ?>)
                                                <?php endif; ?>
                                                <?php if ($profil['diplome_obligatoire']): echo '*'; endif; ?>
                                            </span>
                                        </div>
                                        <?php endif; ?>
                                    </div>

                                    <?php if (!empty($competences)): ?>
                                    <h3 class="section-title">Compétences requises</h3>
                                    <ul class="competence-list">
                                        <?php foreach ($competences as $competence): ?>
                                        <li class="competence-item <?php echo $competence['est_obligatoire'] ? 'competence-obligatoire' : ''; ?>">
                                            <?php echo htmlspecialchars($competence['libelle']); ?>
                                        </li>
                                        <?php endforeach; ?>
                                    </ul>
                                    <?php endif; ?>

                                    <p class="obligatoire-info">* Champs obligatoires</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Footer Start -->
            <footer class="footer">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-md-6 text-center text-md-start">
                            <p class="mb-0">© 2025 Système de Gestion</p>
                        </div>
                        <div class="col-md-6 text-center text-md-end">
                            <p class="mb-0">Conçu par <a href="https://wrappixel.com" target="_blank" class="text-primary">WrapPixel</a></p>
                        </div>
                    </div>
                </div>
            </footer>
            <!-- Footer End -->
        </div>
        <!-- Main wrapper End -->
    </div>
    <!-- Body Wrapper End -->

    <script src="../assets/libs/jquery/dist/jquery.min.js"></script>
    <script src="../assets/libs/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/js/sidebarmenu.js"></script>
    <script src="../assets/js/app.min.js"></script>
    <script src="../assets/libs/apexcharts/dist/apexcharts.min.js"></script>
    <script src="../assets/libs/simplebar/dist/simplebar.js"></script>
    <script src="../assets/js/dashboard.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/iconify-icon@1.0.8/dist/iconify-icon.min.js"></script>
</body>
</html>