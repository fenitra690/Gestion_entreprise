<?php
ob_start();
$date = $_GET['date'] ?? null;
?>
<div class="container py-5">
    <h1 class="mb-4 text-center">Entretiens du <?= htmlspecialchars($date) ?></h1>

    <?php if (empty($postes)): ?>
        <div class="alert alert-info text-center">
            Aucun entretien prévu.
        </div>
    <?php else: ?>
        <div class="row row-cols-1 row-cols-md-2 g-4">
            <?php foreach ($postes as $e): ?>
                <div class="col">
                    <div class="card h-100 shadow-sm">
                        <div class="card-body">
                            <h5 class="card-title"><?= htmlspecialchars($e['titre']) ?></h5>
                            <p class="card-text mb-1"><strong>Département :</strong> <?= htmlspecialchars($e['nom']) ?></p>
                            <p class="card-text mb-0"><strong>A partir de </strong> <?= htmlspecialchars($e['heure_entretien']) ?></p>
                            <a href="/entretien/candidats?poste_id=<?= $e['id'] ?>" class="btn btn-success mt-2">
                                Voir les candidats
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <div class="mt-4 text-center">
        <a href="/calendar" class="btn btn-primary">← Retour au calendrier</a>
    </div>
</div>

<?php
$content = ob_get_clean();
include __DIR__ . '/layout.php';
?>