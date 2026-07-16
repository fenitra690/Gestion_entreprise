<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Détails Employé - Système de Gestion</title>
    <link rel="shortcut icon" type="image/png" href="../../../assets/images/logos/favicon.png" />
    <link rel="stylesheet" href="../../../assets/css/neoflux.min.css" />
    <style>
/* ========================================
   EMPLOYEE PROFILE - DESIGN PREMIUM
   Compatible avec styles1.css - S'ajoute SANS conflit
   Palette verte, Inter, ombres, radius, dark mode
   ======================================== */

/* ========================================
   CARTE EMPLOYÉ
   ======================================== */
   .employee-details {
    background: var(--color-surface);
    border: 1px solid var(--color-border);
    border-radius: var(--radius-lg);
    padding: 1.5rem;
    margin-bottom: 1.5rem;
    box-shadow: var(--shadow-sm);
    overflow: hidden;
}

/* ========================================
   PHOTO & PLACEHOLDER
   ======================================== */
.employee-photo {
    width: 9.375rem;
    height: 9.375rem;
    border-radius: 50%;
    object-fit: cover;
    border: 4px solid var(--primary);
    margin: 0 auto 1.25rem;
    display: block;
    box-shadow: var(--shadow-md);
}

.photo-placeholder {
    width: 9.375rem;
    height: 9.375rem;
    border-radius: 50%;
    background: var(--primary);
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 3rem;
    font-weight: 700;
    margin: 0 auto 1.25rem;
    box-shadow: var(--shadow-md);
}

/* ========================================
   SECTIONS D'INFO
   ======================================== */
.info-section {
    margin-bottom: 2rem;
}

.info-section h3 {
    color: var(--primary);
    border-bottom: 2px solid var(--primary);
    padding-bottom: 0.5rem;
    margin-bottom: 1.25rem;
    font-size: 1.25rem;
    font-weight: 700;
    letter-spacing: -0.02em;
}

/* Grille d'infos */
.info-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(15.625rem, 1fr));
    gap: 1rem;
}

.info-item {
    background: var(--color-bg-secondary);
    padding: 1rem;
    border-radius: var(--radius-md);
    border: 1px solid var(--color-border);
    transition: var(--transition-fast);
}

.info-item:hover {
    transform: translateY(-2px);
    box-shadow: var(--shadow-md);
    border-color: var(--primary-light);
}

.info-label {
    font-weight: 600;
    color: var(--color-muted);
    font-size: 0.875rem;
    margin-bottom: 0.3125rem;
    text-transform: uppercase;
    letter-spacing: 0.05em;
}

.info-value {
    color: var(--color-text);
    font-size: 1rem;
    font-weight: 500;
}

/* ========================================
   TABLEAU HISTORIQUE
   ======================================== */
.history-table {
    width: 100%;
    margin-top: 1rem;
    border-collapse: collapse;
    font-size: 0.9375rem;
}

.history-table th {
    background: var(--primary);
    color: white;
    font-weight: 600;
    padding: 0.75rem 1rem;
    text-align: left;
    text-transform: uppercase;
    font-size: 0.8125rem;
    letter-spacing: 0.05em;
}

.history-table td {
    padding: 0.75rem 1rem;
    border-bottom: 1px solid var(--color-border);
    color: var(--color-text);
}

.history-table tr:hover {
    background: var(--color-hover);
}

/* ========================================
   BADGES & STATUS
   ======================================== */
.badge-status {
    font-size: 0.75rem;
    padding: 0.25rem 0.5rem;
    border-radius: 1rem;
    font-weight: 600;
    text-transform: uppercase;
}

.badge-status.success { background: var(--success); color: white; }
.badge-status.warning { background: var(--warning); color: white; }
.badge-status.danger  { background: var(--danger);  color: white; }
.badge-status.info    { background: var(--info);    color: white; }

/* ========================================
   ACCORDÉON
   ======================================== */
.accordion-button:not(.collapsed) {
    background: var(--primary-lighter);
    color: var(--primary-dark);
    font-weight: 600;
    box-shadow: inset 0 -1px 0 var(--primary-light);
}

/* ========================================
   TIMELINE
   ======================================== */
.timeline {
    position: relative;
    padding-left: 1.875rem;
}

.timeline-item {
    position: relative;
    margin-bottom: 1.25rem;
    padding-left: 1.25rem;
    border-left: 3px solid var(--primary);
}

