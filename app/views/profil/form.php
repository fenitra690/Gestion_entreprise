<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo isset($profil) ? 'Éditer' : 'Créer'; ?> Profil - Système de Gestion</title>
    <link rel="shortcut icon" type="image/png" href="../../assets/images/logos/favicon.png" />
    <link rel="stylesheet" href="../../assets/css/noeflux.min.css" />
    <style>
        .form-section {
            margin-bottom: 20px;
            padding: 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
        .form-section h3 {
            margin-top: 0;
            color: #333;
        }
        .checkbox-group {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .competences-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 10px;
            margin-top: 10px;
        }
        .competence-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        .competence-item input[type="checkbox"] {
            margin: 0;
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
                    <img src="assets/images/logos/logo-wrappixel.svg" alt="" width="150">
                </a>
            </div>
            <div class="d-lg-flex align-items-center gap-2">
                <h3 class="text-white mb-2 mb-lg-0 fs-5 text-center"><?php echo isset($profil) ? 'Éditer' : 'Créer'; ?> un Profil</h3>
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
                                <span class="hide-menu">Candidatures Par Postes</span>

                            </a>
                        </li>
                        <li class="sidebar-item <?= $current_page == 'entretiens' ? 'active' : '' ?>">
                            <a class="sidebar-link" href="/admin/entretiens" aria-expanded="false">
                                <i class="ti ti-calendar"></i>
                                <span class="hide-menu">Entretiens</span>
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
                    <div class="row">
                        <div class="col-lg-8">
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="card-title"><?php echo isset($profil) ? 'Éditer' : 'Créer'; ?> un Profil</h5>
                                    <p><?php echo isset($profil) ? 'Modifiez les critères du profil.' : 'Définissez les critères pour ce profil de recrutement.'; ?></p>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="card-title">Navigation</h5>
                                    <a href="/profil" class="btn btn-primary">Retour à la liste</a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-body">
                                    <form method="post" action="/profil/save">
                                        <?php if (isset($profil)): ?>
                                            <input type="hidden" name="id" value="<?php echo $profil['id']; ?>">
                                        <?php endif; ?>

                                        <div class="form-section">
                                            <h3>Informations générales</h3>
                                            <div class="mb-3">
                                                <label for="poste_id" class="form-label">Poste associé:</label>
                                                <select id="poste_id" name="poste_id" class="form-select" required>
                                                    <option value="">Sélectionner un poste</option>
                                                    <?php foreach ($postes as $poste): ?>
                                                        <option value="<?php echo $poste['id']; ?>" <?php echo (isset($profil) && $profil['poste_id'] == $poste['id']) ? 'selected' : ''; ?>>
                                                            <?php echo htmlspecialchars($poste['titre']); ?>
                                                        </option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </div>
                                            <div class="mb-3">
                                                <label for="niveau_urgence_id" class="form-label">Niveau d'urgence:</label>
                                                <select id="niveau_urgence_id" name="niveau_urgence_id" class="form-select" required>
                                                    <option value="">Sélectionner un niveau</option>
                                                    <?php foreach ($niveauUrgences as $urgence): ?>
                                                        <option value="<?php echo $urgence['id']; ?>" <?php echo (isset($profil) && $profil['niveau_urgence_id'] == $urgence['id']) ? 'selected' : ''; ?>>
                                                            <?php echo htmlspecialchars($urgence['libelle']); ?>
                                                        </option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </div>
                                            <div class="mb-3">
                                                <label for="date_limite" class="form-label">Date limite:</label>
                                                <input id="date_limite" type="date" name="date_limite" class="form-control" value="<?php echo isset($profil) ? $profil['date_limite'] : ''; ?>" required />
                                            </div>
                                        </div>

                                        <div class="form-section">
                                            <h3>Critères d'expérience</h3>
                                            <div class="mb-3">
                                                <label for="annee_experience" class="form-label">Années d'expérience requises:</label>
                                                <input id="annee_experience" type="number" name="annee_experience" class="form-control" min="0" value="<?php echo isset($profil) ? $profil['annee_experience'] : ''; ?>" />
                                            </div>
                                            <div class="checkbox-group">
                                                <input id="annee_experience_obligatoire" type="checkbox" name="annee_experience_obligatoire" value="1"
                                                    <?php echo (isset($profil) && $profil['annee_experience_obligatoire']) ? 'checked' : ''; ?> />
                                                <label for="annee_experience_obligatoire">Expérience obligatoire</label>
                                            </div>
                                        </div>

                                        <div class="form-section">
                                            <h3>Critères d'âge</h3>
                                            <div class="mb-3">
                                                <label for="age_min" class="form-label">Âge minimum:</label>
                                                <input id="age_min" type="number" name="age_min" class="form-control" min="18" max="65" value="<?php echo isset($profil) ? $profil['age_min'] : ''; ?>" />
                                            </div>
                                            <div class="mb-3">
                                                <label for="age_max" class="form-label">Âge maximum:</label>
                                                <input id="age_max" type="number" name="age_max" class="form-control" min="18" max="65" value="<?php echo isset($profil) ? $profil['age_max'] : ''; ?>" />
                                            </div>
                                            <div class="checkbox-group">
                                                <input id="age_obligatoire" type="checkbox" name="age_obligatoire" value="1"
                                                    <?php echo (isset($profil) && $profil['age_obligatoire']) ? 'checked' : ''; ?> />
                                                <label for="age_obligatoire">Critère d'âge obligatoire</label>
                                            </div>
                                        </div>

                                        <div class="form-section">
                                            <h3>Critères de diplôme</h3>
                                            <div class="mb-3">
                                                <label for="type_diplome_id" class="form-label">Type de diplôme:</label>
                                                <select id="type_diplome_id" name="type_diplome_id" class="form-select">
                                                    <option value="">Aucun diplôme requis</option>
                                                    <?php foreach ($typesDiplomes as $diplome): ?>
                                                        <option value="<?php echo $diplome['id']; ?>" <?php echo (isset($profil) && $profil['type_diplome_id'] == $diplome['id']) ? 'selected' : ''; ?>>
                                                            <?php echo htmlspecialchars($diplome['libelle']); ?>
                                                        </option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </div>
                                            <div class="mb-3">
                                                <label for="filiere_id" class="form-label">Filière:</label>
                                                <select id="filiere_id" name="filiere_id" class="form-select">
                                                    <option value="">Toutes filières</option>
                                                    <?php foreach ($filieres as $filiere): ?>
                                                        <option value="<?php echo $filiere['id']; ?>" <?php echo (isset($profil) && $profil['filiere_id'] == $filiere['id']) ? 'selected' : ''; ?>>
                                                            <?php echo htmlspecialchars($filiere['libelle']); ?>
                                                        </option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </div>
                                            <div class="checkbox-group">
                                                <input id="diplome_obligatoire" type="checkbox" name="diplome_obligatoire" value="1"
                                                    <?php echo (isset($profil) && $profil['diplome_obligatoire']) ? 'checked' : ''; ?> />
                                                <label for="diplome_obligatoire">Diplôme obligatoire</label>
                                            </div>
                                        </div>

                                        <div class="form-section">
                                            <h3>Critères de genre</h3>
                                            <div class="mb-3">
                                                <label for="genre_id" class="form-label">Genre préféré:</label>
                                                <select id="genre_id" name="genre_id" class="form-select">
                                                    <option value="">Indifférent</option>
                                                    <?php foreach ($genres as $genre): ?>
                                                        <option value="<?php echo $genre['id']; ?>" <?php echo (isset($profil) && $profil['genre_id'] == $genre['id']) ? 'selected' : ''; ?>>
                                                            <?php echo htmlspecialchars($genre['libelle']); ?>
                                                        </option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </div>
                                            <div class="checkbox-group">
                                                <input id="genre_obligatoire" type="checkbox" name="genre_obligatoire" value="1"
                                                    <?php echo (isset($profil) && $profil['genre_obligatoire']) ? 'checked' : ''; ?> />
                                                <label for="genre_obligatoire">Critère de genre obligatoire</label>
                                            </div>
                                        </div>

                                        <div class="form-section">
                                            <h3>Compétences requises</h3>
                                            <div class="competences-grid">
                                                <?php foreach ($competences as $competence): ?>
                                                    <?php
                                                    $isSelected = false;
                                                    $isObligatoire = false;
                                                    if (isset($profilCompetences)) {
                                                        foreach ($profilCompetences as $pc) {
                                                            if ($pc['competence_id'] == $competence['id']) {
                                                                $isSelected = true;
                                                                $isObligatoire = $pc['est_obligatoire'];
                                                                break;
                                                            }
                                                        }
                                                    }
                                                    ?>
                                                    <div class="competence-item">
                                                        <input type="checkbox" id="competence_<?php echo $competence['id']; ?>"
                                                               name="competences[<?php echo $competence['id']; ?>][selected]" value="1"
                                                               <?php echo $isSelected ? 'checked' : ''; ?> />
                                                        <label for="competence_<?php echo $competence['id']; ?>">
                                                            <?php echo htmlspecialchars($competence['libelle']); ?>
                                                        </label>
                                                        <input type="checkbox" id="obligatoire_<?php echo $competence['id']; ?>"
                                                               name="competences[<?php echo $competence['id']; ?>][obligatoire]" value="1"
                                                               <?php echo $isObligatoire ? 'checked' : ''; ?> />
                                                        <label for="obligatoire_<?php echo $competence['id']; ?>" style="font-size: 0.8em;">Obligatoire</label>
                                                    </div>
                                                <?php endforeach; ?>
                                            </div>
                                        </div>

                                        <button type="submit" class="btn btn-primary">Sauvegarder le profil</button>
                                    </form>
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