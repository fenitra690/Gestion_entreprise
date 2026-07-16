<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Gestion des Employés - Admin</title>
    <link rel="shortcut icon" type="image/png" href="../../assets/images/logos/favicon.png" />
    <link rel="stylesheet" href="../../assets/css/neoflux.min.css" />
    <link rel="stylesheet" href="../../assets/css/globals.css" />
    <link rel="stylesheet" href="../../assets/css/employesCard.css" />
    <style>
    .employe-item {
        transition: all 0.3s ease;
    }

    .employe-item:hover {
        background-color: #f8f9fa;
    }

    .action-buttons .btn {
        padding: 0.25rem 0.5rem;
        font-size: 0.875rem;
    }

    .photo-employe {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        object-fit: cover;
    }
    </style>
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
        <!--  Sidebar End -->
        <div class="body-wrapper">
            <div class="container-fluid" style="max-width:max-content;">
                <div class="row">
                    <div class="col-lg-12 d-flex align-items-stretch">
                        <div class="card w-100">
                            <div class="card-body p-4">
                                <!-- En-tête avec titre et bouton -->
                                <div class="d-flex justify-content-between align-items-center mb-4">
                                    <h5 class="card-title fw-semibold mb-0">Liste des employés : <?= count($employes) ?>
                                        employé(s)</h5>
                                    <button class="btn btn-primary" data-bs-toggle="modal"
                                        data-bs-target="#employeModal">
                                        <i class="ti ti-plus me-2"></i>Ajouter un employé
                                    </button>
                                </div>

                                <!-- Modal pour le formulaire d'ajout/modification -->
                                <div class="modal fade" id="employeModal" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog modal-lg">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="formTitle">Ajouter un employé</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                    aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                <form id="employeForm" enctype="multipart/form-data">
                                                    <input type="hidden" id="employeId" name="id" value="">
                                                    <input type="hidden" id="utilisateurId" name="utilisateur_id"
                                                        value="">

                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <div class="mb-3">
                                                                <label for="nom" class="form-label">Nom *</label>
                                                                <input type="text" class="form-control" id="nom"
                                                                    name="nom" required>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="mb-3">
                                                                <label for="prenom" class="form-label">Prénom *</label>
                                                                <input type="text" class="form-control" id="prenom"
                                                                    name="prenom" required>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <div class="mb-3">
                                                                <label for="email" class="form-label">Email *</label>
                                                                <input type="email" class="form-control" id="email"
                                                                    name="email" required>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="mb-3">
                                                                <label for="telephone"
                                                                    class="form-label">Téléphone</label>
                                                                <input type="tel" class="form-control" id="telephone"
                                                                    name="telephone">
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <div class="mb-3">
                                                                <label for="genre_id" class="form-label">Genre *</label>
                                                                <select class="form-select" id="genre_id"
                                                                    name="genre_id" required>
                                                                    <option value="">Sélectionner un genre</option>
                                                                    <?php foreach ($genres as $genre): ?>
                                                                    <option value="<?= $genre['id'] ?>">
                                                                        <?= htmlspecialchars($genre['libelle']) ?>
                                                                    </option>
                                                                    <?php endforeach; ?>
                                                                </select>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="mb-3">
                                                                <label for="type_utilisateur_id" class="form-label">Type
                                                                    d'utilisateur *</label>
                                                                <select class="form-select" id="type_utilisateur_id"
                                                                    name="type_utilisateur_id" required>
                                                                    <option value="">Sélectionner un type</option>
                                                                    <?php foreach ($typesUtilisateurs as $type): ?>
                                                                    <option value="<?= $type['id'] ?>">
                                                                        <?= htmlspecialchars($type['libelle']) ?>
                                                                    </option>
                                                                    <?php endforeach; ?>
                                                                </select>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <div class="mb-3">
                                                                <label for="date_embauche" class="form-label">Date
                                                                    d'embauche *</label>
                                                                <input type="date" class="form-control"
                                                                    id="date_embauche" name="date_embauche" required>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="mb-3">
                                                                <label for="departement_id"
                                                                    class="form-label">Département</label>
                                                                <select class="form-select" id="departement_id"
                                                                    name="departement_id">
                                                                    <option value="">Sélectionner un département
                                                                    </option>
                                                                    <?php foreach ($departements as $departement): ?>
                                                                    <option value="<?= $departement['id'] ?>">
                                                                        <?= htmlspecialchars($departement['nom']) ?>
                                                                    </option>
                                                                    <?php endforeach; ?>
                                                                </select>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <div class="mb-3">
                                                                <label for="mot_de_passe" class="form-label"
                                                                    id="passwordLabel">Mot de passe *</label>
                                                                <input type="password" class="form-control"
                                                                    id="mot_de_passe" name="mot_de_passe">
                                                                <small class="form-text text-muted"
                                                                    id="passwordHelp">Laisser vide pour ne pas
                                                                    modifier</small>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="mb-3">
                                                                <label for="photo" class="form-label">Photo</label>
                                                                <input type="file" class="form-control" id="photo"
                                                                    name="photo" accept="image/*">
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary"
                                                            data-bs-dismiss="modal">Annuler</button>
                                                        <button type="submit" class="btn btn-primary"
                                                            id="submitBtn">Ajouter</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Liste des employés -->
                                <div class="employes-list-container row g-3 frame">
                                    <?php if (empty($employes)): ?>
                                    <div class="col-12 text-center p-4 border rounded bg-light">
                                        <div class="text-muted">
                                            <i class="ti ti-users-off fs-1 mb-2 d-block"></i>
                                            Aucun employé trouvé
                                        </div>
                                    </div>
                                    <?php else: ?>
                                    <?php foreach ($employes as $employe): ?>
                                    <div class="col-lg-6 col-md-12 div">
                                        <div class="mamam">
                                            <div class="div-2">
                                                <img class="ellipse"
                                                    src="../../assets/img/<?= htmlspecialchars($employe['photo'] ?? 'user-1.jpg') ?>"
                                                    alt="Photo de <?= htmlspecialchars($employe['nom'] . ' ' . $employe['prenom']) ?>" />
                                                <div class="div-wrapper">
                                                    <div class="text-wrapper">
                                                        <?= htmlspecialchars($employe['nom'] . ' ' . $employe['prenom']) ?>
                                                    </div>
                                                </div>
                                                <div class="div-wrapper-2 bg-info">
                                                    <div class="text-wrapper-2">
                                                        <?= htmlspecialchars($employe['poste'] ?? 'Non assigné') ?>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="img-2">
                                                <button
                                                    class="btn iconcard btn-sm btn-primary rounded-circle d-flex align-items-center justify-content-center edit-btn"
                                                    data-id="<?= $employe['id'] ?>"
                                                    data-utilisateur_id="<?= $employe['utilisateur_id'] ?>"
                                                    data-nom="<?= htmlspecialchars($employe['nom']) ?>"
                                                    data-prenom="<?= htmlspecialchars($employe['prenom']) ?>"
                                                    data-email="<?= htmlspecialchars($employe['email']) ?>"
                                                    data-telephone="<?= htmlspecialchars($employe['telephone'] ?? '') ?>"
                                                    data-genre_id="<?= $employe['genre_id'] ?>"
                                                    data-type_utilisateur_id="<?= $employe['type_utilisateur_id'] ?>"
                                                    data-date_embauche="<?= $employe['date_embauche'] ?>"
                                                    data-departement_id="<?= $employe['departement_id'] ?? '' ?>"
                                                    title="Modifier" data-bs-toggle="modal"
                                                    data-bs-target="#employeModal" style="width:40px;height:40px;">
                                                    <i class="ti ti-edit text-white"></i>
                                                </button>
                                                <a href="/admin/employes/show/<?= $employe['id'] ?>"
                                                    class="btn iconcard  btn-sm btn-warning rounded-circle d-flex align-items-center justify-content-center"
                                                    style="width:40px;height:40px;" title="Voir la fiche complète"
                                                    data-bs-toggle="tooltip">
                                                    <i class="ti ti-eye text-white"></i>
                                                </a>
                                            </div>
                                        </div>
                                        <div class="div-3">
                                            <div class="div-4">
                                                <div class="div-5">
                                                    <div class="text-wrapper-3">Département</div>
                                                    <div class="text-wrapper-4">
                                                        <?= htmlspecialchars($employe['departement_nom'] ?? 'Non assigné') ?>
                                                    </div>
                                                </div>
                                                <div class="div-5">
                                                    <div class="text-wrapper-3">Date d'embauche</div>
                                                    <div class="text-wrapper-4">
                                                        <?= htmlspecialchars($employe['date_embauche']) ?></div>
                                                </div>
                                            </div>
                                            <div class="div-6">
                                                <div class="div-7">
                                                    <div class="lets-icons-message">
                                                        <div class="group-2"><i
                                                                class="ti ti-phone text-success me-2"></i></div>
                                                    </div>
                                                    <div class="div-wrapper-3">
                                                        <div class="text-wrapper-5">
                                                            <?= htmlspecialchars($employe['telephone'] ?? 'N/A') ?>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="div-7">
                                                    <div class="lets-icons-message">
                                                        <div class="group-2">
                                                            <i class="ti ti-mail text-primary me-2"></i>
                                                        </div>
                                                    </div>
                                                    <div class="div-wrapper-3">
                                                        <div class="text-wrapper-5">
                                                            <?= htmlspecialchars($employe['email']) ?></div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="div-8">
                                                <div class="div-wrapper-4">
                                                    <div class="text-wrapper-6">Assignation Organisme Social</div>
                                                </div>
                                                <div class="div-wrapper-4">
                                                    <?php if ($employe['est_affilie'] == 1): ?>
                                                    <div class="mdi-success">
                                                        <span class="assigne bg-success"><i
                                                                class="ti ti-check me-1"></i></span>
                                                        <div class="text-wrapper-7">Assigné</div>
                                                    </div>
                                                    <?php else: ?>
                                                    <button
                                                        class="btn btn-sm btn-outline-primary assigner-organisme-btn w-100"
                                                        data-employe-id="<?= $employe['id'] ?>"
                                                        data-employe-nom="<?= htmlspecialchars($employe['nom'] . ' ' . $employe['prenom']) ?>"
                                                        data-bs-toggle="modal" data-bs-target="#assignationModal">
                                                        <i class="ti ti-plus me-1"></i>Assigner
                                                    </button>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <?php endforeach; ?>
                                    <?php endif; ?>
                                </div>

                                <!-- Styles -->
                                <style>
                                .employe-card {
                                    transition: all 0.3s ease;
                                }

                                .employe-card:hover {
                                    transform: translateY(-3px);
                                    box-shadow: 0 0.8rem 1.5rem rgba(0, 0, 0, 0.15);
                                }
                                </style>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal de confirmation d'assignation -->
        <div class="modal fade" id="assignationModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Confirmation d'assignation</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <p>Confirmez-vous l'envoi de la demande d'assignation du/de la nouvel(le) employé(e) <strong
                                id="employeNomAssignation"></strong> aux organismes CNAPS et OSTIE ?</p>
                        <br>
                                <p class="text-info">Cette assignation permettra à l'employé de bénéficier des prestations
                            sociales et des avantages liés à ces organismes.</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                        <button type="button" class="btn btn-primary" id="confirmAssignation">Confirmer</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal de confirmation de suppression -->
        <div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Confirmation de suppression</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <p>Êtes-vous sûr de vouloir supprimer l'employé "<span id="employeName"></span>" ?</p>
                        <p class="text-danger">Cette action est irréversible.</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                        <button type="button" class="btn btn-danger" id="confirmDelete">Supprimer</button>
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
                        <p class="mb-0">Conçu par <a href="https://wrappixel.com" target="_blank"
                                class="text-primary">WrapPixel</a></p>
                    </div>
                </div>
            </div>
        </footer>
        <!--  Main wrapper End -->
    </div>
    <!--  Body Wrapper End -->

    <script src="../../assets/libs/jquery/dist/jquery.min.js"></script>
    <script src="../../assets/libs/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../../assets/js/sidebarmenu.js"></script>
    <script src="../../assets/js/app.min.js"></script>
    <script>
    $(document).ready(function() {
        let currentEmployeId = null;
        let currentAssignationEmployeId = null;

        // Gestion de la soumission du formulaire
        $('#employeForm').on('submit', function(e) {
            e.preventDefault();

            const formData = new FormData(this);
            const employeId = $('#employeId').val();
            const url = employeId ? `/admin/employes/update/${employeId}` : '/admin/employes/create';
            const method = employeId ? 'PUT' : 'POST';

            $.ajax({
                url: url,
                type: method,
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    if (response.success) {
                        alert(response.message);
                        $('#employeModal').modal('hide');
                        window.location.reload();
                    } else {
                        alert(response.message);
                    }
                },
                error: function(xhr, status, error) {
                    alert('Une erreur est survenue: ' + (xhr.responseJSON?.message ||
                        error));
                }
            });
        });

        // Édition d'un employé
        $('.edit-btn').on('click', function() {
            const id = $(this).data('id');
            const utilisateurId = $(this).data('utilisateur_id');
            const nom = $(this).data('nom');
            const prenom = $(this).data('prenom');
            const email = $(this).data('email');
            const telephone = $(this).data('telephone');
            const genreId = $(this).data('genre_id');
            const typeUtilisateurId = $(this).data('type_utilisateur_id');
            const dateEmbauche = $(this).data('date_embauche');
            const departementId = $(this).data('departement_id');

            $('#employeId').val(id);
            $('#utilisateurId').val(utilisateurId);
            $('#nom').val(nom);
            $('#prenom').val(prenom);
            $('#email').val(email);
            $('#telephone').val(telephone);
            $('#genre_id').val(genreId);
            $('#type_utilisateur_id').val(typeUtilisateurId);
            $('#date_embauche').val(dateEmbauche);
            $('#departement_id').val(departementId);

            // Modifier le comportement du mot de passe en mode édition
            $('#mot_de_passe').prop('required', false);
            $('#passwordLabel').text('Mot de passe');
            $('#passwordHelp').show();

            $('#formTitle').text('Modifier l\'employé');
            $('#submitBtn').text('Modifier');
            currentEmployeId = id;
        });

        // Gestion de l'assignation aux organismes
        $('.assigner-organisme-btn').on('click', function() {
            const employeId = $(this).data('employe-id');
            const employeNom = $(this).data('employe-nom');
            
            $('#employeNomAssignation').text(employeNom);
            currentAssignationEmployeId = employeId;
        });

        // Confirmation d'assignation
        $('#confirmAssignation').on('click', function() {
            if (!currentAssignationEmployeId) return;
            
            $.ajax({
                url: `/admin/employes/assigner-organismes/${currentAssignationEmployeId}`,
                type: 'POST',
                success: function(response) {
                    if (response.success) {
                        // Fermer le modal et recharger directement
                        $('#assignationModal').modal('hide');
                        window.location.reload();
                    } else {
                        // En cas d'erreur, afficher un message
                        alert('Erreur: ' + response.message);
                    }
                },
                error: function(xhr, status, error) {
                    alert('Une erreur est survenue lors de l\'assignation: ' + (xhr.responseJSON?.message || error));
                }
            });
        });

        // Réinitialisation du formulaire quand le modal se ferme
        $('#employeModal').on('hidden.bs.modal', function() {
            resetForm();
        });

        // Suppression d'un employé
        $('.delete-btn').on('click', function() {
            const id = $(this).data('id');
            const nom = $(this).data('nom');

            $('#employeName').text(nom);
            $('#deleteModal').modal('show');
            currentEmployeId = id;
        });

        // Confirmation de suppression
        $('#confirmDelete').on('click', function() {
            $.ajax({
                url: `/admin/employes/delete/${currentEmployeId}`,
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
                error: function(xhr, status, error) {
                    alert('Une erreur est survenue lors de la suppression: ' + (xhr
                        .responseJSON?.message || error));
                    $('#deleteModal').modal('hide');
                }
            });
        });

        function resetForm() {
            $('#employeId').val('');
            $('#utilisateurId').val('');
            $('#employeForm')[0].reset();

            // Réinitialiser le comportement du mot de passe
            $('#mot_de_passe').prop('required', true);
            $('#passwordLabel').text('Mot de passe *');
            $('#passwordHelp').hide();

            $('#formTitle').text('Ajouter un employé');
            $('#submitBtn').text('Ajouter');
            currentEmployeId = null;
        }
    });
    </script>
</body>

</html>