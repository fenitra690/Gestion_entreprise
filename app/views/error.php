<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>Erreur - Gestion Entreprise</title>
    <link rel="stylesheet" href="/assets/css/style_home.css" />
    <style>
        .error-container {
            max-width: 600px;
            margin: 50px auto;
            padding: 20px;
            background-color: #f8d7da;
            border: 1px solid #f5c6cb;
            border-radius: 5px;
            color: #721c24;
        }
        .error-title {
            font-size: 24px;
            margin-bottom: 15px;
        }
        .error-message {
            font-size: 16px;
            margin-bottom: 15px;
        }
        .error-details {
            background-color: #f1f1f1;
            padding: 10px;
            border-radius: 3px;
            font-family: monospace;
            font-size: 12px;
            margin-top: 15px;
        }
    </style>
</head>
<body>
<header>
    <div class="logo">
        <svg viewBox="0 0 16 16" fill="currentColor" aria-hidden="true"><path d="M8 0C3.58 0 0 3.58 0 8c0 3.54 2.29 6.53 5.47 7.59.4.07.55-.17.55-.38 0-.19-.01-.82-.01-1.49-2.01.37-2.53-.49-2.69-.94-.09-.23-.48-.94-.82-1.13-.28-.15-.68-.52-.01-.53.63-.01 1.08.58 1.23.82.72 1.21 1.87.87 2.33.66.07-.52.28-.87.51-1.07-1.78-.2-3.64-.89-3.64-3.95 0-.87.31-1.59.82-2.15-.08-.2-.36-1.02.08-2.12 0 0 .67-.21 2.2.82.64-.18 1.32-.27 2-.27s1.36.09 2 .27c1.53-1.04 2.2-.82 2.2-.82.44 1.1.16 1.92.08 2.12.51.56.82 1.28.82 2.15 0 3.07-1.87 3.75-3.65 3.95.29.25.54.73.54 1.48 0 1.07-.01 1.93-.01 2.19 0 .21.15.46.55.38C13.71 14.53 16 11.54 16 8c0-4.42-3.58-8-8-8z"/></svg>
        <strong>GitHub-like</strong>
    </div>
    <nav>
        <a href="/" class="small-link">Accueil</a>
        <a href="/recrutement" class="small-link">Recrutement</a>
        <a href="/profil" class="small-link">Profils</a>
        <a href="/employes" class="small-link">Employés</a>
    </nav>
    <button id="theme-toggle" class="btn">🌙</button>
</header>

<main class="container">
    <div class="error-container">
        <h1 class="error-title">🚨 Erreur</h1>
        <p class="error-message">
            Une erreur s'est produite lors du traitement de votre demande.
        </p>

        <?php if (isset($message)): ?>
            <p><strong>Message d'erreur :</strong> <?php echo htmlspecialchars($message); ?></p>
        <?php endif; ?>

        <?php if (isset($code)): ?>
            <p><strong>Code d'erreur :</strong> <?php echo htmlspecialchars($code); ?></p>
        <?php endif; ?>

        <div style="margin-top: 20px;">
            <a href="/" class="btn btn-primary">Retour à l'accueil</a>
            <a href="javascript:history.back()" class="btn btn-primary">Page précédente</a>
        </div>

        <?php if (isset($trace) && getenv('APP_ENV') === 'development'): ?>
            <details class="error-details">
                <summary>Stack Trace (Mode développement)</summary>
                <pre><?php echo htmlspecialchars($trace); ?></pre>
            </details>
        <?php endif; ?>
    </div>
</main>

<script src="/assets/js/js_home.js"></script>
</body>
</html>
