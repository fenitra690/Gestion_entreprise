<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Sélection du Profil - Système de Gestion</title>
  <link rel="shortcut icon" type="image/png" href="./assets/entreprisemini.png" />
  <link rel="stylesheet" href="./assets/css/neoflux.min.css" />
</head>

<body>
  <!--  Body Wrapper -->
  <div class="page-wrapper" id="main-wrapper" data-layout="vertical" data-navbarbg="skin6" data-sidebartype="full"
    data-sidebar-position="fixed" data-header-position="fixed">
    <div
      class="position-relative overflow-hidden text-bg-light min-vh-100 d-flex align-items-center justify-content-center">
      <div class="d-flex align-items-center justify-content-center w-100">
        <div class="row justify-content-center w-100">
          <div class="col-md-8 col-lg-6 col-xxl-3">
            <div class="card mb-0">
              <div class="card-body">
                <a href="./index.html" class="text-nowrap logo-img text-center d-block py-3 w-100">
                  <img class="logoimd" src="./assets/img/logo.png" alt="">
                </a>
                <p class="text-center">Sélectionnez votre profil</p>
                <form id="profileForm" action="/login" method="GET">
                  <div class="mb-4">
                    <label for="type_utilisateur" class="form-label">Type de profil</label>
                    <select class="form-select" id="type_utilisateur" name="type_utilisateur" required>
                      <option value="">Sélectionnez votre profil</option>
                      <option value="1">Directeur des ressources humaines</option>
                      <option value="2">Recruteur</option>
                      <option value="3">Evaluateur</option>
                      <option value="4">Candidat</option>
                    </select>
                  </div>
                  <button type="submit" class="btn btn-primary w-100 py-8 fs-4 mb-4 rounded-2">Continuer</button>
                </form>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!-- <script src="./assets/libs/jquery/dist/jquery.min.js"></script> -->
  <!-- <script src="./assets/libs/bootstrap/dist/js/bootstrap.bundle.min.js"></script> -->
</body>

</html>