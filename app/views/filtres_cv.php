<?php
// Note: Controller logic is assumed to be handled in the existing CandidatController
// This file contains only the view, adapted to match the dashboard template
?>

<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Filtrage des CV - Poste #<?php echo htmlspecialchars($poste_id); ?> - Système de Gestion</title>
    <link rel="shortcut icon" type="image/png" href="../../assets/images/logos/favicon.png" />
    <link rel="stylesheet" href="../../assets/css/neoflux.min.css" />
    <style>
/* ========================================
   CANDIDATES FILTER & LIST - DESIGN PREMIUM
   Compatible avec styles1.css - S'ajoute SANS conflit
   Palette verte, Inter, glassmorphism, dark mode
   ======================================== */

/* ========================================
   PANNEAU FILTRES
   ======================================== */
   .filters-panel {
    background: var(--color-surface);
    backdrop-filter: blur(8px);
    -webkit-backdrop-filter: blur(8px);
    padding: 1.5rem;
    border-radius: var(--radius-lg);
    margin-bottom: 1.5rem;
    box-shadow: var(--shadow-md);
    border: 1px solid var(--color-border);
    transition: var(--transition-base);
}

.filters-panel:hover {
    box-shadow: var(--shadow-lg);
}

/* Grille de filtres */
.filter-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(12.5rem, 1fr));
    gap: 1rem;
    margin-bottom: 1rem;
}

.filter-group {
    margin-bottom: 0.625rem;
}

.filter-label {
    display: block;
    font-weight: 600;
    margin-bottom: 0.375rem;
    color: var(--color-muted);
    font-size: 0.875rem;
    text-transform: uppercase;
    letter-spacing: 0.05em;
}

.filter-input {
    width: 100%;
    padding: 0.5rem 0.75rem;
    border: 1.5px solid var(--color-border);
    border-radius: var(--radius-sm);
    background: var(--color-bg-secondary);
    color: var(--color-text);
    font-size: 0.9375rem;
    transition: var(--transition-fast);
}

.filter-input:focus {
    border-color: var(--primary);
    box-shadow: 0 0 0 3px var(--primary-light);
    outline: none;
}

/* Boutons */
.btn-filter,
.btn-export {
    padding: 0.625rem 1.25rem;
    border: none;
    border-radius: var(--radius-sm);
    cursor: pointer;
    font-weight: 600;
    font-size: 0.875rem;
    transition: var(--transition-fast);
    box-shadow: var(--shadow-xs);
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
}

.btn-filter {
    background: var(--primary);
    color: white;
}

.btn-filter:hover {
    background: var(--primary-dark);
    transform: translateY(-1px);
    box-shadow: var(--shadow-md);
}

.btn-export {
    background: var(--success);
    color: white;
    text-decoration: none;
}

.btn-export:hover {
    background: var(--success-dark);
    transform: translateY(-1px);
    box-shadow: var(--shadow-md);
}

/* ========================================
   COMPTEUR RÉSULTATS
   ======================================== */
.results-count {
    font-size: 1.125rem;
    font-weight: 700;
    margin: 0.9375rem 0;
    color: var(--color-text);
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.results-count::before {
    content: "✓";
    color: var(--success);
    font-weight: bold;
}

/* ========================================
   CARTE CANDIDAT
   ======================================== */
.candidat-card {
    border: 1px solid var(--color-border);
    border-radius: var(--radius-lg);
    padding: 1.5rem;
    margin-bottom: 1rem;
    background: var(--color-surface);
    transition: var(--transition-base);
    box-shadow: var(--shadow-sm);
}

.candidat-card:hover {
    box-shadow: var(--shadow-lg);
    transform: translateY(-4px);
    border-color: var(--primary-light);
}

/* En-tête */
.candidat-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 1rem;
    flex-wrap: wrap;
    gap: 0.75rem;
}

.candidat-name {
    font-size: 1.125rem;
    font-weight: 700;
    color: var(--color-text);
    margin: 0;
}

.candidat-contact {
    color: var(--primary);
    text-decoration: none;
    font-weight: 600;
    font-size: 0.9375rem;
    transition: var(--transition-fast);
}

