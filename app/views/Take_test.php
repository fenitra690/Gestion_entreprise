<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Test QCM - Système de Gestion</title>
    <link rel="shortcut icon" type="image/png" href="../assets/images/logos/favicon.png" />
    <link rel="stylesheet" href="../assets/css/neoflux.min.css" />
    <style>
       /* ========================================
   CONSENT FORM - GOAT EDITION
   Formulaire fluide, animé, pro, dark mode
   ======================================== */

.form-container {
    max-width: 50rem;
    margin: 3.125rem auto;
    padding: 1.25rem;
    width: 100%;
}

.form-section {
    background: var(--color-surface);
    border: 1px solid var(--color-border);
    border-radius: var(--radius-xl);
    padding: 1.5rem;
    margin-bottom: 1.5rem;
    box-shadow: var(--shadow-sm);
    transition: all 0.4s ease;
}

.form-section:hover {
    box-shadow: var(--shadow-lg);
    border-color: var(--primary-light);
    transform: translateY(-4px);
}

.form-title {
    font-size: 1.125rem;
    font-weight: 700;
    margin-bottom: 0.75rem;
    color: var(--primary-dark);
    letter-spacing: -0.02em;
    position: relative;
    padding-bottom: 0.5rem;
}

.form-title::after {
    content: '';
    position: absolute;
    bottom: 0; left: 0;
    width: 3rem;
    height: 2px;
    background: var(--primary);
    border-radius: 1px;
}

.form-group {
    margin-bottom: 1.25rem;
}

label {
    display: block;
    margin-bottom: 0.375rem;
    font-weight: 600;
    color: var(--color-muted);
    font-size: 0.875rem;
    text-transform: uppercase;
    letter-spacing: 0.05em;
}

.form-check {
    margin-bottom: 0.625rem;
    display: flex;
    align-items: center;
    gap: 0.625rem;
}

.form-check-input {
    width: 1.25rem;
    height: 1.25rem;
    border: 2px solid var(--color-border);
    border-radius: 0.25rem;
    cursor: pointer;
    transition: all 0.3s ease;
}

.form-check-input:checked {
    background: var(--primary);
    border-color: var(--primary);
    box-shadow: 0 0 0 3px var(--primary-light);
}

.form-check-label {
    font-size: 0.9375rem;
    color: var(--color-text);
    cursor: pointer;
    font-weight: 500;
}

/* Bouton soumission */
.btn-submit {
    background: linear-gradient(135deg, var(--primary), var(--primary-dark));
    color: white;
    padding: 0.9375rem 1.875rem;
    border: none;
    border-radius: var(--radius-lg);
    font-size: 1rem;
    font-weight: 600;
    cursor: pointer;
    width: 100%;
    transition: all 0.4s ease;
    box-shadow: var(--shadow-md);
    position: relative;
    overflow: hidden;
}

.btn-submit::before {
    content: '';
    position: absolute;
    top: 0; left: -100%;
    width: 100%; height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
    transition: left 0.6s;
}

