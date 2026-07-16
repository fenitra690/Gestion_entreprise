<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Questions QCM - Système de Gestion</title>
    <link rel="shortcut icon" type="image/png" href="../../assets/images/logos/favicon.png" />
    <link rel="stylesheet" href="../../assets/css/neoflux.min.css" />

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" 
      integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" 
      crossorigin="anonymous">
</head>
<body>
    <!-- Body Wrapper -->
    <div class="page-wrapper" id="main-wrapper" data-layout="vertical" data-navbarbg="skin6" data-sidebartype="full" data-sidebar-position="fixed" data-header-position="fixed">
        <!-- App Topstrip -->
        <div class="app-topstrip bg-dark py-6 px-3 w-100 d-lg-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center justify-content-center gap-5 mb-2 mb-lg-0">
                <a class="d-flex justify-content-center" href="#">
                    <img src="assets/images/logos/logo-wrappixel.svg" alt="" width="150">
                </a>
            </div>
            <div class="d-lg-flex align-items-center gap-2">
                <h3 class="text-white mb-2 mb-lg-0 fs-5 text-center">Questions QCM</h3>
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
                <!-- Sidebar navigation -->
                <nav class="sidebar-nav scroll-sidebar" data-simplebar="">
                    <ul id="sidebarnav">
                        <li class="nav-small-cap">
                            <iconify-icon icon="solar:menu-dots-linear" class="nav-small-cap-icon fs-4"></iconify-icon>
                            <span class="hide-menu">Tableau de Bord</span>
                        </li>
                        <li class="sidebar-item">
                            <a class="sidebar-link" href="/admin/dashboard" aria-expanded="false">
                                <i class="ti ti-atom"></i>
                                <span class="hide-menu">Dashboard</span>
                            </a>
                        </li>
                        <li class="nav-small-cap">
                            <iconify-icon icon="solar:menu-dots-linear" class="nav-small-cap-icon fs-4"></iconify-icon>
                            <span class="hide-menu">Gestion</span>
                        </li>
                        <li class="sidebar-item">
                            <a class="sidebar-link" href="/admin/departements" aria-expanded="false">
                                <i class="ti ti-building"></i>
                                <span class="hide-menu">Départements</span>
                            </a>
                        </li>
                        <li class="sidebar-item">
                            <a class="sidebar-link" href="/admin/postes" aria-expanded="false">
                                <i class="ti ti-briefcase"></i>
                                <span class="hide-menu">Postes</span>
                            </a>
                        </li>
                        <li class="sidebar-item">
                            <a class="sidebar-link" href="/admin/employes" aria-expanded="false">
                                <i class="ti ti-users"></i>
                                <span class="hide-menu">Employés</span>
                            </a>
                        </li>
                        <li class="sidebar-item">
                            <a class="sidebar-link" href="/admin/profil" aria-expanded="false">
                                <i class="ti ti-news"></i>
                                <span class="hide-menu">Annonces</span>
                            </a>
                        </li>
                        <li class="sidebar-item active">
                            <a class="sidebar-link" href="/admin/tests" aria-expanded="false">
                                <i class="ti ti-clipboard-text"></i>
                                <span class="hide-menu">Tests</span>
                            </a>
                        </li>
                        <li class="sidebar-item">
                            <a class="sidebar-link" href="/admin/candidats" aria-expanded="false">
                                <i class="ti ti-user-search"></i>
                                <span class="hide-menu">Candidatures Par Postes</span>

                            </a>
                        </li>
                        <li class="sidebar-item">
                            <a class="sidebar-link" href="/admin/entretiens" aria-expanded="false">
                                <i class="ti ti-calendar"></i>
                                <span class="hide-menu">Entretiens</span>
                            </a>
                        </li>
                        <li class="sidebar-item">
                            <a class="sidebar-link" href="/admin/contrats" aria-expanded="false">
                                <i class="ti ti-file-contract"></i>
                                <span class="hide-menu">Contrats</span>
                            </a>
                        </li>
                        <li class="nav-small-cap">
                            <iconify-icon icon="solar:menu-dots-linear" class="nav-small-cap-icon fs-4"></iconify-icon>
                            <span class="hide-menu">Validations</span>
                        </li>
                        <li class="sidebar-item">
                            <a class="sidebar-link" href="/admin/validation/poste" aria-expanded="false">
                                <i class="ti ti-check"></i>
                                <span class="hide-menu">Validation Postes</span>
                            </a>
                        </li>
                        <li class="sidebar-item">
                            <a class="sidebar-link" href="/admin/validation
