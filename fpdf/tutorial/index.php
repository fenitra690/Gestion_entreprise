<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des fichiers et dossiers</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1 class="mb-4">Contenu du répertoire</h1>
        <ul class="list-group">
            <?php
            // Ouvrir le répertoire courant
            if ($handle = opendir('.')) {
                // Lire chaque entrée du répertoire
                while (false !== ($entry = readdir($handle))) {
                    // Ignorer les entrées spéciales . et ..
                    if ($entry != "." && $entry != "..") {
                        // Vérifier si c'est un dossier ou un fichier
                        if (is_dir($entry)) {
                            echo '<li class="list-group-item"><span class="badge bg-primary me-2">Dossier</span><a href="' . $entry . '" class="text-decoration-none">' . $entry . '</a></li>';
                        } else {
                            echo '<li class="list-group-item"><span class="badge bg-success me-2">Fichier</span><a href="' . $entry . '" class="text-decoration-none">' . $entry . '</a></li>';
                        }
                    }
                }
                closedir($handle);
            }
            ?>
        </ul>
    </div>
    <!-- Bootstrap 5 JS (optionnel, si vous avez besoin des fonctionnalités JS de Bootstrap) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>