<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Gestion des Postes - Admin</title>
    <link rel="shortcut icon" type="image/png" href="../../assets/images/logos/favicon.png" />
    <link rel="stylesheet" href="../../assets/css/neoflux.min.css" />
    <style>
        .poste-item {
            transition: all 0.3s ease;
        }
        .poste-item:hover {
            background-color: #f8f9fa;
        }
        .action-buttons .btn {
            padding: 0.25rem 0.5rem;
            font-size: 0.875rem;
        }
    </style>
</head>

<body>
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
            
        <div class="body-wrapper">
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

            <div class="body-wrapper-inner">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-lg-12 d-flex align-items-stretch">
                            <div class="card w-100">
                                <div class="card-body p-4">
                                    <h5 class="card-title fw-semibold mb-4">Gestion des Postes</h5>

                                    <div class="card mb-4">
                                        <div class="card-body">
                                            <h6 class="card-title mb-3" id="formTitle">Ajouter un poste</h6>
                                            <form id="posteForm">
                                                <input type="hidden" id="posteId" name="id" value="">
                                                <div class="row">
                                                    <div class="col-md-4">
                                                        <div class="mb-3">
                                                            <label for="titre" class="form-label">Titre *</label>
                                                            <input type="text" class="form-control" id="titre" name="titre" required>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="mb-3">
                                                            <label for="departement_id" class="form-label">Département *</label>
                                                            <select class="form-select" id="departement_id" name="departement_id" required>
                                                                <option value="">Sélectionner un département</option>
                                                                <?php foreach ($departements as $departement): ?>
                                                                <option value="<?= $departement['id'] ?>"><?= htmlspecialchars($departement['nom']) ?></option>
                                                                <?php endforeach; ?>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="mb-3">
                                                            <label for="statut_poste_id" class="form-label">Statut *</label>
                                                            <select class="form-select" id="statut_poste_id" name="statut_poste_id" required>
                                                                <option value="">Sélectionner un statut</option>
                                                                <?php foreach ($statuts as $statut): ?>
                                                                <option value="<?= $statut['id'] ?>"><?= htmlspecialchars($statut['libelle']) ?></option>
                                                                <?php endforeach; ?>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="mb-3">
                                                            <label for="salaire_min" class="form-label">Salaire minimum</label>
                                                            <input type="number" step="0.01" class="form-control" id="salaire_min" name="salaire_min">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="mb-3">
                                                            <label for="salaire_max" class="form-label">Salaire maximum</label>
                                                            <input type="number" step="0.01" class="form-control" id="salaire_max" name="salaire_max">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="mb-3">
                                                            <label for="date_expiration" class="form-label">Date d'expiration</label>
                                                            <input type="date" class="form-control" id="date_expiration" name="date_expiration">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-12">
                                                        <div class="mb-3">
                                                            <label for="description" class="form-label">Description</label>
                                                            <textarea class="form-control" id="description" name="description" rows="3"></textarea>
                                                        </div>
                                                    </div>
                                                </div>
                                                <button type="submit" class="btn btn-primary" id="submitBtn">Ajouter</button>
                                                <button type="button" class="btn btn-secondary" id="cancelBtn" style="display: none;">Annuler</button>
                                            </form>
                                        </div>
                                    </div>

                                    <div class="table-responsive">
                                        <table class="table text-nowrap mb-0 align-middle">
                                            <thead class="text-dark fs-4">
                                                <tr>
                                                    <th class="border-bottom-0">Titre</th>
                                                    <th class="border-bottom-0">Département</th>
                                                    <th class="border-bottom-0">Statut</th>
                                                    <th class="border-bottom-0">Salaire</th>
                                                    <th class="border-bottom-0">Description</th>
                                                    <th class="border-bottom-0">Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php if (empty($postes)): ?>
                                                <tr>
                                                    <td colspan="6" class="text-center">Aucun poste trouvé</td>
                                                </tr>
                                                <?php else: ?>
                                                <?php foreach ($postes as $poste): ?>
                                                <tr class="poste-item">
                                                    <td class="border-bottom-0"><?= htmlspecialchars($poste['titre']) ?></td>
                                                    <td class="border-bottom-0"><?= htmlspecialchars($poste['departement_nom']) ?></td>
                                                    <td class="border-bottom-0"><?= htmlspecialchars($poste['statut_nom']) ?></td>
                                                    <td class="border-bottom-0">
                                                        <?= $poste['salaire_min'] ? number_format($poste['salaire_min'], 2) . ' - ' . number_format($poste['salaire_max'], 2) : 'Non défini' ?>
                                                    </td>
                                                    <td class="border-bottom-0"><?= htmlspecialchars($poste['description'] ?? '') ?></td>
                                                    <td class="border-bottom-0 action-buttons">
                                                        <button class="btn btn-sm btn-warning edit-btn" 
                                                                data-id="<?= $poste['id'] ?>"
                                                                data-titre="<?= htmlspecialchars($poste['titre']) ?>"
                                                                data-description="<?= htmlspecialchars($poste['description'] ?? '') ?>"
                                                                data-departement_id="<?= $poste['departement_id'] ?>"
                                                                data-salaire_min="<?= $poste['salaire_min'] ?>"
                                                                data-salaire_max="<?= $poste['salaire_max'] ?>"
                                                                data-statut_poste_id="<?= $poste['statut_poste_id'] ?>"
                                                                data-date_expiration="<?= $poste['date_expiration'] ?>">
                                                            <i class="ti ti-edit"></i>
                                                        </button>
                                                        <button class="btn btn-sm btn-danger delete-btn" 
                                                                data-id="<?= $poste['id'] ?>"
                                                                data-titre="<?= htmlspecialchars($poste['titre']) ?>">
                                                            <i class="ti ti-trash"></i>
                                                        </button>
                                                    </td>
                                                </tr>
                                                <?php endforeach; ?>
                                                <?php endif; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Confirmation de suppression</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <p>Êtes-vous sûr de vouloir supprimer le poste "<span id="posteName"></span>" ?</p>
                            <p class="text-danger">Cette action est irréversible.</p>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                            <button type="button" class="btn btn-danger" id="confirmDelete">Supprimer</button>
                        </div>
                    </div>
                </div>
            </div>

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
        </div>
    </div>

    <script src="../../assets/libs/jquery/dist/jquery.min.js"></script>
    <script src="../../assets/libs/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../../assets/js/sidebarmenu.js"></script>
    <script src="../../assets/js/app.min.js"></script>
    <script>
    $(document).ready(function() {
        let currentPosteId = null;

        $('#posteForm').on('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            const posteId = $('#posteId').val();
            const url = posteId ? `/admin/postes/update/${posteId}` : '/admin/postes/create';
            const method = posteId ? 'PUT' : 'POST';
            
            $.ajax({
                url: url,
                type: method,
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    if (response.success) {
                        alert(response.message);
                        window.location.reload();
                    } else {
                        alert(response.message);
                    }
                },
                error: function() {
                    alert('Une erreur est survenue.');
                }
            });
        });

        $('.edit-btn').on('click', function() {
            const id = $(this).data('id');
            const titre = $(this).data('titre');
            const description = $(this).data('description');
            const departement_id = $(this).data('departement_id');
            const salaire_min = $(this).data('salaire_min');
            const salaire_max = $(this).data('salaire_max');
            const statut_poste_id = $(this).data('statut_poste_id');
            const date_expiration = $(this).data('date_expiration');

            $('#posteId').val(id);
            $('#titre').val(titre);
            $('#description').val(description);
            $('#departement_id').val(departement_id);
            $('#salaire_min').val(salaire_min);
            $('#salaire_max').val(salaire_max);
            $('#statut_poste_id').val(statut_poste_id);
            $('#date_expiration').val(date_expiration);
            
            $('#formTitle').text('Modifier le poste');
            $('#submitBtn').text('Modifier');
            $('#cancelBtn').show();
            
            currentPosteId = id;
        });

        $('#cancelBtn').on('click', function() {
            resetForm();
        });

        $('.delete-btn').on('click', function() {
            const id = $(this).data('id');
            const titre = $(this).data('titre');
            
            $('#posteName').text(titre);
            $('#deleteModal').modal('show');
            currentPosteId = id;
        });

        $('#confirmDelete').on('click', function() {
            $.ajax({
                url: `/admin/postes/delete/${currentPosteId}`,
                type: 'DELETE',
                success: function(response) {
                    if (response.success) {
                        alert(response.message);
                        window.location.reload();
                    } else {
                        alert(response.message);
                    }
                    $('#deleteModal').modal('hide');
                },
                error: function() {
                    alert('Une erreur est survenue lors de la suppression.');
                    $('#deleteModal').modal('hide');
                }
            });
        });

        function resetForm() {
            $('#posteId').val('');
            $('#posteForm')[0].reset();
            $('#formTitle').text('Ajouter un poste');
            $('#submitBtn').text('Ajouter');
            $('#cancelBtn').hide();
            currentPosteId = null;
        }
    });
    </script>
</body>
</html>