<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Profil Candidat - Système de Gestion</title>
    <link rel="shortcut icon" type="image/png" href="../../../assets/images/logos/favicon.png" />
    <link rel="stylesheet" href="../../../assets/css/neoflux.min.css" />
    <style>
/* ========================================
   FORM DYNAMIC - DESIGN PREMIUM
   Compatible avec styles1.css - Léger & pro
   Palette verte, Inter, ombres douces, responsive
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
    margin-bottom: 1rem;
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

/* Champs */
input,
select,
textarea {
    width: 100%;
    padding: 0.5rem 0.75rem;
    border: 1.5px solid var(--color-border);
    border-radius: var(--radius-sm);
    background: var(--color-bg-secondary);
    color: var(--color-text);
    font-size: 0.9375rem;
    transition: var(--transition-fast);
}

input:focus,
select:focus,
textarea:focus {
    outline: none;
    border-color: var(--primary);
    box-shadow: 0 0 0 3px var(--primary-light);
}

/* Boutons */
.btn-submit,
.btn-add,
.btn-remove {
    padding: 0.75rem 1.5rem;
    border: none;
    border-radius: var(--radius-sm);
    cursor: pointer;
    font-weight: 600;
    font-size: 1rem;
    transition: var(--transition-fast);
    box-shadow: var(--shadow-xs);
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
}

.btn-submit {
    background: var(--primary);
    color: white;
}

.btn-submit:hover {
    background: var(--primary-dark);
    transform: translateY(-1px);
    box-shadow: var(--shadow-md);
}

.btn-add {
    background: var(--info);
    color: white;
}

.btn-add:hover {
    background: var(--info-dark);
    transform: translateY(-1px);
    box-shadow: var(--shadow-md);
}

.btn-remove {
    background: var(--danger);
    color: white;
}

.btn-remove:hover {
    background: var(--danger-dark);
    transform: translateY(-1px);
    box-shadow: var(--shadow-md);
}

/* Formulaire dynamique */
.dynamic-form {
    border: 1px solid var(--color-border);
    padding: 1rem;
    margin-bottom: 1rem;
    border-radius: var(--radius-md);
    background: var(--color-bg-secondary);
    position: relative;
}

.dynamic-form + .btn-remove {
    margin-top: 0.5rem;
}

/* Dark mode */
body.dark-theme .form-section,
body.dark-theme .dynamic-form {
    background: var(--color-surface-dark);
    border-color: var(--color-border-dark);
}

body.dark-theme input,
body.dark-theme select,
body.dark-theme textarea {
    background: var(--color-bg-dark);
    color: var(--color-text-dark);
    border-color: var(--color-border-dark);
}

body.dark-theme label {
    color: var(--color-muted-dark);
}

