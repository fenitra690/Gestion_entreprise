<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>Historique des Postes</title>
<link rel="stylesheet" href="/assets/css/style_home.css" />
</head>
<body>
<header>
    <div class="logo">
        <svg viewBox="0 0 16 16" fill="currentColor" aria-hidden="true"><path d="M8 0C3.58 0 0 3.58 0 8c0 3.54 2.29 6.53 5.47 7.59.4.07.55-.17.55-.38 0-.19-.01-.82-.01-1.49-2.01.37-2.53-.49-2.69-.94-.09-.23-.48-.94-.82-1.13-.28-.15-.68-.52-.01-.53.63-.01 1.08.58 1.23.82.72 1.21 1.87.87 2.33.66.07-.52.28-.87.51-1.07-1.78-.2-3.64-.89-3.64-3.95 0-.87.31-1.59.82-2.15-.08-.2-.36-1.02.08-2.12 0 0 .67-.21 2.2.82.64-.18 1.32-.27 2-.27s1.36.09 2 .27c1.53-1.04 2.2-.82 2.2-.82.44 1.1.16 1.92.08 2.12.51.56.82 1.28.82 2.15 0 3.07-1.87 3.75-3.65 3.95.29.25.54.73.54 1.48 0 1.07-.01 1.93-.01 2.19 0 .21.15.46.55.38C13.71 14.53 16 11.54 16 8c0-4.42-3.58-8-8-8z"/></svg>
        <strong>GitHub-like</strong>
    </div>
    <nav>
        <a href="#" class="small-link">Features</a>
    </nav>
    <button id="theme-toggle" class="btn">🌙</button>
</header>