.candidat-contact:hover {
    color: var(--primary-dark);
    text-decoration: underline;
}

/* Détails */
.candidat-details {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(15.625rem, 1fr));
    gap: 1rem;
    margin-bottom: 1rem;
}

.detail-item {
    margin-bottom: 0.5rem;
}

.detail-label {
    font-weight: 600;
    color: var(--color-muted);
    font-size: 0.875rem;
    text-transform: uppercase;
    letter-spacing: 0.05em;
}

.detail-value {
    color: var(--color-text);
    font-size: 0.9375rem;
    font-weight: 500;
}

/* Compétences */
.competences-list {
    display: flex;
    flex-wrap: wrap;
    gap: 0.3125rem;
    margin-top: 0.3125rem;
}

.competence-tag {
    background: var(--primary-lighter);
    color: var(--primary-dark);
    padding: 0.1875rem 0.5rem;
    border-radius: 0.75rem;
    font-size: 0.75rem;
    font-weight: 600;
    border: 1px solid var(--primary-light);
}

/* Actions */
.action-buttons {
    display: flex;
    gap: 0.625rem;
    flex-wrap: wrap;
    margin-top: 0.75rem;
}

.btn-action {
    padding: 0.5rem 0.9375rem;
    border: none;
    border-radius: var(--radius-sm);
    cursor: pointer;
    font-size: 0.875rem;
    font-weight: 600;
    transition: var(--transition-fast);
    box-shadow: var(--shadow-xs);
    display: inline-flex;
    align-items: center;
    gap: 0.375rem;
}

.btn-view-cv {
    background: var(--info);
    color: white;
}

.btn-view-cv:hover {
    background: var(--info-dark);
    transform: translateY(-1px);
    box-shadow: var(--shadow-md);
}

.btn-contact {
    background: var(--primary);
    color: white;
}

.btn-contact:hover {
    background: var(--primary-dark);
    transform: translateY(-1px);
    box-shadow: var(--shadow-md);
}

/* ========================================
   AUCUN RÉSULTAT
   ======================================== */
.no-results {
    text-align: center;
    padding: 3rem;
    color: var(--color-muted);
    font-size: 1.125rem;
    font-style: italic;
    background: var(--color-surface);
    border-radius: var(--radius-lg);
    border: 2px dashed var(--color-border);
}

/* ========================================
   FILTRES ACTIFS
   ======================================== */
.active-filters {
    background: var(--primary-lighter);
    padding: 1rem;
    border-radius: var(--radius-md);
    margin-bottom: 1.25rem;
    border: 1px solid var(--primary-light);
    display: flex;
    flex-wrap: wrap;
    gap: 0.5rem;
    align-items: center;
}

.filter-tag {
    display: inline-flex;
    align-items: center;
    gap: 0.375rem;
    background: var(--primary);
    color: white;
    padding: 0.25rem 0.5rem;
    border-radius: 0.75rem;
    font-size: 0.75rem;
    font-weight: 600;
}

.filter-tag::after {
    content: "×";
    margin-left: 0.375rem;
    font-weight: bold;
    cursor: pointer;
    opacity: 0.8;
}

.filter-tag:hover::after {
    opacity: 1;
}

/* ========================================
   DARK MODE
   ======================================== */
body.dark-theme .filters-panel,
body.dark-theme .candidat-card,
body.dark-theme .no-results {
    background: var(--color-surface-dark);
    border-color: var(--color-border-dark);
}

body.dark-theme .filter-input {
    background: var(--color-bg-dark);
    color: var(--color-text-dark);
    border-color: var(--color-border-dark);
}

body.dark-theme .active-filters {
    background: rgba(34, 197, 94, 0.1);
    border-color: var(--success-light);
}

body.dark-theme .competence-tag {
    background: var(--success-lighter);
    color: var(--success-dark);
    border-color: var(--success-light);
}

/* ========================================
   RESPONSIVE
   ======================================== */
