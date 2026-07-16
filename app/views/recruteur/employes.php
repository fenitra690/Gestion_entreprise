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
                    <div class="row">
                        <div class="col-lg-12 d-flex align-items-stretch">
                            <div class="card w-100">
                                <div class="card-body p-4">
                                    <h5 class="card-title fw-semibold mb-4">Liste des Employés</h5>
                                    
                                    <!-- Liste des employés -->
                                    <div class="table-responsive">
                                        <table class="table text-nowrap mb-0 align-middle">
                                            <thead class="text-dark fs-4">
                                                <tr>
                                                    <th class="border-bottom-0">Photo</th>
                                                    <th class="border-bottom-0">Nom & Prénom</th>
                                                    <th class="border-bottom-0">Email</th>
                                                    <th class="border-bottom-0">Téléphone</th>
                                                    <th class="border-bottom-0">Département</th>
                                                    <th class="border-bottom-0">Date d'embauche</th>
                                                    <!-- <th class="border-bottom-0">Actions</th> -->
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php if (empty($employes)): ?>
                                                <tr>
                                                    <td colspan="7" class="text-center">Aucun employé trouvé</td>
                                                </tr>
                                                <?php else: ?>
                                                <?php foreach ($employes as $employe): ?>
                                                <tr class="employe-item">
                                                    <td class="border-bottom-0">
                                                        <img src="../../assets/img/<?= htmlspecialchars($employe['photo'] ?? 'user-1.jpg') ?>" 
                                                             alt="Photo" class="photo-employe">
                                                    </td>
                                                    <td class="border-bottom-0"><?= htmlspecialchars($employe['nom'] . ' ' . $employe['prenom']) ?></td>
                                                    <td class="border-bottom-0"><?= htmlspecialchars($employe['email']) ?></td>
                                                    <td class="border-bottom-0"><?= htmlspecialchars($employe['telephone'] ?? 'N/A') ?></td>
                                                    <td class="border-bottom-0"><?= htmlspecialchars($employe['departement_nom'] ?? 'Non assigné') ?></td>
                                                    <td class="border-bottom-0"><?= date('d/m/Y', strtotime($employe['date_embauche'])) ?></td>
                                                    <!-- <td class="border-bottom-0 action-buttons">
                                                        <button class="btn btn-sm btn-warning edit-btn" 
                                                                data-id="<?= $employe['id'] ?>"
                                                                data-utilisateur_id="<?= $employe['utilisateur_id'] ?>"
                                                                data-nom="<?= htmlspecialchars($employe['nom']) ?>"
                                                                data-prenom="<?= htmlspecialchars($employe['prenom']) ?>"
                                                                data-email="<?= htmlspecialchars($employe['email']) ?>"
                                                                data-telephone="<?= htmlspecialchars($employe['telephone'] ?? '') ?>"
                                                                data-genre_id="<?= $employe['genre_id'] ?? '' ?>"
                                                                data-type_utilisateur_id="<?= $employe['type_utilisateur_id'] ?>"
                                                                data-date_embauche="<?= $employe['date_embauche'] ?>"
                                                                data-departement_id="<?= $employe['departement_id'] ?? '' ?>">
                                                            <i class="ti ti-edit"></i>
                                                        </button>
                                                        <button class="btn btn-sm btn-danger delete-btn" 
                                                                data-id="<?= $employe['id'] ?>"
                                                                data-nom="<?= htmlspecialchars($employe['nom'] . ' ' . $employe['prenom']) ?>">
                                                            <i class="ti ti-trash"></i>
                                                        </button>
                                                    </td> -->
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
    <script>
    $(document).ready(function() {
        let currentEmployeId = null;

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
                        window.location.reload();
                    } else {
                        alert(response.message);
                    }
                },
                error: function(xhr, status, error) {
                    alert('Une erreur est survenue: ' + (xhr.responseJSON?.message || error));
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
            $('#cancelBtn').show();
            
            currentEmployeId = id;
        });

        // Annulation de l'édition
        $('#cancelBtn').on('click', function() {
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
                    alert('Une erreur est survenue lors de la suppression: ' + (xhr.responseJSON?.message || error));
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
            $('#cancelBtn').hide();
            currentEmployeId = null;
        }
    });
    </script>
</body>

</html>