.btn-submit:hover {
    background: linear-gradient(135deg, var(--primary-dark), #047857);
    transform: translateY(-3px);
    box-shadow: var(--shadow-xl), 0 0 20px rgba(16, 185, 129, 0.3);
}

.btn-submit:hover::before {
    left: 100%;
}

/* Dark mode */
body.dark-theme .form-section {
    background: var(--color-surface-dark);
    border-color: var(--color-border-dark);
}

body.dark-theme .form-check-input {
    background: var(--color-bg-dark);
    border-color: var(--color-border-dark);
}

body.dark-theme .form-check-label {
    color: var(--color-text-dark);
}

/* Responsive */
@media (max-width: 768px) {
    .form-container { padding: 1rem; }
    .form-section { padding: 1.25rem; }
    .btn-submit { font-size: 0.9375rem; }
}
    </style>
</head>
<body>
    <!-- Body Wrapper -->
    <div class="page-wrapper" id="main-wrapper" data-layout="vertical" data-navbarbg="skin6" data-sidebartype="full"
        data-sidebar-position="fixed" data-header-position="fixed">

        <!-- App Topstrip -->
        <div class="app-topstrip bg-dark py-6 px-3 w-100 d-lg-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center justify-content-center gap-5 mb-2 mb-lg-0">
                <a class="d-flex justify-content-center" href="#">
                    <img src="../assets/images/logos/logo-wrappxel.svg" alt="" width="150">
                </a>
            </div>
            <div class="d-lg-flex align-items-center gap-2">
                <h3 class="text-white mb-2 mb-lg-0 fs-5 text-center">Test QCM</h3>
            </div>
        </div>

        <!-- Sidebar Start -->
        <aside class="left-sidebar">
            <div>
                <div class="brand-logo d-flex align-items-center justify-content-between">
                    <a href="./index.html" class="text-nowrap logo-img">
                        <img class="logoimg" src="../assets/img/logo.png" alt="" />
                    </a>
                    <div class="close-btn d-xl-none d-block sidebartoggler cursor-pointer" id="sidebarCollapse">
                        <i class="ti ti-x fs-6"></i>
                    </div>
                </div>

                <!-- Sidebar navigation -->
                <nav class="sidebar-nav scroll-sidebar" data-simplebar="">
                    <ul id="sidebarnav">
                        <li class="nav-small-cap">
                            <iconify-icon icon="solar:menu-dots-linear" class="nav-small-cap-icon fs-4"></iconify-icon>
                            <span class="hide-menu">Tableau de Bord</span>
                        </li>
                        <li class="sidebar-item">
                            <a class="sidebar-link" href="/candidate/dashboard" aria-expanded="false">
                                <i class="ti ti-atom"></i>
                                <span class="hide-menu">Dashboard</span>
                            </a>
                        </li>

                        <li class="nav-small-cap">
                            <iconify-icon icon="solar:menu-dots-linear" class="nav-small-cap-icon fs-4"></iconify-icon>
                            <span class="hide-menu">Actions</span>
                        </li>
                        <li class="sidebar-item">
                            <a class="sidebar-link" href="/candidate/annonces" aria-expanded="false">
                                <i class="ti ti-news"></i>
                                <span class="hide-menu">Annonces</span>
                            </a>
                        </li>



                        <li class="nav-small-cap">
                            <iconify-icon icon="solar:menu-dots-linear" class="nav-small-cap-icon fs-4"></iconify-icon>
                            <span class="hide-menu">Compte</span>
                        </li>
                        <li class="sidebar-item">
                            <a class="sidebar-link" href="/logout" aria-expanded="false">
                                <i class="ti ti-logout"></i>
                                <span class="hide-menu">Déconnexion</span>
                            </a>
                        </li>
                    </ul>
                </nav>
                <!-- End Sidebar navigation -->
            </div>
        </aside>
        <!-- Sidebar End -->

        <!-- Main wrapper -->
        <div class="body-wrapper">
            <!-- Header Start -->
            <header class="app-header">
                <nav class="navbar navbar-expand-lg navbar-light">
                    <ul class="navbar-nav">
                        <li class="nav-item d-block d-xl-none">
                            <a class="nav-link sidebartoggler" id="headerCollapse" href="javascript:void(0)">
                                <i class="ti ti-menu-2"></i>
                            </a>
                        </li>
                    </ul>
                    <div class="navbar-collapse justify-content-end px-0" id="navbarNav">
                        <ul class="navbar-nav flex-row ms-auto align-items-center justify-content-end">
                            <li class="nav-item dropdown">
                                <a class="nav-link" href="javascript:void(0)" id="drop2" data-bs-toggle="dropdown"
                                    aria-expanded="false">
                                    <img src="../assets/images/profile/user-1.jpg" alt="" width="35" height="35"
                                        class="rounded-circle">
                                </a>
                                <div class="dropdown-menu dropdown-menu-end dropdown-menu-animate-up"
                                    aria-labelledby="drop2">
                                    <div class="message-body">
                                        <a href="javascript:void(0)"
                                            class="d-flex align-items-center gap-2 dropdown-item">
                                            <i class="ti ti-user fs-6"></i>
                                            <p class="mb-0 fs-3">Mon Profil</p>
                                        </a>
                                        <a href="/logout"
                                            class="btn btn-outline-primary mx-3 mt-2 d-block">Déconnexion</a>
                                    </div>
                                </div>
                            </li>
                        </ul>
                    </div>
                </nav>
            </header>
            <!-- Header End -->
<div class="body-wrapper-inner">
    <div class="container-fluid">
        <div class="form-container">
            <h1 class="form-title"><?php echo htmlspecialchars($test_selected['titre']); ?></h1>
            
            <form id="quiz-form" method="post" action="/take_test/submit" class="form-section">
                <input type="hidden" name="test_id" value="<?php echo $test_selected['id']; ?>">
                <input type="hidden" name="candidature_id" value="<?php echo $candidature_id; ?>">

                <?php foreach ($questions as $index => $q): ?>
                    <div class="form-group question-block" id="question-<?php echo $index; ?>" style="display: none;">
                        <h5 class="form-title"><?php echo htmlspecialchars($q['enonce']); ?></h5>
                        <?php
                            $answers = explode('|', $q['reponses_possibles']);
                            foreach ($answers as $ans):
                                $ans = trim($ans);
                                if (preg_match('/^([A-Z])\)\s*(.+)$/', $ans, $match)) {
                                    $letter = $match[1];
                                    $answer_text = $match[2];
                                } else {
                                    $letter = $ans;
                                    $answer_text = $ans;
                                }
                        ?>
                            <div class="form-check">
                                <input class="form-check-input"
                                       type="radio"
                                       name="reponse_<?php echo $q['id']; ?>"
                                       value="<?php echo htmlspecialchars($letter); ?>">
                                <label class="form-check-label">
                                    <strong><?php echo htmlspecialchars($letter); ?>)</strong> 
                                    <?php echo htmlspecialchars($answer_text); ?>
                                </label>
                            </div>
                        <?php endforeach; ?>

                        <div class="text-center mt-3">
                            <button type="button" class="btn btn-primary next-btn">Next</button>
                        </div>
                    </div>
                <?php endforeach; ?>

                <div class="text-center mt-3" id="submit-section" style="display:none;">
                    <button type="submit" class="btn btn-success">Valider mes réponses</button>
                </div>
            </form>

            <div class="text-center mt-4">
                <h4>Temps restant : <span id="timer"></span></h4>
            </div>
        </div>
    </div>