.timeline-item::before {
    content: '';
    position: absolute;
    left: -0.5rem;
    top: 0;
    width: 0.75rem;
    height: 0.75rem;
    border-radius: 50%;
    background: var(--primary);
    border: 3px solid var(--color-surface);
    box-shadow: var(--shadow-xs);
}

.timeline-date {
    font-weight: 600;
    color: var(--color-muted);
    font-size: 0.875rem;
    margin-bottom: 0.25rem;
}

.timeline-content {
    background: var(--color-bg-secondary);
    padding: 1rem;
    border-radius: var(--radius-md);
    border: 1px solid var(--color-border);
    font-size: 0.9375rem;
    color: var(--color-text);
}

/* ========================================
   SECTION CARD
   ======================================== */
.section-card {
    margin-bottom: 1.25rem;
    border: 1px solid var(--color-border);
    border-radius: var(--radius-lg);
    overflow: hidden;
    box-shadow: var(--shadow-sm);
}

.section-card .card-header {
    background: var(--color-bg-secondary);
    border-bottom: 1px solid var(--color-border);
    padding: 0.9375rem 1.25rem;
    font-weight: 600;
    color: var(--color-text);
    font-size: 1.0625rem;
}

.section-card .card-body {
    padding: 1.25rem;
}

/* ========================================
   BADGES COMPÉTENCES
   ======================================== */
.competence-badge {
    background: var(--primary-lighter);
    color: var(--primary-dark);
    padding: 0.3125rem 0.625rem;
    border-radius: 0.9375rem;
    font-size: 0.8125rem;
    font-weight: 600;
    margin: 0.125rem;
    display: inline-block;
    border: 1px solid var(--primary-light);
}

/* ========================================
   ONGLETS
   ======================================== */
.nav-tabs .nav-link.active {
    background: var(--primary);
    color: white;
    border-color: var(--primary);
    font-weight: 600;
}

/* ========================================
   BARRE DE SALAIRE
   ======================================== */
