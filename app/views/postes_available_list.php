<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Postes Disponibles</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-5">
    <h2 class="mb-4 text-center text-primary">Liste des Postes Disponibles</h2>
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Titre</th>
                <th>Description</th>
                <th>Département</th>
                <th>Salaire Min</th>
                <th>Salaire Max</th>
                <th>Date Création</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($postes as $poste): ?>
            <tr>
                <td><?= htmlspecialchars($poste['id']) ?></td>
                <td><?= htmlspecialchars($poste['titre']) ?></td>
                <td><?= htmlspecialchars($poste['description']) ?></td>
                <td><?= htmlspecialchars($poste['departement_id']) ?></td>
                <td><?= htmlspecialchars($poste['salaire_min']) ?></td>
                <td><?= htmlspecialchars($poste['salaire_max']) ?></td>
                <td><?= htmlspecialchars($poste['date_creation']) ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
</body>
</html>