/* Responsive */
@media (max-width: 768px) {
    .form-container {
        margin: 2rem auto;
        padding: 1rem;
    }
    
    .form-section,
    .dynamic-form {
        padding: 1.25rem;
    }
    
    .btn-submit,
    .btn-add,
    .btn-remove {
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
                <h3 class="text-white mb-2 mb-lg-0 fs-5 text-center">Création du profil candidat</h3>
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
                        <h1 class="card-title">Création du profil candidat</h1>
                        <form action="/deposer-dossier/<?php echo $poste_id; ?>/traiter-inscription" method="POST" enctype="multipart/form-data">
                            <!-- Informations personnelles -->
                            <div class="form-section">
                                <h2 class="form-title">Informations personnelles</h2>
                                <div class="form-group">
                                    <label>Date de naissance</label>
                                    <input type="date" name="date_naissance" required>
                                </div>
                                <div class="form-group">
                                    <label>Adresse</label>
                                    <textarea name="adresse" required></textarea>
                                </div>
                                <div class="form-group">
                                    <label>Proximité géographique</label>
                                    <select name="proximite_id" required>
                                        <option value="">Sélectionnez une ville</option>
                                        <?php foreach ($proximites as $proximite): ?>
                                            <option value="<?php echo $proximite['id']; ?>"><?php echo $proximite['ville']; ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>

                            <!-- Expérience professionnelle -->
                            <div class="form-section">
                                <h2 class="form-title">Expérience professionnelle</h2>
                                <div class="form-group">
                                    <label>Poste occupé</label>
                                    <input type="text" name="experience_poste" required>
                                </div>
                                <div class="form-group">
                                    <label>Année de début</label>
                                    <input type="number" name="experience_annee_debut" min="1900" max="2099" required>
                                </div>
                                <div class="form-group">
                                    <label>Année de fin</label>
                                    <input type="number" name="experience_annee_fin" min="1900" max="2099">
                                </div>
                                <div class="form-group">
                                    <label>Lieu</label>
                                    <input type="text" name="experience_lieu">
                                </div>
                            </div>

                            <!-- Diplômes -->
                            <div class="form-section">
                                <h2 class="form-title">Formation et diplômes</h2>
                                <div id="diplomes-container">
                                    <div class="dynamic-form diplome-form">
                                        <div class="form-group">
                                            <label>Type de diplôme</label>
                                            <select name="diplomes[0][type_diplome_id]" required>
                                                <option value="">Sélectionnez un type</option>
                                                <?php foreach ($typesDiplomes as $type): ?>
                                                    <option value="<?php echo $type['id']; ?>"><?php echo $type['libelle']; ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label>Filière</label>
                                            <select name="diplomes[0][filiere_id]" required>
                                                <option value="">Sélectionnez une filière</option>
                                                <?php foreach ($filieres as $filiere): ?>
                                                    <option value="<?php echo $filiere['id']; ?>"><?php echo $filiere['libelle']; ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label>Année de début</label>
                                            <input type="number" name="diplomes[0][annee_debut]" min="1900" max="2099" required>
                                        </div>
                                        <div class="form-group">
                                            <label>Année de fin</label>
                                            <input type="number" name="diplomes[0][annee_fin]" min="1900" max="2099">
                                        </div>
                                        <div class="form-group">
                                            <label>Mention</label>
                                            <select name="diplomes[0][mention_id]">
                                                <option value="">Sélectionnez une mention</option>
                                                <?php foreach ($mentions as $mention): ?>
                                                    <option value="<?php echo $mention['id']; ?>"><?php echo $mention['libelle']; ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label>École/Université</label>
                                            <input type="text" name="diplomes[0][ecole]" required>
                                        </div>
                                    </div>
                                </div>
                                <button type="button" class="btn-add" onclick="addDiplomeForm()">+ Ajouter un autre diplôme</button>
                            </div>

                            <!-- Compétences -->
                            <div class="form-section">
                                <h2 class="form-title">Compétences</h2>
                                <?php foreach ($competences as $competence): ?>
                                    <div class="form-group">
                                        <label>
                                            <input type="checkbox" name="competences[]" value="<?php echo $competence['id']; ?>">
                                            <?php echo $competence['libelle']; ?>
                                        </label>
                                    </div>
                                <?php endforeach; ?>
                            </div>

                            <button type="submit" class="btn-submit">Enregistrer le profil</button>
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
    <script>
        let diplomeCount = 1;
        function addDiplomeForm() {
            const container = document.getElementById('diplomes-container');
            const newForm = document.createElement('div');
            newForm.className = 'dynamic-form diplome-form';
            newForm.innerHTML = `
                <div class="form-group">
                    <label>Type de diplôme</label>
                    <select name="diplomes[${diplomeCount}][type_diplome_id]" required>
                        <option value="">Sélectionnez un type</option>
                        <?php foreach ($typesDiplomes as $type): ?>
                            <option value="<?php echo $type['id']; ?>"><?php echo $type['libelle']; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Filière</label>
                    <select name="diplomes[${diplomeCount}][filiere_id]" required>
                        <option value="">Sélectionnez une filière</option>
                        <?php foreach ($filieres as $filiere): ?>
                            <option value="<?php echo $filiere['id']; ?>"><?php echo $filiere['libelle']; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Année de début</label>
                    <input type="number" name="diplomes[${diplomeCount}][annee_debut]" min="1900" max="2099" required>
                </div>
                <div class="form-group">
                    <label>Année de fin</label>
                    <input type="number" name="diplomes[${diplomeCount}][annee_fin]" min="1900" max="2099">
                </div>
                <div class="form-group">
                    <label>Mention</label>
                    <select name="diplomes[${diplomeCount}][mention_id]">
                        <option value="">Sélectionnez une mention</option>
                        <?php foreach ($mentions as $mention): ?>
                            <option value="<?php echo $mention['id']; ?>"><?php echo $mention['libelle']; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>École/Université</label>
                    <input type="text" name="diplomes[${diplomeCount}][ecole]" required>
                </div>
                <button type="button" class="btn-remove" onclick="this.parentNode.remove()">Supprimer</button>
            `;
            container.appendChild(newForm);
            diplomeCount++;
        }
    </script>
</body>
</html>