@media (max-width: 768px) {
    .filter-grid {
        grid-template-columns: 1fr;
    }
    
    .candidat-header {
        flex-direction: column;
        align-items: flex-start;
    }
    
    .candidat-details {
        grid-template-columns: 1fr;
    }
    
    .action-buttons {
        width: 100%;
    }
    
    .btn-action {
        flex: 1;
        justify-content: center;
    }
    
    .active-filters {
        flex-direction: column;
        align-items: flex-start;
    }
}
    </style>
</head>
<body>
    <div class="page-wrapper" id="main-wrapper" data-layout="vertical" data-navbarbg="skin6" data-sidebartype="full"
        data-sidebar-position="fixed" data-header-position="fixed">

        <!-- App Topstrip -->
        <div class="app-topstrip bg-dark py-6 px-3 w-100 d-lg-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center justify-content-center gap-5 mb-2 mb-lg-0">
                <a class="d-flex justify-content-center" href="#">
                    <img src="assets/images/logos/logo-wrappixel.svg" alt="" width="150">
                </a>
            </div>
            <div class="d-lg-flex align-items-center gap-2">
                <h3 class="text-white mb-2 mb-lg-0 fs-5 text-center">Dashboard Directeur RH</h3>
            </div>
        </div>

        <!-- Sidebar Start -->
        <aside class="left-sidebar">
            <div>
                <div class="brand-logo d-flex align-items-center justify-content-between">
                    <a href="./index.html" class="text-nowrap logo-img">
                        <img class="logoimg" src="../../assets/img/logo.png" alt="" />
                    </a>
                    <div class="close-btn d-xl-none d-block sidebartoggler cursor-pointer" id="sidebarCollapse">
                        <i class="ti ti-x fs-6"></i>
                    </div>
                </div>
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


                        <li class="nav-small-cap">
                            <iconify-icon icon="solar:menu-dots-linear" class="nav-small-cap-icon fs-4"></iconify-icon>
                            <span class="hide-menu">Validations</span>
                        </li>
                        <li class="sidebar-item <?= $current_page == 'validation' ? 'active' : '' ?>">
                            <a class="sidebar-link" href="/admin/validation/poste" aria-expanded="false">
                                <i class="ti ti-check"></i>
                                <span class="hide-menu">Validation Postes</span>
                            </a>
                        </li>
                        <li class="sidebar-item <?= $current_page == 'validation' ? 'active' : '' ?>">
                            <a class="sidebar-link" href="/admin/validation
