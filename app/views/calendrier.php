<?php ob_start(); ?>
<link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/main.min.css" rel="stylesheet">
<link rel="stylesheet" href="/assets/css/calendrier.css">

<div class=" mb-4">
        <h2 class="card-title mb-3" style="text-align:center; color:#2c3e50;">
            📅 Planning des entretiens
        </h2>
        <div id="calendar"></div>
</div>

<script>
    const entretiens = <?php echo json_encode($entretiens); ?>;
</script>

<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.js"></script>
<script src="/assets/js/calendrier.js"></script>

<?php
$content = ob_get_clean();
include __DIR__ . '/layout.php';
?>