" aria-expanded="false">
                                <i class="ti ti-user-plus"></i>
                                <span class="hide-menu">Validation Recrutements</span>
                            </a>
                        </li>
                        <li class="sidebar-item">
                            <a class="sidebar-link" href="/admin/validation/annonce" aria-expanded="false">
                                <i class="ti ti-ad"></i>
                                <span class="hide-menu">Validation Annonces</span>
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
                                <a class="nav-link" href="javascript:void(0)" id="drop2" data-bs-toggle="dropdown" aria-expanded="false">
                                    <img src="../../assets/images/profile/user-1.jpg" alt="" width="35" height="35" class="rounded-circle">
                                </a>
                                <div class="dropdown-menu dropdown-menu-end dropdown-menu-animate-up" aria-labelledby="drop2">
                                    <div class="message-body">
                                        <a href="javascript:void(0)" class="d-flex align-items-center gap-2 dropdown-item">
                                            <i class="ti ti-user fs-6"></i>
                                            <p class="mb-0 fs-3">Mon Profil</p>
                                        </a>
                                        <a href="/logout" class="btn btn-outline-primary mx-3 mt-2 d-block">Déconnexion</a>
                                    </div>
                                </div>
                            </li>
                        </ul>
                    </div>
                </nav>
            </header>
            <!-- Header End -->

    <div class="body-wrapper-inner">
    <div class="container-fluid py-4">

        <!-- Ajouter une Question -->
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">
                    ➕ Ajouter une Question au Test : 
                    <span class="fw-bold"><?= htmlspecialchars($test_selected['titre']) ?></span>
                </h5>
            </div>
            <div class="card-body">
                <form method="post" action="<?= Flight::get('flight.base_url') ?>/questions_qcm/insert" class="row g-3">
                    
                    <input type="hidden" name="test_id" value="<?= $test_selected['id'] ?>">

                    <div class="col-12">
                        <label class="form-label">Énoncé</label>
                        <textarea name="enonce" class="form-control" rows="3" placeholder="Saisissez l'énoncé de la question" required></textarea>
                    </div>

                    <div class="col-12">
                        <label class="form-label">Réponses possibles</label>
                        <input type="text" name="reponses_possibles" class="form-control" 
                               placeholder="Ex: A) Paris | B) London | C) Rome" required>
                        <small class="text-muted">Séparez les réponses par <code>|</code></small>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Réponse valide</label>
                        <input type="text" name="reponse_valide" maxlength="1" class="form-control text-uppercase" placeholder="Ex: A" required>
                    </div>

                    <div class="col-12 text-end">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-plus-circle"></i> Ajouter la question
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Liste des Questions -->
        <div class="card shadow-sm">
            <div class="card-header bg-dark text-white">
                <h5 class="mb-0">
                    📋 Questions du test : 
                    <span class="fw-bold text-warning"><?= htmlspecialchars($test_selected['titre']) ?></span>
                </h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Énoncé</th>
                                <th>Réponses possibles</th>
                                <th>Réponse valide</th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($questions)): ?>
                                <?php foreach ($questions as $q): ?>
                                <tr>
                                    <td class="fw-bold"><?= $q['id'] ?></td>
                                    <td><?= nl2br(htmlspecialchars($q['enonce'])) ?></td>
                                    <td>
                                        <?php
                                            $answers = explode('|', $q['reponses_possibles']);
                                            foreach ($answers as $ans) {
                                                echo '<span class="badge bg-secondary me-1">' . htmlspecialchars(trim($ans)) . '</span> ';
                                            }
                                        ?>
                                    </td>
                                    <td>
                                        <span class="badge bg-success px-3 py-2"><?= htmlspecialchars($q['reponse_valide']) ?></span>
                                    </td>
                                    <td class="text-center">
                                        <div class="btn-group btn-group-sm" role="group">
                                            <a href="<?= Flight::get('flight.base_url') ?>/questions_qcm/edit/<?= $q['id'] ?>" 
                                               class="btn btn-warning">
                                                <i class="bi bi-pencil-square"></i> Modifier
                                            </a>
                                            <a href="<?= Flight::get('flight.base_url') ?>/questions_qcm/delete/<?= $q['id'] ?>" 
                                               class="btn btn-danger"
                                               onclick="return confirm('Supprimer cette question ?');">
                                                <i class="bi bi-trash"></i> Supprimer
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5" class="text-center text-muted">
                                        Aucune question n’a encore été ajoutée à ce test.
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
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
                            <p class="mb-0">© 2024 Système de Gestion</p>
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

    <script src="../../assets/libs/jquery/dist/jquery.min.js"></script>
    <script src="../../assets/libs/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../../assets/js/sidebarmenu.js"></script>
    <script src="../../assets/js/app.min.js"></script>
    <script src="../../assets/libs/apexcharts/dist/apexcharts.min.js"></script>
    <script src="../../assets/libs/simplebar/dist/simplebar.js"></script>
    <script src="../../assets/js/dashboard.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/iconify-icon@1.0.8/dist/iconify-icon.min.js"></script>
</body>
</html>