</div>

<script>
    // CONFIG: time per question (in seconds)
    let timePerQuestion = 10; // par second 
    
    let currentQuestion = 0;
    let totalQuestions = document.querySelectorAll(".question-block").length;
    let timerInterval;

    function showQuestion(index) {
        // Hide all
        document.querySelectorAll(".question-block").forEach(q => q.style.display = "none");
        
        if (index < totalQuestions) {
            document.getElementById("question-" + index).style.display = "block";
            startTimer();
        } else {
            // No more questions -> show submit
            document.getElementById("submit-section").style.display = "block";
            document.getElementById("timer").textContent = "Terminé ✅";
        }
    }

    function startTimer() {
        let timeLeft = timePerQuestion;
        document.getElementById("timer").textContent = timeLeft + "s";

        clearInterval(timerInterval);
        timerInterval = setInterval(() => {
            timeLeft--;
            document.getElementById("timer").textContent = timeLeft + "s";

            if (timeLeft <= 0) {
                clearInterval(timerInterval);
                nextQuestion();
            }
        }, 1000);
    }

    function nextQuestion() {
        clearInterval(timerInterval);
        currentQuestion++;
        showQuestion(currentQuestion);
    }

    // Attach next button listeners
    document.querySelectorAll(".next-btn").forEach(btn => {
        btn.addEventListener("click", nextQuestion);
    });

    // Start with first question
    showQuestion(currentQuestion);
</script>

            <!-- Footer Start -->
            <footer class="footer">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-md-6 text-center text-md-start">
                            <p class="mb-0">© 2025 Système de Gestion</p>
                        </div>
                        <div class="col-md-6 text-center text-md-end">
                            <p class="mb-0">Conçu par <a href="https://wrappixel.com" target="_blank" class="text-primary">WrapPixel</a></p>
                        </div>
                    </div>
                </div>
            </footer>
            <!-- Footer End -->
        </div>
        <!-- Main wrapper End -->
    </div>
    <!-- Body Wrapper End -->

    <script src="../assets/libs/jquery/dist/jquery.min.js"></script>
    <script src="../assets/libs/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/js/sidebarmenu.js"></script>
    <script src="../assets/js/app.min.js"></script>
    <script src="../assets/libs/apexcharts/dist/apexcharts.min.js"></script>
    <script src="../assets/libs/simplebar/dist/simplebar.js"></script>
    <script src="../assets/js/dashboard.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/iconify-icon@1.0.8/dist/iconify-icon.min.js"></script>
</body>
</html>