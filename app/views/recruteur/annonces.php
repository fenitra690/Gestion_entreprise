<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard Recruteur - Système de Gestion</title>
    <link rel="shortcut icon" type="image/png" href="../assets/images/logos/favicon.png" />
    <link rel="stylesheet" href="../assets/css/neoflux.min.css" />
</head>
<body>
    <!-- Body Wrapper -->
    <div class="page-wrapper" id="main-wrapper" data-layout="vertical" data-navbarbg="skin6" data-sidebartype="full"
        data-sidebar-position="fixed" data-header-position="fixed">

        <!-- App Topstrip -->
        <div class="app-topstrip bg-dark py-6 px-3 w-100 d-lg-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center justify-content-center gap-5 mb-2 mb-lg-0">
                <a class="d-flex justify-content-center" href="#">
                    <img src="../assets/images/logos/logo-wrappixl.svg" alt="" width="150">
                </a>
            </div>
            <div class="d-lg-flex align-items-center gap-2">
                <h3 class="text-white mb-2 mb-lg-0 fs-5 text-center">Dashboard Recruteur</h3>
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
                            <a class="sidebar-link" href="/recruteur/dashboard" aria-expanded="false">
                                <i class="ti ti-atom"></i>
                                <span class="hide-menu">Dashboard</span>
                            </a>
                        </li>

                        <li class="nav-small-cap">
                            <iconify-icon icon="solar:menu-dots-linear" class="nav-small-cap-icon fs-4"></iconify-icon>
                            <span class="hide-menu">Gestion</span>
                        </li>
                        <li class="sidebar-item">
                            <a class="sidebar-link" href="/recruteur/employees" aria-expanded="false">
                                <i class="ti ti-users"></i>
                                <span class="hide-menu">Employés</span>
                            </a>
                        </li>
                        <li class="sidebar-item">
                            <a class="sidebar-link" href="/recruteur/annonces" aria-expanded="false">
                                <i class="ti ti-news"></i>
                                <span class="hide-menu">Annonces</span>
                            </a>
                        </li>
                        <li class="sidebar-item">
                            <a class="sidebar-link" href="/recruteur/tests" aria-expanded="false">
                                <i class="ti ti-clipboard-text"></i>
                                <span class="hide-menu">Tests</span>
                            </a>
                        </li>
                        <li class="sidebar-item">
                            <a class="sidebar-link" href="/recruteur/candidats" aria-expanded="false">
                                <i class="ti ti-user-search"></i>
                                <span class="hide-menu">Candidats</span>
                            </a>
                        </li>
                        <li class="sidebar-item">
                            <a class="sidebar-link" href="/recruteur/entretiens" aria-expanded="false">
                                <i class="ti ti-calendar"></i>
                                <span class="hide-menu">Entretiens par Évaluateur</span>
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
                   

                    <!-- Filter Section -->
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-body filter-section">
                                    <h5 class="card-title">Filtrer par urgence</h5>
                                    <form method="post" action="/profil/filter">
                                        <div class="d-flex gap-2 align-items-center">
                                            <select name="urgence" class="form-select" onchange="this.form.submit()">
                                                <option value="">Tous les niveaux d'urgence</option>
                                                <?php foreach ($niveauUrgences as $urgence): ?>
                                                    <option value="<?php echo $urgence['id']; ?>" <?php echo (isset($currentFilter) && $currentFilter == $urgence['id']) ? 'selected' : ''; ?>>
                                                        <?php echo htmlspecialchars($urgence['libelle']); ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                            <button type="submit" class="btn btn-primary">Filtrer</button>
                                            <?php if (isset($currentFilter)): ?>
                                                <a href="/admin/profil" class="btn btn-primary">Voir tous</a>
                                            <?php endif; ?>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Profiles List -->
                    <div class="row">
                        <?php if (empty($profils)): ?>
                            <div class="col-12">
                                <div class="card">
                                    <div class="card-body">
                                        <p>Aucun profil trouvé.</p>
                                        <a href="/profil/create" class="btn btn-primary">Créer le premier profil</a>
                                    </div>
                                </div>
                            </div>
                        <?php else: ?>
                            <?php foreach ($profils as $profil): ?>
                                <div class="col-lg-4 col-md-6">
                                    <div class="card profil-card">
                                        <div class="card-body">
                                            <div class="profil-header">
                                                <h5 class="card-title"><?php echo htmlspecialchars($profil['poste_titre']); ?></h5>
                                                <span class=" <?php 
                                                if ($profil['urgence_libelle']=='Faible') {
                                                    echo 'badge bg-success';
                                                } elseif ($profil['urgence_libelle']=='Moyen') {
                                                    echo 'badge bg-info';
                                                } elseif ($profil['urgence_libelle']=='Élevé') {
                                                    echo 'badge bg-warning';
                                                } elseif ($profil['urgence_libelle']=='Urgent') {
                                                    echo 'badge bg-danger';
                                                } ?>">
                                                    <?php echo htmlspecialchars($profil['urgence_libelle']); ?>
                                                </span>
                                            </div>
                                            <p><strong>Département:</strong> <?php echo htmlspecialchars($profil['departement_nom']); ?></p>
                                            <p><strong>Date limite:</strong> <?php echo date('d/m/Y', strtotime($profil['date_limite'])); ?></p>
                                            <?php if ($profil['annee_experience']): ?>
                                                <p><strong>Expérience:</strong> <?php echo $profil['annee_experience']; ?> ans
                                                <?php if ($profil['annee_experience_obligatoire']): ?><em>(obligatoire)</em><?php endif; ?>
                                                </p>
                                            <?php endif; ?>
                                            <?php if ($profil['age_min'] || $profil['age_max']): ?>
                                                <p><strong>Âge:</strong>
                                                <?php if ($profil['age_min']): ?>Min: <?php echo $profil['age_min']; ?> ans <?php endif; ?>
                                                <?php if ($profil['age_max']): ?>Max: <?php echo $profil['age_max']; ?> ans <?php endif; ?>
                                                <?php if ($profil['age_obligatoire']): ?><em>(obligatoire)</em><?php endif; ?>
                                                </p>
                                            <?php endif; ?>
                                            <?php if ($profil['diplome_libelle']): ?>
                                                <p><strong>Diplôme:</strong> <?php echo htmlspecialchars($profil['diplome_libelle']); ?>
                                                <?php if ($profil['filiere_libelle']): ?> - <?php echo htmlspecialchars($profil['filiere_libelle']); ?><?php endif; ?>
                                                <?php if ($profil['diplome_obligatoire']): ?><em>(obligatoire)</em><?php endif; ?>
                                                </p>
                                            <?php endif; ?>
                                            <!-- <div class="profil-actions">
                                                <a href="/profil/edit/<?php echo $profil['id']; ?>" class="btn btn-primary">Éditer</a>
                                                <a href="/profil/delete/<?php echo $profil['id']; ?>" class="btn btn-danger"
                                                   onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce profil ?')">Supprimer</a>
                                            </div> -->
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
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
        <!-- Main wrapper End -->
    </div>
    <!-- Body Wrapper End -->

    <script src="../../assets/libs/jquery/dist/jquery.min.js"></script>
    <script src="../../assets/libs/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../../assets/js/sidebarmenu.js"></script>
    <script src="../../assets/js/app.min.js"></script>
    <script src="../../assets/libs/simplebar/dist/simplebar.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/iconify-icon@1.0.8/dist/iconify-icon.min.js"></script>
</body>

</html>