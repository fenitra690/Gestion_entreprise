<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard DRH - Système de Gestion</title>
    <link rel="shortcut icon" type="image/png" href="../../assets/images/logos/favicon.png" />
    <link rel="stylesheet" href="../../assets/css/neoflux.min.css" />
</head>

<body>
    <!--  Body Wrapper -->
    <div class="page-wrapper" id="main-wrapper" data-layout="vertical" data-navbarbg="skin6" data-sidebartype="full"
        data-sidebar-position="fixed" data-header-position="fixed">

        <!--  App Topstrip -->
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
            <!-- Sidebar scroll-->
            <div>
                <div class="brand-logo d-flex align-items-center justify-content-between">
                    <a href="./index.html" class="text-nowrap logo-img">
                        <img class="logoimg" src="../../assets/images/logos/jestion.jpg" alt="" />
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
                        </li><br>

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
                <!-- End Sidebar navigation -->
            </div>
        </aside>
        <!--  Sidebar End -->

        <!--  Main wrapper -->
        <div class="body-wrapper">
            <!--  Header Start -->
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
            <!--  Header End -->

            <div class="body-wrapper-inner">
                <div class="container-fluid">
                    <!--  Row 1 - Statistiques -->
                    <div class="row">
                        <div class="col-lg-3 col-sm-6">
                            <div class="card overflow-hidden">
                                <div class="card-body p-4">
                                    <h5 class="card-title mb-9 fw-semibold">Départements</h5>
                                    <div class="row align-items-center">
                                        <div class="col-8">
                                            <h4 class="fw-semibold mb-3"><?= $stats['total_departements'] ?></h4>
                                        </div>
                                        <div class="col-4">
                                            <div class="d-flex justify-content-center">
                                                <div
                                                    class="text-white bg-secondary rounded-circle p-6 d-flex align-items-center justify-content-center">
                                                    <i class="ti ti-building fs-6"></i>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-3 col-sm-6">
                            <div class="card overflow-hidden">
                                <div class="card-body p-4">
                                    <h5 class="card-title mb-9 fw-semibold">Postes</h5>
                                    <div class="row align-items-center">
                                        <div class="col-8">
                                            <h4 class="fw-semibold mb-3"><?= $stats['total_postes'] ?></h4>
                                        </div>
                                        <div class="col-4">
                                            <div class="d-flex justify-content-center">
                                                <div
                                                    class="text-white bg-primary rounded-circle p-6 d-flex align-items-center justify-content-center">
                                                    <i class="ti ti-briefcase fs-6"></i>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-3 col-sm-6">
                            <div class="card overflow-hidden">
                                <div class="card-body p-4">
                                    <h5 class="card-title mb-9 fw-semibold">Employés</h5>
                                    <div class="row align-items-center">
                                        <div class="col-8">
                                            <h4 class="fw-semibold mb-3"><?= $stats['total_employes'] ?></h4>
                                        </div>
                                        <div class="col-4">
                                            <div class="d-flex justify-content-center">
                                                <div
                                                    class="text-white bg-success rounded-circle p-6 d-flex align-items-center justify-content-center">
                                                    <i class="ti ti-users fs-6"></i>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-3 col-sm-6">
                            <div class="card overflow-hidden">
                                <div class="card-body p-4">
                                    <h5 class="card-title mb-9 fw-semibold">Candidats</h5>
                                    <div class="row align-items-center">
                                        <div class="col-8">
                                            <h4 class="fw-semibold mb-3"><?= $stats['total_candidats'] ?></h4>
                                        </div>
                                        <div class="col-4">
                                            <div class="d-flex justify-content-center">
                                                <div
                                                    class="text-white bg-warning rounded-circle p-6 d-flex align-items-center justify-content-center">
                                                    <i class="ti ti-user-search fs-6"></i>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!--  Row 1b - KPIs supplémentaires -->
                    <div class="row mt-4">
                        <div class="col-lg-2 col-sm-4">
                            <div class="card overflow-hidden">
                                <div class="card-body p-4 text-center">
                                    <h5 class="card-title mb-2 fw-semibold">Candidatures Aujourd'hui</h5>
                                    <h4 class="fw-semibold mb-0 text-primary" id="candidatures-ajd">
                                        <?= $stats2['kpis']['candidatures_ajd'] ?? '0' ?>
                                    </h4>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-2 col-sm-4">
                            <div class="card overflow-hidden">
                                <div class="card-body p-4 text-center">
                                    <h5 class="card-title mb-2 fw-semibold">Embauches Ce Mois</h5>
                                    <h4 class="fw-semibold mb-0 text-success" id="embauches-mois">
                                        <?= $stats2['kpis']['embauches_mois'] ?? '0' ?>
                                    </h4>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-2 col-sm-4">
                            <div class="card overflow-hidden">
                                <div class="card-body p-4 text-center">
                                    <h5 class="card-title mb-2 fw-semibold">Postes Ouverts</h5>
                                    <h4 class="fw-semibold mb-0 text-info" id="postes-ouverts">
                                        <?= $stats2['kpis']['postes_ouverts'] ?? '0' ?>
                                    </h4>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-2 col-sm-4">
                            <div class="card overflow-hidden">
                                <div class="card-body p-4 text-center">
                                    <h5 class="card-title mb-2 fw-semibold">Score Moyen</h5>
                                    <h4 class="fw-semibold mb-0 text-warning" id="score-moyen-ajd">
                                        <?= isset($stats2['kpis']['score_moyen_ajd']) ? round($stats2['kpis']['score_moyen_ajd'], 1) . '%' : '0%' ?>
                                    </h4>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-2 col-sm-4">
                            <div class="card overflow-hidden">
                                <div class="card-body p-4 text-center">
                                    <h5 class="card-title mb-2 fw-semibold">Entretiens Fini</h5>
                                    <h4 class="fw-semibold mb-0 text-danger" id="entretiens-ajd">
                                        <?= $stats2['kpis']['entretiens_ajd'] ?? '0' ?>
                                    </h4>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-2 col-sm-4">
                            <div class="card overflow-hidden">
                                <div class="card-body p-4 text-center">
                                    <h5 class="card-title mb-2 fw-semibold">Nombre Postes Occupe</h5>
                                    <h4 class="fw-semibold mb-0 text-secondary" id="taux-conversion">
                                        <?= isset($stats2['kpis']['pourcentage_occupation']) ? $stats2['kpis']['pourcentage_occupation'] . '%' : '0%' ?>
                                    </h4>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!--  Row 4 - Graphiques supplémentaires -->
                    <div class="row">
                        <div class="col-lg-8">
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="card-title mb-0">Postes les plus demandés</h5>
                                    <div id="postes-demandes-chart"></div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="card-title mb-0">Répartition par genre</h5>
                                    <div id="repartition-genre-chart"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-lg-12">
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="card-title mb-0">Scores moyens aux tests par poste</h5>
                                    <div id="scores-tests-chart"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!--  Row 2 - Validations en attente -->
                    <div class="row">
                        <div class="col-lg-4">
                            <div class="card">
                                <div class="card-body">
                                    <div class="d-flex align-items-center">
                                        <h5 class="card-title mb-0">Validations en attente</h5>
                                    </div>
                                    <div class="mt-4">
                                        <div class="d-flex align-items-center justify-content-between mb-3">
                                            <div class="d-flex align-items-center">
                                                <div
                                                    class="bg-light-primary rounded-circle p-6 d-flex align-items-center justify-content-center">
                                                    <i class="ti ti-briefcase text-primary fs-6"></i>
                                                </div>
                                                <div class="ms-3">
                                                    <h6 class="mb-0">Postes</h6>
                                                    <span class="text-muted fs-3">En attente de validation</span>
                                                </div>
                                            </div>
                                            <span
                                                class="badge bg-primary"><?= $stats['postes_attente_validation'] ?></span>
                                        </div>

                                        <div class="d-flex align-items-center justify-content-between mb-3">
                                            <div class="d-flex align-items-center">
                                                <div
                                                    class="bg-light-success rounded-circle p-6 d-flex align-items-center justify-content-center">
                                                    <i class="ti ti-user-plus text-success fs-6"></i>
                                                </div>
                                                <div class="ms-3">
                                                    <h6 class="mb-0">Recrutements</h6>
                                                    <span class="text-muted fs-3">En attente de validation</span>
                                                </div>
                                            </div>
                                            <span
                                                class="badge bg-success"><?= $stats['recrutements_attente_validation'] ?></span>
                                        </div>

                                        <div class="d-flex align-items-center justify-content-between">
                                            <div class="d-flex align-items-center">
                                                <div
                                                    class="bg-light-warning rounded-circle p-6 d-flex align-items-center justify-content-center">
                                                    <i class="ti ti-ad text-warning fs-6"></i>
                                                </div>
                                                <div class="ms-3">
                                                    <h6 class="mb-0">Annonces</h6>
                                                    <span class="text-muted fs-3">En attente de validation</span>
                                                </div>
                                            </div>
                                            <span
                                                class="badge bg-warning"><?= $stats['annonces_attente_validation'] ?></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-8">
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="card-title mb-0">Activité récente</h5>
                                    <div class="table-responsive mt-4">
                                        <table class="table table-hover mb-0">
                                            <thead>
                                                <tr>
                                                    <th>Candidat</th>
                                                    <th>Poste</th>
                                                    <th>Date de candidature</th>
                                                    <th>Statut</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($stats['recent_activities'] as $activity): ?>
                                                <tr>
                                                    <td><?= htmlspecialchars($activity['candidat_nom']) ?></td>
                                                    <td><?= htmlspecialchars($activity['poste_titre']) ?></td>
                                                    <td><?= date('d/m/Y', strtotime($activity['date_candidature'])) ?></td>
                                                    <td>
                                                        <?php if ($activity['statut'] == 'Acceptée'): ?>
                                                        <span class="badge bg-success"><?= $activity['statut'] ?></span>
                                                        <?php elseif ($activity['statut'] == 'Rejetée'): ?>
                                                        <span class="badge bg-danger"><?= $activity['statut'] ?></span>
                                                        <?php else: ?>
                                                        <span class="badge bg-warning text-dark"><?= $activity['statut'] ?></span>
                                                        <?php endif; ?>
                                                    </td>
                                                </tr>
                                                <?php endforeach; ?>
                                                <?php if (empty($recent_activities)): ?>
                                                <tr>
                                                    <td colspan="4" class="text-center text-muted">Aucune activité récente</td>
                                                </tr>
                                                <?php endif; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!--  Row 3 - Graphiques de statistiques avancées -->
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="card-title mb-0">Évolution des candidatures</h5>
                                    <div id="evolution-candidatures-chart"></div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="card-title mb-0">Répartition par statut</h5>
                                    <div id="repartition-statuts-chart"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    

                    <!--  Row 5 - Derniers graphiques -->

                </div>
            </div>
            <!--  Container End -->
            <!--  Footer Start -->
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
            <!--  Footer End -->
        </div>
        <!--  Main wrapper End -->
    </div>
    <!--  Body Wrapper End -->
  <script src="../../assets/libs/jquery/dist/jquery.min.js"></script>
  <script src="../../assets/libs/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
  <script src="../../assets/js/sidebarmenu.js"></script>
  <script src="../../assets/js/app.min.js"></script>
  <script src="../../assets/libs/apexcharts/dist/apexcharts.min.js"></script>
  <script src="../../assets/libs/simplebar/dist/simplebar.js"></script>
  <script src="../../assets/js/dashboard.js"></script>
  <!-- solar icons -->
  <script src="https://cdn.jsdelivr.net/npm/iconify-icon@1.0.8/dist/iconify-icon.min.js"></script>

  <script>
