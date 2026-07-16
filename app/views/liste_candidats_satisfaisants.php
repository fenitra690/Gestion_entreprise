<!doctype html>
<html lang="fr">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>Candidats Satisfaisants</title>
    <link rel="stylesheet" href="../../assets/css/style_home.css">

    <style>
    .container {
        display: flex;
        flex-direction: column;
        gap: 25px;
    }

    .container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 20px;
    }

    .candidat-card {
        border: 1px solid #ddd;
        border-radius: 8px;
        padding: 20px;
        margin-bottom: 15px;
        background: white;
    }

    .candidat-header {
        display: flex;
        justify-content: between;
        align-items: center;
        margin-bottom: 15px;
    }

    .candidat-name {
        font-size: 18px;
        font-weight: bold;
        color: #333;
    }

    .status-badge {
        padding: 5px 10px;
        border-radius: 12px;
        font-size: 12px;
        font-weight: bold;
    }

    .status-satisfait {
        background: #d4edda;
        color: #155724;
    }

    .candidat-details {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 15px;
    }

    .detail-item {
        margin-bottom: 8px;
    }

    .detail-label {
        font-weight: bold;
        color: #666;
        font-size: 14px;
    }

    .btn-action {
        padding: 8px 15px;
        border: none;
        border-radius: 4px;
        cursor: pointer;
        margin-right: 10px;
    }

    .btn-contact {
        background: #007bff;
        color: white;
    }

    .btn-test {
        background: #28a745;
        color: white;
    }
    </style>
</head>

<body>
    <div class="container">
        <h1>Candidats Satisfaisant le Profil</h1>
        <p>Poste ID: <?php echo $poste_id; ?></p>

        <?php if (empty($candidats)): ?>
        <p>Aucun candidat ne satisfait actuellement les exigences du profil.</p>
        <?php else: ?>
        <p><?php echo count($candidats); ?> candidat(s) satisfont les critères requis.</p>

        <?php foreach ($candidats as $candidat): ?>
        <div class="candidat-card">
            <div class="candidat-header">
                <div class="candidat-name">
                    <?php echo htmlspecialchars($candidat['prenom'] . ' ' . $candidat['nom']); ?>
                </div>
                <span class="status-badge status-satisfait">Profil Satisfait</span>
            </div>

            <div class="candidat-details">
                <div class="detail-item">
                    <span class="detail-label">Email:</span>
                    <?php echo htmlspecialchars($candidat['email']); ?>
                </div>

                <?php if (!empty($candidat['details'])): ?>
                <div class="detail-item">
                    <span class="detail-label">Détails de vérification:</span>
                    <ul>
                        <?php foreach ($candidat['details'] as $detail): ?>
                        <li><?php echo htmlspecialchars($detail); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <?php endif; ?>
            </div>

            <div style="margin-top: 15px;">
                <button class="btn-action btn-contact">Contacter</button>
                <button class="btn-action btn-test">Programmer Test</button>
            </div>
        </div>
        <?php endforeach; ?>
        <?php endif; ?>
    </div>
</body>

</html>