" aria-expanded="false">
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
                                    <img src="../../assets/images/profile/user-1.jpg" alt="" width="35" height="35"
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
                    <h2 class="mb-4">Filtrage des CV - Poste #<?php echo htmlspecialchars($poste_id); ?></h2>

                    <!-- Panneau de filtres -->
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title mb-4">Filtres de recherche</h5>
                            <form method="POST" action="/filtres-cv/<?php echo htmlspecialchars($poste_id); ?>/appliquer">
                                <div class="filter-grid">
                                    <!-- Filtre Âge -->
                                    <div class="filter-group">
                                        <label class="filter-label">Âge</label>
                                        <div style="display: flex; gap: 10px;">
                                            <input type="number" name="age_min" placeholder="Min" 
                                                   value="<?php echo htmlspecialchars($filtres_actifs['age_min'] ?? ''); ?>" 
                                                   class="filter-input" min="18" max="100">
                                            <span style="line-height: 35px;">-</span>
                                            <input type="number" name="age_max" placeholder="Max" 
                                                   value="<?php echo htmlspecialchars($filtres_actifs['age_max'] ?? ''); ?>" 
                                                   class="filter-input" min="18" max="100">
                                        </div>
                                    </div>

                                    <!-- Filtre Genre -->
                                    <div class="filter-group">
                                        <label class="filter-label">Genre</label>
                                        <select name="genre" class="filter-input">
                                            <option value="">Tous les genres</option>
                                            <?php foreach ($genres as $genre): ?>
                                                <option value="<?php echo htmlspecialchars($genre['id']); ?>" 
                                                    <?php echo ($filtres_actifs['genre'] ?? '') == $genre['id'] ? 'selected' : ''; ?>>
                                                    <?php echo htmlspecialchars($genre['libelle']); ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>

                                    <!-- Filtre Expérience -->
                                    <div class="filter-group">
                                        <label class="filter-label">Expérience (années)</label>
                                        <div style="display: flex; gap: 10px;">
                                            <input type="number" name="experience_min" placeholder="Min" 
                                                   value="<?php echo htmlspecialchars($filtres_actifs['experience_min'] ?? ''); ?>" 
                                                   class="filter-input" min="0" max="50">
                                            <span style="line-height: 35px;">-</span>
                                            <input type="number" name="experience_max" placeholder="Max" 
                                                   value="<?php echo htmlspecialchars($filtres_actifs['experience_max'] ?? ''); ?>" 
                                                   class="filter-input" min="0" max="50">
                                        </div>
                                    </div>

                                    <!-- Filtre Proximité -->
                                    <div class="filter-group">
                                        <label class="filter-label">Proximité géographique</label>
                                        <select name="proximite" class="filter-input">
                                            <option value="">Toutes les villes</option>
                                            <?php foreach ($proximites as $proximite): ?>
                                                <option value="<?php echo htmlspecialchars($proximite['id']); ?>" 
                                                    <?php echo ($filtres_actifs['proximite'] ?? '') == $proximite['id'] ? 'selected' : ''; ?>>
                                                    <?php echo htmlspecialchars($proximite['ville']); ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>

                                    <!-- Filtre Niveau Diplôme -->
                                    <div class="filter-group">
                                        <label class="filter-label">Niveau de diplôme</label>
                                        <select name="diplome_superieur" class="filter-input">
                                            <option value="">Tous niveaux</option>
                                            <option value="superieur" <?php echo ($filtres_actifs['diplome_superieur'] ?? '') == 'superieur' ? 'selected' : ''; ?>>Supérieur</option>
                                            <option value="inferieur" <?php echo ($filtres_actifs['diplome_superieur'] ?? '') == 'inferieur' ? 'selected' : ''; ?>>Inférieur</option>
                                        </select>
                                    </div>
                                </div>

                                <div>
                                    <button type="submit" class="btn-filter">Appliquer les filtres</button>
                                    <a href="/filtres-cv/<?php echo htmlspecialchars($poste_id); ?>" class="btn-export">Réinitialiser</a>
                                    <a href="/filtres-cv/<?php echo htmlspecialchars($poste_id); ?>/exporter?<?php echo http_build_query($filtres_actifs); ?>" 
                                       class="btn-export">Exporter en CSV</a>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Filtres actifs -->
                    <?php if (!empty(array_filter($filtres_actifs))): ?>
                    <div class="card">
                        <div class="card-body active-filters">
                            <strong>Filtres actifs :</strong>
                            <?php foreach ($filtres_actifs as $key => $value): ?>
                                <?php if (!empty($value)): ?>
                                    <span class="filter-tag">
                                        <?php 
                                        $labels = [
                                            'age_min' => 'Âge min: ' . htmlspecialchars($value) . ' ans',
                                            'age_max' => 'Âge max: ' . htmlspecialchars($value) . ' ans',
                                            'genre' => 'Genre: ' . htmlspecialchars($genres[array_search($value, array_column($genres, 'id'))]['libelle'] ?? $value),
                                            'experience_min' => 'Expérience min: ' . htmlspecialchars($value) . ' ans',
                                            'experience_max' => 'Expérience max: ' . htmlspecialchars($value) . ' ans',
                                            'proximite' => 'Ville: ' . htmlspecialchars($proximites[array_search($value, array_column($proximites, 'id'))]['ville'] ?? $value),
                                            'diplome_superieur' => 'Diplôme: ' . ($value == 'superieur' ? 'Supérieur' : 'Inférieur')
                                        ];
                                        echo $labels[$key] ?? htmlspecialchars($key . ': ' . $value);
                                        ?>
                                    </span>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <?php endif; ?>

                    <!-- Résultats -->
                    <div class="results-count">
                        <?php echo count($candidatures); ?> candidature(s) trouvée(s)
                    </div>

                    <?php if (empty($candidatures)): ?>
                        <div class="card">
                            <div class="card-body no-results">
                                <p>Aucune candidature ne correspond aux critères de recherche.</p>
                                <p>Essayez d'élargir vos filtres.</p>
                            </div>
                        </div>
                    <?php else: ?>
                        <?php foreach ($candidatures as $candidat): ?>
                            <div class="card candidat-card">
                                <div class="card-body">
                                    <div class="candidat-header">
                                        <div>
                                            <div class="candidat-name">
                                                <?php echo htmlspecialchars($candidat['prenom'] . ' ' . $candidat['nom']); ?>
                                            </div>
                                            <a href="mailto:<?php echo htmlspecialchars($candidat['email']); ?>" class="candidat-contact">
                                                <?php echo htmlspecialchars($candidat['email']); ?>
                                            </a>
                                        </div>
                                        <div class="candidat-status">
                                            <?php 
                                            $status_class = $candidat['statut_candidature'] == 'Acceptée' ? 'bg-success' : 
                                                            ($candidat['statut_candidature'] == 'Rejetée' ? 'bg-danger' : 'bg-warning text-dark');
                                            ?>
                                            <span class="badge <?php echo $status_class; ?>">
                                                <?php echo htmlspecialchars($candidat['statut_candidature']); ?>
                                            </span>
                                        </div>
                                    </div>

                                    <div class="candidat-details">
                                        <div class="detail-item">
                                            <span class="detail-label">Âge:</span>
                                            <?php echo htmlspecialchars($candidat['age'] ?? 'Non spécifié'); ?> ans
                                        </div>
                                        <div class="detail-item">
                                            <span class="detail-label">Localisation:</span>
                                            <?php echo htmlspecialchars($candidat['proximite'] ?? 'Non spécifié'); ?>
                                        </div>
                                        <div class="detail-item">
                                            <span class="detail-label">Expérience:</span>
                                            <?php echo htmlspecialchars($candidat['experience_annees'] ?? '0'); ?> ans
                                        </div>
                                        <div class="detail-item">
                                            <span class="detail-label">Dernier poste:</span>
                                            <?php echo htmlspecialchars($candidat['dernier_poste'] ?? 'Non spécifié'); ?>
                                        </div>
                                        <div class="detail-item">
                                            <span class="detail-label">Diplôme:</span>
                                            <?php echo htmlspecialchars($candidat['type_diplome'] ?? 'Non spécifié'); ?>
                                        </div>
                                        <div class="detail-item">
                                            <span class="detail-label">Filière:</span>
                                            <?php echo htmlspecialchars($candidat['filiere'] ?? 'Non spécifié'); ?>
                                        </div>
                                    </div>

                                    <?php if (!empty($candidat['competences'])): ?>
                                    <div class="detail-item">
                                        <span class="detail-label">Compétences:</span>
                                        <div class="competences-list">
                                            <?php 
                                            $competences = explode(', ', $candidat['competences']);
                                            foreach ($competences as $competence): 
                                                if (!empty(trim($competence))): ?>
                                                    <span class="competence-tag"><?php echo htmlspecialchars(trim($competence)); ?></span>
                                            <?php endif; endforeach; ?>
                                        </div>
                                    </div>
                                    <?php endif; ?>

                                    <div class="action-buttons">
                                        <button class="btn-action btn-view-cv">Voir CV</button>
                                        <button class="btn-action btn-contact">Contacter</button>
                                        <span style="margin-left: auto; color: #666; font-size: 14px;">
                                            Candidature du: <?php echo date('d/m/Y', strtotime($candidat['date_candidature'])); ?>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
            <!-- Footer Start -->
            <footer class="footer">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-md-6 text-center text-md-start">
                            <p class="mb-0">© 2024 Système de Gestion</p>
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
    </div>
    <script src="../../assets/libs/jquery/dist/jquery.min.js"></script>
    <script src="../../assets/libs/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../../assets/js/sidebarmenu.js"></script>
    <script src="../../assets/js/app.min.js"></script>
    <script src="../../assets/libs/simplebar/dist/simplebar.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/iconify-icon@1.0.8/dist/iconify-icon.min.js"></script>
</body>
</html>