.salary-range {
    background: linear-gradient(90deg, #10b981, #f59e0b, #ef4444);
    height: 0.5rem;
    border-radius: 0.25rem;
    margin: 0.625rem 0;
    position: relative;
    overflow: hidden;
}

.salary-marker {
    position: absolute;
    top: -0.3125rem;
    width: 0.1875rem;
    height: 1.125rem;
    background: #1f2937;
    border-radius: 0.125rem;
    box-shadow: 0 0 4px rgba(0,0,0,0.3);
}

/* ========================================
   DARK MODE
   ======================================== */
body.dark-theme .employee-details,
body.dark-theme .info-item,
body.dark-theme .timeline-content,
body.dark-theme .section-card {
    background: var(--color-surface-dark);
    border-color: var(--color-border-dark);
}

body.dark-theme .info-label,
body.dark-theme .timeline-date {
    color: var(--color-muted-dark);
}

body.dark-theme .info-value,
body.dark-theme .timeline-content {
    color: var(--color-text-dark);
}

body.dark-theme .section-card .card-header {
    background: var(--color-bg-dark);
    color: var(--color-text-dark);
}

body.dark-theme .history-table tr:hover {
    background: var(--color-hover-dark);
}

/* ========================================
   RESPONSIVE
   ======================================== */
@media (max-width: 768px) {
    .info-grid {
        grid-template-columns: 1fr;
    }
    
    .employee-photo,
    .photo-placeholder {
        width: 7.5rem;
        height: 7.5rem;
        font-size: 2.5rem;
    }
    
    .timeline {
        padding-left: 1.5rem;
    }
    
    .timeline-item {
        padding-left: 1rem;
    }
    
    .timeline-item::before {
        left: -0.4375rem;
        width: 0.625rem;
        height: 0.625rem;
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
                    <!-- <img src="assets/images/logos/logo-wrappixel.svg" alt="" width="150"> -->
                </a>
            </div>

            <div class="d-lg-flex align-items-center gap-2">
                <h3 class="text-white mb-2 mb-lg-0 fs-5 text-center">Dashboard Directeur RH</h3>
            </div>
        </div>
        <!-- Sidebar Start -->
        <aside class="left-sidebar">
            <!-- Sidebar scroll-->
            <div>
                <div class="brand-logo d-flex align-items-center justify-content-between">
                    <a href="./index.html" class="text-nowrap logo-img">
                        <img class="logoimg" src="../../../assets/img/logo.png" alt="" />
                    </a>
                    <div class="close-btn d-xl-none d-block sidebartoggler cursor-pointer" id="sidebarCollapse">
                        <i class="ti ti-x fs-6"></i>
                    </div>
                </div>

                <!-- Sidebar navigation-->
                <nav class="sidebar-nav scroll-sidebar" data-simplebar="">
                    <ul id="sidebarnav">
                        <li class="nav-small-cap">
                            <iconify-icon icon="solar:menu-dots-linear" class="nav-small-cap-icon fs-4"></iconify-icon>
                            <span class="hide-menu">Tableau de Bord</span>
                        </li>
                        <li class="sidebar-item <?= $current_page == 'dashboard' ? 'active' : '' ?>">
                            <a class="sidebar-link" href="/admin/dashboard" aria-expanded="false">
                                <i class="ti ti-atom"></i>
                                <span class="hide-menu">Dashboard</span>
                            </a>
                        </li>

                        <li class="nav-small-cap">
                            <iconify-icon icon="solar:menu-dots-linear" class="nav-small-cap-icon fs-4"></iconify-icon>
                            <span class="hide-menu">Gestion</span>
                        </li>

                        <li class="sidebar-item <?= $current_page == 'departements' ? 'active' : '' ?>">
                            <a class="sidebar-link" href="/admin/departements" aria-expanded="false">
                                <i class="ti ti-building"></i>
                                <span class="hide-menu">Départements</span>
                            </a>
                        </li>

                        <li class="sidebar-item <?= $current_page == 'postes' ? 'active' : '' ?>">
                            <a class="sidebar-link" href="/admin/postes" aria-expanded="false">
                                <i class="ti ti-briefcase"></i>
                                <span class="hide-menu">Postes</span>
                            </a>
                        </li>

                        <li class="sidebar-item <?= $current_page == 'employes' ? 'active' : '' ?>">
                            <a class="sidebar-link" href="/admin/employes" aria-expanded="false">
                                <i class="ti ti-users"></i>
                                <span class="hide-menu">Employés</span>
                            </a>
                        </li>

                        <li class="sidebar-item <?= $current_page == 'annonces' ? 'active' : '' ?>">
                            <a class="sidebar-link" href="/admin/profil" aria-expanded="false">
                                <i class="ti ti-news"></i>
                                <span class="hide-menu">Annonces</span>
                            </a>
                        </li>

                        <li class="sidebar-item <?= $current_page == 'tests' ? 'active' : '' ?>">
                            <a class="sidebar-link" href="/admin/tests" aria-expanded="false">
                                <i class="ti ti-clipboard-text"></i>
                                <span class="hide-menu">Tests</span>
                            </a>
                        </li>

                        <li class="sidebar-item <?= $current_page == 'candidats' ? 'active' : '' ?>">
                            <a class="sidebar-link" href="/admin/candidats" aria-expanded="false">
                                <i class="ti ti-user-search"></i>
                                <span class="hide-menu">Candidatures</span>
                            </a>
                        </li>

                        <li class="sidebar-item <?= $current_page == 'entretiens' ? 'active' : '' ?>">
                            <a class="sidebar-link" href="/admin/entretiens" aria-expanded="false">
                                <i class="ti ti-calendar"></i>
                                <span class="hide-menu">Planning Entretiens</span>
                            </a>
                        </li>

                        <li class="sidebar-item <?= $current_page == 'validation' ? 'active' : '' ?>">
                            <a class="sidebar-link" href="/admin/validation" aria-expanded="false">
                                <i class="ti ti-user-plus"></i>
                                <span class="hide-menu">Validation Recrutements</span>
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
                    <!-- Modal pour afficher le contrat -->
                    <div class="modal fade" id="contratModal" tabindex="-1" aria-labelledby="contratModalLabel"
                        aria-hidden="true">
                        <div class="modal-dialog modal-xl">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="contratModalLabel">Contrat d'essai -
                                        <?php echo htmlspecialchars($employe['prenom'] . ' ' . $employe['nom']); ?></h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                        aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <iframe id="contratFrame" width="100%" height="600px"
                                        style="border: none;"></iframe>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary"
                                        data-bs-dismiss="modal">Fermer</button>
                                    <a href="/employes/contrat-pdf/<?php echo $employe['id']; ?>"
                                        class="btn btn-primary" target="_blank">
                                        <i class="ti ti-download me-2"></i>Télécharger le PDF
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-lg-8">
                            <!-- En-tête de l'employé -->
                            <div class="card employee-details">
                                <div class="card-body">
                                    <?php if (isset($employe['photo']) && $employe['photo']): ?>
                                    <img src="../../../assets/img/<?php echo htmlspecialchars($employe['photo']); ?>"
                                        alt="Photo de l'employé" class="employee-photo">
                                    <?php else: ?>
                                    <div class="photo-placeholder">
                                        <?php echo strtoupper(substr($employe['prenom'], 0, 1) . substr($employe['nom'], 0, 1)); ?>
                                    </div>
                                    <?php endif; ?>

                                    <div class="text-center mb-4">
                                        <h2><?php echo htmlspecialchars($employe['prenom'] . ' ' . $employe['nom']); ?>
                                        </h2>
                                        <p class="text-muted">
                                            <?php echo htmlspecialchars($employe['poste_actuel_titre'] ?? 'Poste non défini'); ?>
                                        </p>
                                        <?php if (!empty($employe['statut_employe_libelle'])): ?>
                                        <span
                                            class="badge bg-primary badge-status"><?php echo htmlspecialchars($employe['statut_employe_libelle']); ?></span>
                                        <?php endif; ?>
                                    </div>

                                    <!-- Navigation par onglets -->
                                    <ul class="nav nav-tabs mb-4" id="employeeTabs" role="tablist">
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link active" id="info-tab" data-bs-toggle="tab"
                                                data-bs-target="#info" type="button" role="tab">Informations</button>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link" id="history-tab" data-bs-toggle="tab"
                                                data-bs-target="#history" type="button" role="tab">Historique</button>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link" id="documents-tab" data-bs-toggle="tab"
                                                data-bs-target="#documents" type="button" role="tab">Documents</button>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link" id="profile-tab" data-bs-toggle="tab"
                                                data-bs-target="#profile" type="button" role="tab">Profil</button>
                                        </li>
                                    </ul>

                                    <div class="tab-content" id="employeeTabsContent">
                                        <!-- Onglet Informations -->
                                        <div class="tab-pane fade show active" id="info" role="tabpanel">
                                            <div class="info-section">
                                                <h3>Informations Personnelles</h3>
                                                <div class="info-grid">
                                                    <div class="info-item">
                                                        <div class="info-label">Nom complet</div>
                                                        <div class="info-value">
                                                            <?php echo htmlspecialchars($employe['prenom'] . ' ' . $employe['nom']); ?>
                                                        </div>
                                                    </div>
                                                    <div class="info-item">
                                                        <div class="info-label">Genre</div>
                                                        <div class="info-value">
                                                            <?php echo htmlspecialchars($employe['genre_libelle'] ?? 'Non spécifié'); ?>
                                                        </div>
                                                    </div>
                                                    <div class="info-item">
                                                        <div class="info-label">Email</div>
                                                        <div class="info-value">
                                                            <?php echo htmlspecialchars($employe['email']); ?></div>
                                                    </div>
                                                    <?php if ($employe['telephone']): ?>
                                                    <div class="info-item">
                                                        <div class="info-label">Téléphone</div>
                                                        <div class="info-value">
                                                            <?php echo htmlspecialchars($employe['telephone']); ?></div>
                                                    </div>
                                                    <?php endif; ?>
                                                    <div class="info-item">
                                                        <div class="info-label">Date de création du compte</div>
                                                        <div class="info-value">
                                                            <?php echo date('d/m/Y H:i', strtotime($employe['utilisateur_date_creation'])); ?>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="info-section">
                                                <h3>Informations Professionnelles Actuelles</h3>
                                                <div class="info-grid">
                                                    <div class="info-item">
                                                        <div class="info-label">Poste actuel</div>
                                                        <div class="info-value">
                                                            <?php echo htmlspecialchars($employe['poste_actuel_titre'] ?? 'Non assigné'); ?>
                                                        </div>
                                                    </div>
                                                    <div class="info-item">
                                                        <div class="info-label">Département</div>
                                                        <div class="info-value">
                                                            <?php echo htmlspecialchars($employe['departement_nom'] ?? 'Non assigné'); ?>
                                                        </div>
                                                    </div>
                                                    <div class="info-item">
                                                        <div class="info-label">Date d'embauche</div>
                                                        <div class="info-value">
                                                            <?php echo date('d/m/Y', strtotime($employe['date_embauche'])); ?>
                                                        </div>
                                                    </div>
                                                    <?php if (!empty($employe['statut_employe_libelle'])): ?>
                                                    <div class="info-item">
                                                        <div class="info-label">Statut actuel</div>
                                                        <div class="info-value">
                                                            <?php echo htmlspecialchars($employe['statut_employe_libelle']); ?>
                                                        </div>
                                                    </div>
                                                    <?php endif; ?>
                                                </div>
                                            </div>

                                            <!-- Informations sur le salaire -->
                                            <?php if (!empty($employe['salaire_min']) || !empty($employe['salaire_max'])): ?>
                                            <div class="info-section">
                                                <h3>Échelle Salariale du Poste</h3>
                                                <div class="info-grid">
                                                    <?php if (!empty($employe['salaire_min'])): ?>
                                                    <div class="info-item">
                                                        <div class="info-label">Salaire minimum</div>
                                                        <div class="info-value">
                                                            <?php echo number_format($employe['salaire_min'], 2, ',', ' '); ?>
                                                            €</div>
                                                    </div>
                                                    <?php endif; ?>
                                                    <?php if (!empty($employe['salaire_max'])): ?>
                                                    <div class="info-item">
                                                        <div class="info-label">Salaire maximum</div>
                                                        <div class="info-value">
                                                            <?php echo number_format($employe['salaire_max'], 2, ',', ' '); ?>
                                                            €</div>
                                                    </div>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                            <?php endif; ?>
                                        </div>

                                        <!-- Onglet Historique -->
                                        <div class="tab-pane fade" id="history" role="tabpanel">
                                            <!-- Historique des postes -->
                                            <?php if (!empty($historiquePostes)): ?>
                                            <div class="section-card">
                                                <div class="card-header">
                                                    <h5 class="mb-0">Historique des Postes</h5>
                                                </div>
                                                <div class="card-body">
                                                    <div class="timeline">
                                                        <?php foreach ($historiquePostes as $poste): ?>
                                                        <div class="timeline-item">
                                                            <div class="timeline-date">
                                                                <?php echo date('d/m/Y H:i', strtotime($poste['date_changement'])); ?>
                                                            </div>
                                                            <div class="timeline-content">
                                                                <h6><?php echo htmlspecialchars($poste['titre']); ?>
                                                                </h6>
                                                                <p class="mb-1"><strong>Département:</strong>
                                                                    <?php echo htmlspecialchars($poste['departement_nom']); ?>
                                                                </p>
                                                                <p class="mb-1"><strong>Statut:</strong> <span
                                                                        class="badge bg-secondary"><?php echo htmlspecialchars($poste['statut_poste_libelle']); ?></span>
                                                                </p>
                                                                <?php if (!empty($poste['salaire_min']) || !empty($poste['salaire_max'])): ?>
                                                                <p class="mb-1"><strong>Échelle salariale:</strong>
                                                                    <?php if (!empty($poste['salaire_min'])): ?><?php echo number_format($poste['salaire_min'], 2, ',', ' '); ?>€<?php endif; ?>
                                                                    <?php if (!empty($poste['salaire_min']) && !empty($poste['salaire_max'])): ?>
                                                                    - <?php endif; ?>
                                                                    <?php if (!empty($poste['salaire_max'])): ?><?php echo number_format($poste['salaire_max'], 2, ',', ' '); ?>€<?php endif; ?>
                                                                </p>
                                                                <?php endif; ?>
                                                                <p class="mb-0"><strong>Modifié par:</strong>
                                                                    <?php echo htmlspecialchars($poste['utilisateur_changer_prenom'] . ' ' . $poste['utilisateur_changer_nom']); ?>
                                                                </p>
                                                            </div>
                                                        </div>
                                                        <?php endforeach; ?>
                                                    </div>
                                                </div>
                                            </div>
                                            <?php endif; ?>

                                            <!-- Historique des statuts employé -->
                                            <?php if (!empty($historiqueStatuts)): ?>
                                            <div class="section-card">
                                                <div class="card-header">
                                                    <h5 class="mb-0">Historique des Statuts Employé</h5>
                                                </div>
                                                <div class="card-body">
                                                    <div class="timeline">
                                                        <?php foreach ($historiqueStatuts as $statut): ?>
                                                        <div class="timeline-item">
                                                            <div class="timeline-date">
                                                                <?php echo date('d/m/Y H:i', strtotime($statut['date_changement'])); ?>
                                                            </div>
                                                            <div class="timeline-content">
                                                                <h6>Changement de statut</h6>
                                                                <p class="mb-1"><strong>Nouveau statut:</strong> <span
                                                                        class="badge bg-info"><?php echo htmlspecialchars($statut['statut_libelle']); ?></span>
                                                                </p>
                                                                <?php if (!empty($statut['commentaire'])): ?>
                                                                <p class="mb-1"><strong>Commentaire:</strong>
                                                                    <?php echo htmlspecialchars($statut['commentaire']); ?>
                                                                </p>
                                                                <?php endif; ?>
                                                                <p class="mb-0"><strong>Modifié par:</strong>
                                                                    <?php echo htmlspecialchars($statut['utilisateur_changer_prenom'] . ' ' . $statut['utilisateur_changer_nom']); ?>
                                                                </p>
                                                            </div>
                                                        </div>
                                                        <?php endforeach; ?>
                                                    </div>
                                                </div>
                                            </div>
                                            <?php endif; ?>

                                            <!-- Historique des candidatures -->
                                            <?php if (!empty($candidatures)): ?>
                                            <div class="section-card">
                                                <div class="card-header">
                                                    <h5 class="mb-0">Historique des Candidatures</h5>
                                                </div>
                                                <div class="card-body">
                                                    <div class="table-responsive">
                                                        <table class="table table-striped history-table">
                                                            <thead>
                                                                <tr>
                                                                    <th>Date</th>
                                                                    <th>Poste</th>
                                                                    <th>Statut</th>
                                                                    <th>Score</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <?php foreach ($candidatures as $candidature): ?>
                                                                <tr>
                                                                    <td><?php echo date('d/m/Y', strtotime($candidature['date_candidature'])); ?>
                                                                    </td>
                                                                    <td><?php echo htmlspecialchars($candidature['poste_titre']); ?>
                                                                    </td>
                                                                    <td><span
                                                                            class="badge bg-secondary"><?php echo htmlspecialchars($candidature['statut_candidature_libelle']); ?></span>
                                                                    </td>
                                                                    <td><?php echo !empty($candidature['score']) ? number_format($candidature['score'], 2) : 'N/A'; ?>
                                                                    </td>
                                                                </tr>
                                                                <?php endforeach; ?>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                            <?php endif; ?>
                                        </div>

                                        <!-- Onglet Documents -->
                                        <div class="tab-pane fade" id="documents" role="tabpanel">
                                            <!-- Affiliations aux organismes -->
                                            <?php if (!empty($affiliations)): ?>
                                            <div class="section-card">
                                                <div class="card-header">
                                                    <h5 class="mb-0">Affiliations aux Organismes Sociaux</h5>
                                                </div>
                                                <div class="card-body">
                                                    <div class="row">
                                                        <?php foreach ($affiliations as $affiliation): ?>
                                                        <div class="col-md-6 mb-3">
                                                            <div class="card">
                                                                <div class="card-body">
                                                                    <h6><?php echo htmlspecialchars($affiliation['organisme_nom']); ?>
                                                                    </h6>
                                                                    <p class="mb-1"><strong>Type:</strong>
                                                                        <?php echo htmlspecialchars($affiliation['type_organisme']); ?>
                                                                    </p>
                                                                    <p class="mb-1"><strong>Numéro
                                                                            d'affiliation:</strong>
                                                                        <?php echo htmlspecialchars($affiliation['numero_affiliation']); ?>
                                                                    </p>
                                                                    <p class="mb-1"><strong>Date d'affiliation:</strong>
                                                                        <?php echo date('d/m/Y', strtotime($affiliation['date_affiliation'])); ?>
                                                                    </p>
                                                                    <p class="mb-0"><strong>Statut:</strong> <span
                                                                            class="badge bg-<?php echo $affiliation['statut_affiliation_libelle'] === 'Actif' ? 'success' : 'warning'; ?>"><?php echo htmlspecialchars($affiliation['statut_affiliation_libelle']); ?></span>
                                                                    </p>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <?php endforeach; ?>
                                                    </div>
                                                </div>
                                            </div>
                                            <?php endif; ?>

                                            <!-- Contrats d'essai -->
                                            <?php if (!empty($contrats)): ?>
                                            <div class="section-card">
                                                <div class="card-header">
                                                    <h5 class="mb-0">Contrats d'Essai</h5>
                                                </div>
                                                <div class="card-body">
                                                    <div class="table-responsive">
                                                        <table class="table table-striped history-table">
                                                            <thead>
                                                                <tr>
                                                                    <th>Poste</th>
                                                                    <th>Date début</th>
                                                                    <th>Date fin</th>
                                                                    <th>Salaire</th>
                                                                    <th>Statut</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <?php foreach ($contrats as $contrat): ?>
                                                                <tr>
                                                                    <td><?php echo htmlspecialchars($contrat['poste_titre']); ?>
                                                                    </td>
                                                                    <td><?php echo date('d/m/Y', strtotime($contrat['date_debut'])); ?>
                                                                    </td>
                                                                    <td><?php echo date('d/m/Y', strtotime($contrat['date_fin'])); ?>
                                                                    </td>
                                                                    <td><?php echo number_format($contrat['salaire'], 2, ',', ' '); ?>
                                                                        €</td>
                                                                    <td><span
                                                                            class="badge bg-<?php echo $contrat['statut_contrat_libelle'] === 'Actif' ? 'success' : 'secondary'; ?>"><?php echo htmlspecialchars($contrat['statut_contrat_libelle']); ?></span>
                                                                    </td>
                                                                </tr>
                                                                <?php endforeach; ?>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                            <?php endif; ?>
                                        </div>

                                        <!-- Onglet Profil -->
                                        <div class="tab-pane fade" id="profile" role="tabpanel">
                                            <!-- Informations du candidat -->
                                            <?php if (!empty($candidat)): ?>
                                            <div class="section-card">
                                                <div class="card-header">
                                                    <h5 class="mb-0">Informations du Candidat</h5>
                                                </div>
                                                <div class="card-body">
                                                    <div class="info-grid">
                                                        <?php if (!empty($candidat['date_naissance'])): ?>
                                                        <div class="info-item">
                                                            <div class="info-label">Date de naissance</div>
                                                            <div class="info-value">
                                                                <?php echo date('d/m/Y', strtotime($candidat['date_naissance'])); ?>
                                                            </div>
                                                        </div>
                                                        <?php endif; ?>
                                                        <?php if (!empty($candidat['adresse'])): ?>
                                                        <div class="info-item">
                                                            <div class="info-label">Adresse</div>
                                                            <div class="info-value">
                                                                <?php echo htmlspecialchars($candidat['adresse']); ?>
                                                            </div>
                                                        </div>
                                                        <?php endif; ?>
                                                        <?php if (!empty($candidat['proximite_ville'])): ?>
                                                        <div class="info-item">
                                                            <div class="info-label">Ville de proximité</div>
                                                            <div class="info-value">
                                                                <?php echo htmlspecialchars($candidat['proximite_ville']); ?>
                                                            </div>
                                                        </div>
                                                        <?php endif; ?>
                                                        <?php if (!empty($candidat['experience_poste'])): ?>
                                                        <div class="info-item">
                                                            <div class="info-label">Dernière expérience</div>
                                                            <div class="info-value">
                                                                <?php echo htmlspecialchars($candidat['experience_poste']); ?>
                                                                (<?php echo $candidat['annee_debut']; ?>-<?php echo $candidat['annee_fin']; ?>)
                                                            </div>
                                                        </div>
                                                        <?php endif; ?>
                                                    </div>
                                                </div>
                                            </div>
                                            <?php endif; ?>

                                            <!-- Diplômes -->
                                            <?php if (!empty($diplomes)): ?>
                                            <div class="section-card">
                                                <div class="card-header">
                                                    <h5 class="mb-0">Diplômes et Formations</h5>
                                                </div>
                                                <div class="card-body">
                                                    <div class="timeline">
                                                        <?php foreach ($diplomes as $diplome): ?>
                                                        <div class="timeline-item">
                                                            <div class="timeline-date">
                                                                <?php echo $diplome['annee_debut']; ?> -
                                                                <?php echo $diplome['annee_fin'] ?? 'En cours'; ?>
                                                            </div>
                                                            <div class="timeline-content">
                                                                <h6><?php echo htmlspecialchars($diplome['type_diplome_libelle']); ?>
                                                                </h6>
                                                                <p class="mb-1"><strong>Filière:</strong>
                                                                    <?php echo htmlspecialchars($diplome['filiere_libelle']); ?>
                                                                </p>
                                                                <p class="mb-1"><strong>École:</strong>
                                                                    <?php echo htmlspecialchars($diplome['ecole']); ?>
                                                                </p>
                                                                <?php if (!empty($diplome['mention_libelle'])): ?>
                                                                <p class="mb-0"><strong>Mention:</strong>
                                                                    <?php echo htmlspecialchars($diplome['mention_libelle']); ?>
                                                                </p>
                                                                <?php endif; ?>
                                                            </div>
                                                        </div>
                                                        <?php endforeach; ?>
                                                    </div>
                                                </div>
                                            </div>
                                            <?php endif; ?>

                                            <!-- Compétences -->
                                            <?php if (!empty($competences)): ?>
                                            <div class="section-card">
                                                <div class="card-header">
                                                    <h5 class="mb-0">Compétences</h5>
                                                </div>
                                                <div class="card-body">
                                                    <?php foreach ($competences as $competence): ?>
                                                    <span
                                                        class="competence-badge"><?php echo htmlspecialchars($competence['competence_libelle']); ?></span>
                                                    <?php endforeach; ?>
                                                </div>
                                            </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-4">
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="card-title mb-4">Actions</h5>
                                    <a href="/admin/employes" class="btn btn-primary mb-3 d-block">Retour à la liste</a>
                                    <a type="button" class="btn btn-success mb-3 d-block"
                                        onclick="afficherContrat(<?php echo $employe['id']; ?>)">
                                        <i class="ti ti-eye me-2"></i>Voir le contrat d'essai
                                    </a>
                                    <a href="/employes/contrat-pdf/<?php echo $employe['id']; ?>"
                                        class="btn btn-primary mb-3 d-block" target="_blank">
                                        <i class="ti ti-download me-2"></i>Télécharger le contrat d'essai
                                    </a>
                                    <a href="/admin/profil" class="btn btn-primary d-block">Voir les recrutements</a>
                                </div>
                            </div>

                            <!-- Statut rapide -->
                            <div class="card mt-4">
                                <div class="card-body">
                                    <h5 class="card-title">Statut Actuel</h5>
                                    <?php if (!empty($employe['statut_employe_libelle'])): ?>
                                    <div class="text-center">
                                        <span
                                            class="badge bg-primary fs-6 p-2"><?php echo htmlspecialchars($employe['statut_employe_libelle']); ?></span>
                                    </div>
                                    <?php else: ?>
                                    <p class="text-muted text-center">Aucun statut défini</p>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <!-- Dernière activité -->
                            <div class="card mt-4">
                                <div class="card-body">
                                    <h5 class="card-title">Dernière Activité</h5>
                                    <?php 
                                    $lastActivity = null;
                                    $activities = [];
                                    
                                    if (!empty($historiqueStatuts)) {
                                        $activities[] = $historiqueStatuts[0];
                                    }
                                    if (!empty($historiquePostes)) {
                                        $activities[] = $historiquePostes[0];
                                    }
                                    if (!empty($historiqueAffiliations)) {
                                        $activities[] = $historiqueAffiliations[0];
                                    }
                                    
                                    if (!empty($activities)) {
                                        usort($activities, function($a, $b) {
                                            return strtotime($b['date_changement']) - strtotime($a['date_changement']);
                                        });
                                        $lastActivity = $activities[0];
                                    }
                                    ?>

                                    <?php if ($lastActivity): ?>
                                    <p class="mb-1"><strong>Type:</strong>
                                        <?php 
                                            if (isset($lastActivity['statut_libelle'])) {
                                                echo "Changement de statut";
                                            } elseif (isset($lastActivity['titre'])) {
                                                echo "Changement de poste";
                                            } else {
                                                echo "Mise à jour";
                                            }
                                            ?>
                                    </p>
                                    <p class="mb-1"><strong>Date:</strong>
                                        <?php echo date('d/m/Y H:i', strtotime($lastActivity['date_changement'])); ?>
                                    </p>
                                    <p class="mb-0"><strong>Par:</strong>
                                        <?php 
                                            if (isset($lastActivity['utilisateur_changer_nom'])) {
                                                echo htmlspecialchars($lastActivity['utilisateur_changer_prenom'] . ' ' . $lastActivity['utilisateur_changer_nom']);
                                            } else {
                                                echo "Système";
                                            }
                                            ?>
                                    </p>
                                    <?php else: ?>
                                    <p class="text-muted text-center">Aucune activité récente</p>
                                    <?php endif; ?>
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
                            <p class="mb-0">Conçu par <a href="https://wrappixel.com" target="_blank"
                                    class="text-primary">WrapPixel</a></p>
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
    <script src="../../../assets/libs/simplebar/dist/simplebar.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/iconify-icon@1.0.8/dist/iconify-icon.min.js"></script>

    <script>
    function afficherContrat(employeId) {
        // Afficher le modal
        const modal = new bootstrap.Modal(document.getElementById('contratModal'));
        modal.show();

        // Charger le PDF dans l'iframe
        const iframe = document.getElementById('contratFrame');
        iframe.src = '/employes/contrat-pdf/' + employeId + '/afficher';
    }

    // Activation des tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
    var tooltipList = tooltipTriggerList.map(function(tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl)
    });
    </script>
</body>

</html>