<main class="container">
    <div class="grid">
        <div class="hero">
            <h1>
                <svg viewBox="0 0 16 16" fill="currentColor" aria-hidden="true" style="width: 24px; height: 24px; margin-right: 8px;"><path d="M8 3.5a.5.5 0 0 0-1 0V9a.5.5 0 0 0 .252.434l3.5 2a.5.5 0 0 0 .496-.868L8 8.71V3.5z"/><path d="M8 16A8 8 0 1 0 8 0a8 8 0 0 0 0 16zm7-8A7 7 0 1 1 1 8a7 7 0 0 1 14 0z"/></svg>
                Historique des Besoins de Recrutement
            </h1>
            <p>Consultez l'historique des modifications des postes avec les détails des changements et validations.</p>
        </div>
        <aside>
            <div class="card">
                <h3>Navigation</h3>
                <a href="/recrutement" class="btn btn-primary">Retour à la liste</a>
                <a href="/recrutement/form" class="btn btn-primary">Créer un poste</a>
            </div>
            <div class="card" style="margin-top: 16px;">
                <h3>Statistiques</h3>
                <p>Total d'entrées: <?php echo count($history); ?></p>
            </div>
        </aside>
    </div>
    <div class="card" style="margin-top: 20px;">
        <h3 style="margin-bottom: 16px;">
            <svg viewBox="0 0 16 16" fill="currentColor" aria-hidden="true" style="width: 18px; height: 18px; margin-right: 8px;"><path d="M2.5 3.5a.5.5 0 0 1 0-1h11a.5.5 0 0 1 0 1h-11zm2-2a.5.5 0 0 1 0-1h7a.5.5 0 0 1 0 1h-7zM0 13a1.5 1.5 0 0 0 1.5 1.5h13A1.5 1.5 0 0 0 16 13V6a1.5 1.5 0 0 0-1.5-1.5h-13A1.5 1.5 0 0 0 0 6v7zm1.5.5A.5.5 0 0 1 1 13V6a.5.5 0 0 1 .5-.5h13a.5.5 0 0 1 .5.5v7a.5.5 0 0 1-.5.5h-13z"/></svg>
            Détails des Changements
        </h3>
        <?php if (empty($history)): ?>
            <div style="text-align: center; padding: 40px; color: #666;">
                <svg viewBox="0 0 16 16" fill="currentColor" aria-hidden="true" style="width: 20px; height: 20px; margin-bottom: 16px; opacity: 0.5;"><path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z"/><path d="M5 6.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0zm1.138-1.496a.75.75 0 1 0-.976-1.138l-2.5 2.5a.75.75 0 0 0 1.138.976l2.338-2.338zm-4.813 0a.75.75 0 1 0 .976-1.138l-2.5 2.5A.75.75 0 0 0 1.476 9.096l2.338-2.338zM7.5 9.5a.75.75 0 0 1 .5.75v.5a.75.75 0 0 1-1.5 0v-.5a.75.75 0 0 1 .5-.75z"/></svg>
                <p style="margin: 0;">Aucun historique disponible pour le moment.</p>
                <p style="margin: 8px 0 0 0; font-size: 14px; color: #999;">Les modifications des postes apparaîtront ici.</p>
            </div>
        <?php else: ?>
            <?php foreach ($history as $entry): ?>
                <div class="card" style="margin-bottom: 16px;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px;">
                        <h4 style="margin: 0; color: #24292e;">
                            <svg viewBox="0 0 16 16" fill="currentColor" aria-hidden="true" style="width: 16px; height: 16px; margin-right: 6px;"><path d="M8 9.05a2.5 2.5 0 1 0 0-5 2.5 2.5 0 0 0 0 5z"/><path d="M2 2a2 2 0 0 0-2 2v8a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V4a2 2 0 0 0-2-2H2zm10.5 5a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5h-1a.5.5 0 0 1-.5-.5v-1zM3.5 11a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5h-1a.5.5 0 0 1-.5-.5v-1zm6.5 0a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5h-1a.5.5 0 0 1-.5-.5v-1z"/></svg>
                            Poste #<?php echo htmlspecialchars($entry['poste_id']); ?>
                        </h4>
                        <div style="display: flex; gap: 8px; align-items: center;">
                            <?php
                            $status = htmlspecialchars($entry['statut_poste_id']);
                            $badgeClass = 'btn-secondary';
                            if (strpos($status, 'Validé') !== false) $badgeClass = 'btn-success';
                            elseif (strpos($status, 'Rejeté') !== false) $badgeClass = 'btn-danger';
                            elseif (strpos($status, 'En attente') !== false) $badgeClass = 'btn-warning';
                            ?>
                            <span class="btn <?php echo $badgeClass; ?>" style="font-size: 12px; padding: 2px 8px;"><?php echo $status; ?></span>
                            <span style="font-size: 12px; color: #57606a;">
                                <svg viewBox="0 0 16 16" fill="currentColor" aria-hidden="true" style="width: 12px; height: 12px; margin-right: 4px;"><path d="M8 3.5a.5.5 0 0 0-1 0V9a.5.5 0 0 0 .252.434l3.5 2a.5.5 0 0 0 .496-.868L8 8.71V3.5z"/><path d="M8 16A8 8 0 1 0 8 0a8 8 0 0 0 0 16zm7-8A7 7 0 1 1 1 8a7 7 0 0 1 14 0z"/></svg>
                                <?php echo date('d/m/Y H:i', strtotime($entry['date_changement'])); ?>
                            </span>
                            <a href="/recrutement/form/<?php echo htmlspecialchars($entry['poste_id']); ?>" class="btn btn-primary" style="font-size: 12px; padding: 2px 8px; margin-left: 8px;">Éditer</a>
                        </div>
                    </div>
                    <div style="margin-bottom: 8px;">
                        <span style="font-size: 12px; color: #57606a;">
                            <svg viewBox="0 0 16 16" fill="currentColor" aria-hidden="true" style="width: 12px; height: 12px; margin-right: 4px;"><path d="M11 6a3 3 0 1 1-6 0 3 3 0 0 1 6 0z"/><path d="M0 8a8 8 0 1 1 16 0A8 8 0 0 1 0 8zm8-7a7 7 0 1 0 0 14A7 7 0 0 0 8 1z"/></svg>
                            Modifié par: <?php echo htmlspecialchars($entry['utilisateur_id']); ?>
                        </span>
                    </div>
                    <div style="background-color: #f6f8fa; padding: 12px; border-radius: 6px; border-left: 4px solid #0969da;">
                        <strong style="color: #0969da; font-size: 14px;">Commentaire:</strong>
                        <p style="margin: 4px 0 0 0; color: #24292e;"><?php echo htmlspecialchars($entry['commentaire'] ?: 'Aucun commentaire'); ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
</main>

<script src="/assets/js/js_home.js"></script>
</body>
</html>
