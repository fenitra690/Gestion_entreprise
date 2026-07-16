<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dépôt de Candidature - Système de Gestion</title>
    <link rel="shortcut icon" type="image/png" href="../../../assets/images/logos/favicon.png" />
    <link rel="stylesheet" href="../../../assets/css/neoflux.min.css" />
    <style>
/* ========================================
   FORM UPLOAD - DESIGN PREMIUM
   Compatible avec styles1.css - Léger & pro
   Palette verte, Inter, focus upload, responsive
   ======================================== */

/* Conteneur principal */
.form-container {
    max-width: 50rem;
    margin: 3.125rem auto;
    padding: 1.25rem;
    width: 100%;
}

/* Section de formulaire */
.form-section {
    background: var(--color-surface);
    border: 1px solid var(--color-border);
    border-radius: var(--radius-lg);
    padding: 1.5rem;
    margin-bottom: 1.5rem;
    box-shadow: var(--shadow-sm);
    transition: var(--transition-base);
}

.form-section:hover {
    box-shadow: var(--shadow-lg);
    border-color: var(--primary-light);
}

/* Titre */
.form-title {
    font-size: 1.125rem;
    font-weight: 700;
    margin-bottom: 0.75rem;
    color: var(--primary-dark);
    letter-spacing: -0.02em;
}

/* Groupe champ */
.form-group {
    margin-bottom: 1.25rem;
}

label {
    display: block;
    margin-bottom: 0.375rem;
    font-weight: 600;
    color: var(--color-muted);
    font-size: 0.875rem;
    text-transform: uppercase;
    letter-spacing: 0.05em;
}

/* Champ fichier */
input[type="file"] {
    width: 100%;
    padding: 1.5rem;
    border: 2px dashed var(--color-border);
    border-radius: var(--radius-md);
    background: var(--color-bg-secondary);
    font-size: 0.9375rem;
    color: var(--color-text);
    cursor: pointer;
    transition: var(--transition-fast);
    text-align: center;
    position: relative;
}

input[type="file"]::file-selector-button {
    background: var(--primary);
    color: white;
    border: none;
    padding: 0.625rem 1.25rem;
    border-radius: var(--radius-sm);
    font-weight: 600;
    cursor: pointer;
    margin-right: 1rem;
    transition: var(--transition-fast);
}

input[type="file"]:hover::file-selector-button {
    background: var(--primary-dark);
}

input[type="file"]:focus {
    outline: none;
    border-color: var(--primary);
    box-shadow: 0 0 0 3px var(--primary-light);
}

/* Info fichier */
.file-info {
    font-size: 0.875rem;
    color: var(--color-muted);
    margin-top: 0.375rem;
    font-style: italic;
    display: flex;
    align-items: center;
    gap: 0.375rem;
}

.file-info::before {
    content: "Info";
    color: var(--info);
    font-weight: bold;
}

/* Bouton soumission */
.btn-submit {
    background: var(--primary);
    color: white;
    padding: 0.9375rem 1.875rem;
    border: none;
    border-radius: var(--radius-sm);
    font-size: 1rem;
    font-weight: 600;
    cursor: pointer;
    transition: var(--transition-fast);
    box-shadow: var(--shadow-xs);
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
}

.btn-submit:hover {
    background: var(--primary-dark);
    transform: translateY(-1px);
    box-shadow: var(--shadow-md);
}

.btn-submit:active {
    transform: translateY(0);
}

/* Dark mode */
body.dark-theme .form-section {
    background: var(--color-surface-dark);
    border-color: var(--color-border-dark);
}

body.dark-theme input[type="file"] {
    background: var(--color-bg-dark);
    color: var(--color-text-dark);
    border-color: var(--color-border-dark);
}

body.dark-theme .file-info {
    color: var(--color-muted-dark);
}

body.dark-theme .file-info::before {
    color: var(--info-light);
}

/* Responsive */
@media (max-width: 768px) {
    .form-container {
        margin: 2rem auto;
        padding: 1rem;
    }
    
    .form-section {
        padding: 1.25rem;
    }
    
    input[type="file"] {
        padding: 1.25rem;
        font-size: 0.875rem;
    }
    
    .btn-submit {
        width: 100%;
        justify-content: center;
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
                    <img src="../../../assets/images/logos/logo-wrappxel.svg" alt="" width="150">
                </a>
            </div>
            <div class="d-lg-flex align-items-center gap-2">
                <h3 class="text-white mb-2 mb-lg-0 fs-5 text-center">Dépôt de Candidature</h3>
            </div>
        </div>

        <!-- Sidebar Start -->
        <aside class="left-sidebar">
            <div>
                <div class="brand-logo d-flex align-items-center justify-content-between">
                    <a href="./index.html" class="text-nowrap logo-img">
                        <img class="logoimg" src="../../../assets/img/logo.png" alt="" />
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
                                    <img src="../../../assets/images/profile/user-1.jpg" alt="" width="35" height="35"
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
                    <div class="form-container">
                        <h1 class="form-title">Dépôt de candidature</h1>
                        <form action="/deposer-dossier/<?php echo $poste_id; ?>/traiter-candidature" method="POST" enctype="multipart/form-data">
                            <div class="form-section">
                                <h2 class="form-title">Documents requis</h2>
                                <!-- <div class="form-group">
                                    <label>Curriculum Vitae (CV) *</label>
                                    <input type="file" name="cv" accept=".pdf,.doc,.docx" required>
                                    <div class="file-info">Formats acceptés: PDF, DOC, DOCX (max 5MB)</div>
                                </div> -->
                                <div class="form-group">
                                    <label>Lettre de motivation *</label>
                                    <input type="file" name="lettre_motivation" accept=".pdf,.doc,.docx" required>
                                    <div class="file-info">Formats acceptés: PDF, DOC, DOCX (max 5MB)</div>
                                </div>
                                <div class="form-group">
                                    <label>Copie des diplômes *</label>
                                    <input type="file" name="diplome" accept=".pdf,.jpg,.jpeg,.png" required>
                                    <div class="file-info">Formats acceptés: PDF, JPG, PNG (max 5MB)</div>
                                </div>
                                <div class="form-group">
                                    <label>Pièce d'identité *</label>
                                    <input type="file" name="piece_identite" accept=".pdf,.jpg,.jpeg,.png" required>
                                    <div class="file-info">Carte nationale d'identité, passeport ou permis de conduire</div>
                                </div>
                                <div class="form-group">
                                    <label>Autres documents (optionnel)</label>
                                    <input type="file" name="autres_documents" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                                    <div class="file-info">Certificats, attestations, etc.</div>
                                </div>
                            </div>
                            <button type="submit" class="btn-submit">Soumettre ma candidature</button>
                        </form>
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

    <script src="../../../assets/libs/jquery/dist/jquery.min.js"></script>
    <script src="../../../assets/libs/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../../../assets/js/sidebarmenu.js"></script>
    <script src="../../../assets/js/app.min.js"></script>
    <script src="../../../assets/libs/apexcharts/dist/apexcharts.min.js"></script>
    <script src="../../../assets/libs/simplebar/dist/simplebar.js"></script>
    <script src="../../../assets/js/dashboard.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/iconify-icon@1.0.8/dist/iconify-icon.min.js"></script>
</body>
</html>