document.addEventListener('DOMContentLoaded', function() {
    const stats2 = <?= json_encode($stats2 ?? []) ?>;

    const colors = {
        green: '#10b981',
        teal: '#14b8a6',
        lime: '#84cc16',
        amber: '#f59e0b',
        red: '#ef4444',
        purple: '#8b5cf6'
    };

    // === 1. ÉVOLUTION : Ligne + Zone + Points glow ===
    function initEvolutionCandidaturesChart() {
        const container = document.querySelector("#evolution-candidatures-chart");
        if (!container || !stats2.evolution_candidatures?.length) {
            container && (container.innerHTML = '<div style="text-align:center;padding:3rem;color:#718096;">Aucune donnée</div>');
            return;
        }

        const options = {
            series: [
                { name: 'Candidatures', data: stats2.evolution_candidatures.map(i => i.nombre_candidatures || 0) },
                { name: 'Embauches', data: stats2.evolution_candidatures.map(i => i.embauches || 0) }
            ],
            chart: { type: 'area', height: 380, fontFamily: 'Inter, sans-serif', toolbar: { show: true } },
            stroke: { curve: 'smooth', width: 4 },
            colors: [colors.green, colors.teal],
            fill: { type: 'gradient', gradient: { shadeIntensity: 1, opacityFrom: 0.6, opacityTo: 0.1 } },
            markers: {
                size: 6,
                colors: ['#fff'],
                strokeColors: [colors.green, colors.teal],
                strokeWidth: 3,
                hover: { size: 8 }
            },
            xaxis: { categories: stats2.evolution_candidatures.map(i => i.date), labels: { rotate: -45 } },
            yaxis: { labels: { formatter: v => Math.floor(v) } },
            grid: { borderColor: '#e2e8f0', strokeDashArray: 5 },
            tooltip: { theme: 'light' }
        };
        new ApexCharts(container, options).render();
    }

    // === 2. STATUTS : Donut 3D avec trou animé ===
    function initRepartitionStatutsChart() {
        const container = document.querySelector("#repartition-statuts-chart");
        if (!container || !stats2.repartition_statuts?.length) {
            container && (container.innerHTML = '<div style="text-align:center;padding:3rem;color:#718096;">Aucune donnée</div>');
            return;
        }

        const options = {
            series: stats2.repartition_statuts.map(i => i.nombre || 0),
            chart: { type: 'donut', height: 380 },
            colors: [colors.green, colors.teal, colors.lime, colors.amber, colors.red],
            labels: stats2.repartition_statuts.map(i => i.statut),
            plotOptions: {
                pie: {
                    startAngle: -90,
                    endAngle: 270,
                    donut: {
                        size: '65%',
                        background: 'transparent',
                        labels: {
                            show: true,
                            total: {
                                show: true,
                                showAlways: true,
                                fontSize: '22px',
                                fontWeight: 800,
                                color: colors.green,
                                formatter: w => w.globals.seriesTotals.reduce((a,b) => a+b, 0)
                            }
                        }
                    }
                }
            },
            dataLabels: { enabled: false },
            legend: { position: 'bottom', formatter: (name, opts) => `${name}: ${opts.w.globals.series[opts.seriesIndex]}` }
        };
        new ApexCharts(container, options).render();
    }

    // === 3. POSTES : Barres HORIZONTALES arrondies ===
    function initPostesDemandesChart() {
        const container = document.querySelector("#postes-demandes-chart");
        if (!container || !stats2.postes_demandes?.length) {
            container && (container.innerHTML = '<div style="text-align:center;padding:3rem;color:#718096;">Aucune donnée</div>');
            return;
        }

        const options = {
            series: [
                { name: 'Candidatures', data: stats2.postes_demandes.map(i => i.nombre_candidatures || 0) },
                { name: 'Embauches', data: stats2.postes_demandes.map(i => i.embauches || 0) }
            ],
            chart: { type: 'bar', height: 380, toolbar: { show: true } },
            plotOptions: {
                bar: {
                    horizontal: true,
                    borderRadius: 10,
                    borderRadiusApplication: 'end',
                    columnWidth: '70%'
                }
            },
            colors: [colors.green, colors.teal],
            dataLabels: { enabled: true, offsetX: -5, style: { fontSize: '12px', colors: ['#fff'] } },
            xaxis: { categories: stats2.postes_demandes.map(i => i.titre) },
            yaxis: { labels: { style: { colors: '#64748b' } } },
            grid: { show: false },
            tooltip: { y: { formatter: v => v + " candidatures" } }
        };
        new ApexCharts(container, options).render();
    }

    // === 4. GENRE : Pie en DEMI-CERCLE (arc) ===
    function initRepartitionGenreChart() {
        const container = document.querySelector("#repartition-genre-chart");
        if (!container || !stats2.repartition_genre?.length) {
            container && (container.innerHTML = '<div style="text-align:center;padding:3rem;color:#718096;">Aucune donnée</div>');
            return;
        }

        const options = {
            series: stats2.repartition_genre.map(i => i.nombre_candidats || 0),
            chart: { type: 'pie', height: 380 },
            colors: [colors.purple, colors.teal, colors.lime],
            labels: stats2.repartition_genre.map(i => i.genre),
            plotOptions: {
                pie: {
                    startAngle: -90,
                    endAngle: 90,
                    offsetY: 50,
                    expandOnClick: false
                }
            },
            dataLabels: {
                enabled: true,
                formatter: (val, opts) => `${opts.w.config.series[opts.seriesIndex]} (${val.toFixed(1)}%)`,
                style: { fontWeight: 600 }
            },
            legend: { position: 'bottom' },
            responsive: [{
                breakpoint: 480,
                options: { chart: { width: 300 }, legend: { position: 'bottom' } }
            }]
        };
        new ApexCharts(container, options).render();
    }

    // === 5. SCORES : RADAR (étoile) avec remplissage ===
    function initScoresTestsChart() {
        const container = document.querySelector("#scores-tests-chart");
        if (!container || !stats2.scores_tests?.length) {
            container && (container.innerHTML = '<div style="text-align:center;padding:3rem;color:#718096;">Aucune donnée</div>');
            return;
        }

        const options = {
            series: [{
                name: 'Score Moyen',
                data: stats2.scores_tests.map(i => parseFloat(i.score_moyen) || 0)
            }],
            chart: { type: 'radar', height: 380, toolbar: { show: true } },
            colors: [colors.green],
            stroke: { width: 3 },
            fill: { opacity: 0.3 },
            markers: { size: 5, hover: { size: 8 } },
            xaxis: { categories: stats2.scores_tests.map(i => i.poste) },
            yaxis: { show: false, max: 100 },
            tooltip: { y: { formatter: v => v.toFixed(1) + '%' } }
        };
        new ApexCharts(container, options).render();
    }

    // === KPI ANIMATION ===
    function initKPICards() {
        if (!stats2.kpis) return;
        const animate = (id, val, suffix = '') => {
            const el = document.getElementById(id);
            if (!el) return;
            let i = 0;
            const step = () => {
                i += val / 50;
                if (i >= val) el.textContent = Math.floor(val) + suffix;
                else { el.textContent = Math.floor(i) + suffix; requestAnimationFrame(step); }
            };
            step();
        };
        animate('candidatures-ajd', stats2.kpis.candidatures_ajd || 0);
        animate('embauches-mois', stats2.kpis.embauches_mois || 0);
        animate('postes-ouverts', stats2.kpis.postes_ouverts || 0);
        animate('entretiens-ajd', stats2.kpis.entretiens_ajd || 0);
        animate('taux-conversion', stats2.kpis.pourcentage_occupation || 0, '%');
    }

    // Lancer tous les graphiques
    initEvolutionCandidaturesChart();
    initRepartitionStatutsChart();
    initPostesDemandesChart();
    initRepartitionGenreChart();
    initScoresTestsChart();
    initKPICards();
});
</script>
</body>

</html>