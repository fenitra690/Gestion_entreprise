<?php ob_start(); ?>
<div class="container my-5 text-center">
    <!-- Résultat -->
    <div id="result" class="mt-5" style="display: none;">
        <i id="result-icon" style="font-size: 4rem;"></i>
        <p id="result-message" class="mt-3 fw-bold"></p>
    </div>

    <!-- Message initial + Spinner -->
    <div id="loading" class="d-flex flex-column justify-content-center align-items-center" style="height: 200px;">
        <div class="spinner-border text-primary" role="status" style="width: 4rem; height: 4rem;">
            <span class="visually-hidden">Chargement...</span>
        </div>
        <p class="mt-3 fw-bold">Veuillez patienter, nous envoyons les emails aux candidats…</p>
    </div>
</div>

<script>
    const testId = <?= json_encode($testId) ?>;
    const loadingDiv = document.getElementById("loading");
    const resultDiv = document.getElementById("result");
    const icon = document.getElementById("result-icon");
    const message = document.getElementById("result-message");

    fetch('/validateQCM', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ testId })
    })
        .then(response => response.json())
        .then(data => {
            console.log("ok1");
            // Masquer le spinner et afficher le résultat
            loadingDiv.innerHTML = '';
            resultDiv.style.display = "block";

            if (data.success) {
                icon.classList.add("bi-check-circle", "text-success");
            } else {
                icon.classList.add("bi-x-circle", "text-danger");
            }

            message.textContent = data.message || "Traitement terminé.";
        })
        .catch(err => {
            loadingDiv.innerHTML = '';
            resultDiv.style.display = "block";
            icon.classList.add("bi-x-circle", "text-danger");
            message.textContent = "Erreur réseau : " + err.message;
        });
</script>

<?php
$content = ob_get_clean();
include __DIR__ . '/layout.php';
?>