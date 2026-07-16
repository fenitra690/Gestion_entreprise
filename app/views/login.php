<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Connexion - Système de Gestion</title>
  <link rel="shortcut icon" type="image/png" href="./assets/entreprisemini.png" />
  <link rel="stylesheet" href="./assets/css/styles.min.css" />
  <link rel="stylesheet" href="./assets/css/login-premium.css" />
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
                <p class="text-center">Connectez-vous à votre compte</p>
                
                <?php 
                $type_utilisateur = isset($_GET['type_utilisateur']) ? intval($_GET['type_utilisateur']) : 0;
                $libelle_profil = "";
                
                switch($type_utilisateur) {
                    case 1: $libelle_profil = "Directeur RH"; break;
                    case 2: $libelle_profil = "Recruteur"; break;
                    case 3: $libelle_profil = "Evaluateur"; break;
                    case 4: $libelle_profil = "Candidat"; break;
                    default: 
                        // Rediriger vers la sélection de profil si aucun type n'est spécifié
                        header('Location: /profile-selection');
                        exit;
                }
                ?>
                
                <div class="alert alert-info mb-4">
                  <strong>Profil sélectionné:</strong> <?php echo $libelle_profil; ?>
                </div>
                
                <form id="loginForm">
                  <input type="hidden" name="type_utilisateur" value="<?php echo $type_utilisateur; ?>">
                  <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control" id="email" name="email" aria-describedby="emailHelp" required>
                  </div>
                  <div class="mb-4">
                    <label for="password" class="form-label">Mot de passe</label>
                    <input type="password" class="form-control" id="password" name="password" required>
                  </div>
                  <div class="d-flex align-items-center justify-content-between mb-4">
                    <div class="form-check">
                      <input class="form-check-input primary" type="checkbox" id="remember" name="remember">
                      <label class="form-check-label text-dark" for="remember">
                        Se souvenir de moi
                      </label>
                    </div>
                    <a class="text-primary fw-bold" href="#">Mot de passe oublié ?</a>
                  </div>
                  <button type="submit" class="btn btn-primary w-100 py-8 fs-4 mb-4 rounded-2">Se connecter</button>
                  <div class="d-flex align-items-center justify-content-center">
                    <p class="fs-4 mb-0 fw-bold">Vous n'avez pas de compte?</p>
                    <a class="text-primary fw-bold ms-2" href="/register">Créer un compte</a>
                  </div>
                </form>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  
  <script src="./assets/libs/jquery/dist/jquery.min.js"></script>
  <script src="./assets/libs/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
  
  <script>
  $(document).ready(function() {
    $('#loginForm').on('submit', function(e) {
      e.preventDefault();
      
      const formData = $(this).serialize();
      
      $.ajax({
        url: '/login',
        type: 'POST',
        data: formData,
        dataType: 'json',
        success: function(response) {
          if (response.success) {
            if (response.redirect) {
              window.location.href = response.redirect;
            } else {
              window.location.reload();
            }
          } else {
            alert('Erreur: ' + response.message);
          }
        },
        error: function(xhr, status, error) {
          alert('Une erreur s\'est produite lors de la connexion.');
        }
      });
    });
  });
  </script>
</body>

</html>