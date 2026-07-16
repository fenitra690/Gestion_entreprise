<?php 
namespace app\controllers;

use Flight;
use app\models\CandidatModel;
use app\models\AdminModel;
use app\models\ProfilModel;
 
class CandidatController {
    protected $candidatModel;
    protected $adminModel;
    protected $profilModel;
 
    public function __construct() {
        $this->candidatModel = new CandidatModel(Flight::db());
        $this->adminModel = new AdminModel(Flight::db());
        $this->profilModel = new ProfilModel(Flight::db());
    }

    public function dashboard() {

        // Fetch dashboard data
        $annonces = $this->adminModel->getAllAnnonces();
        $tests = $this->adminModel->getAllTestsWithQuestions();
             $profils = $this->profilModel->getAllProfils();

        // Prepare stats
        $stats = [
            'total_annonces' => count($annonces),
            'total_tests' => count($tests)
        ];

        // Render the dashboard view
        Flight::render('candidat/dashboard', [
            'stats' => $stats,
            'annonces' => $annonces,
            'profils' => $profils
        ]);
    }

    public function showTest() {
        Flight::render('success_candidature');
    }

    public function showChoixInscription($poste_id) {

        session_start();
        $userId ;
        // Vérifier si l'utilisateur est connecté
        if (!isset($_SESSION['user_id'])) {
            // Flight::redirect('/login?redirect=/deposer-dossier/' . $poste_id);
            // return;
            $userId=19;
        } else {
            $userId =$_SESSION['user_id'];
        }

        // Vérifier si l'utilisateur est déjà candidat
        $candidatExists = $this->candidatModel->checkCandidatExists($userId);
        
        Flight::render('choix_inscription', [
            'poste_id' => $poste_id,
            'candidatExists' => $candidatExists
        ]);
    }

    public function showFormulaireCandidat($poste_id) {

        // session_start();

        // if (!isset($_SESSION['user_id'])) {
        //     Flight::redirect('/login');
        //     return;
        // }

        $proximites = $this->candidatModel->getProximites();
        $typesDiplomes = $this->candidatModel->getTypesDiplomes();
        $filieres = $this->candidatModel->getFilieres();
        $mentions = $this->candidatModel->getMentions();
        $competences = $this->candidatModel->getCompetences();

        Flight::render('formulaire_candidat', [
            'poste_id' => $poste_id,
            'proximites' => $proximites,
            'typesDiplomes' => $typesDiplomes,
            'filieres' => $filieres,
            'mentions' => $mentions,
            'competences' => $competences
        ]);
    }

    public function showFormulaireCandidature($poste_id) {

        session_start();

        if (!isset($_SESSION['user_id'])) {
            Flight::redirect('/login');
            return;
        }

        // Vérifier que le candidat existe
        $candidat = $this->candidatModel->checkCandidatExists($_SESSION['user_id']);
        if (!$candidat) {
            Flight::redirect('/deposer-dossier/' . $poste_id . '/inscription');
            return;
        }

        Flight::render('formulaire_candidature', [
            'poste_id' => $poste_id,
            'candidat_id' => $candidat['id']
        ]);
    }

    public function traiterFormulaireCandidat($poste_id) {

        session_start();

        if (!isset($_SESSION['user_id'])) {
            Flight::json(['success' => false, 'message' => 'Non authentifié'], 401);
            return;
        }

        try {
            $this->db->beginTransaction();

            // Créer l'expérience professionnelle
            $experienceData = [
                ':annee_debut' => $_POST['experience_annee_debut'],
                ':annee_fin' => $_POST['experience_annee_fin'],
                ':poste' => $_POST['experience_poste'],
                ':lieu' => $_POST['experience_lieu']
            ];
            $experience_id = $this->candidatModel->createExperience($experienceData);

            // Créer le candidat
            $candidatData = [
                ':utilisateur_id' => $_SESSION['user_id'],
                ':date_naissance' => $_POST['date_naissance'],
                ':adresse' => $_POST['adresse'],
                ':proximite_id' => $_POST['proximite_id']
            ];
            $candidat_id = $this->candidatModel->createCandidat($candidatData);

            // Lier l'expérience au candidat
            $this->candidatModel->updateCandidatExperience($candidat_id, $experience_id);

            // Ajouter les diplômes
            if (isset($_POST['diplomes'])) {
                foreach ($_POST['diplomes'] as $diplome) {
                    $diplomeData = [
                        ':candidat_id' => $candidat_id,
                        ':type_diplome_id' => $diplome['type_diplome_id'],
                        ':filiere_id' => $diplome['filiere_id'],
                        ':annee_debut' => $diplome['annee_debut'],
                        ':annee_fin' => $diplome['annee_fin'],
                        ':mention_id' => $diplome['mention_id'],
                        ':ecole' => $diplome['ecole']
                    ];
                    $this->candidatModel->addCandidatDiplome($diplomeData);
                }
            }

            // Ajouter les compétences
            if (isset($_POST['competences'])) {
                foreach ($_POST['competences'] as $competence_id) {
                    $competenceData = [
                        ':candidat_id' => $candidat_id,
                        ':competence_id' => $competence_id
                    ];
                    $this->candidatModel->addCandidatCompetence($competenceData);
                }
            }

            $this->db->commit();

            Flight::redirect('/deposer-dossier/' . $poste_id . '/candidature');

        } catch (\Exception $e) {
            $this->db->rollBack();
            Flight::json(['success' => false, 'message' => 'Erreur: ' . $e->getMessage()], 500);
        }
    }

public function traiterFormulaireCandidature($poste_id) {
    session_start();

    if (!isset($_SESSION['user_id'])) {
        Flight::json(['success' => false, 'message' => 'Non authentifié'], 401);
        return;
    }

    try {
        // Récupérer l'ID du candidat
        $candidat = $this->candidatModel->checkCandidatExists($_SESSION['user_id']);
        if (!$candidat) {
            Flight::json(['success' => false, 'message' => 'Candidat non trouvé'], 404);
            return;
        }

        // Traiter les fichiers uploadés
        $documents = [];
        $requiredDocuments = ['cv', 'lettre_motivation', 'diplome', 'piece_identite', 'autres_documents'];
        
        foreach ($requiredDocuments as $docType) {
            if (!empty($_FILES[$docType]['name'])) {
                $uploadResult = $this->uploadDocument($docType, $candidat['id'], $poste_id);
                if ($uploadResult['success']) {
                    $documents[$docType] = $uploadResult['filename'];
                }
            }
        }

        // Créer la candidature (statut 1 = En attente)
        $candidatureData = [
            ':candidat_id' => $candidat['id'],
            ':poste_id' => $poste_id,
            ':statut_candidature_id' => 1
        ];
        $success = $this->candidatModel->createCandidature($candidatureData);

        if ($success) {
            // Récupérer l'ID de la candidature nouvellement créée
            $candidature_id = $this->candidatModel->getLastCandidatureId($candidat['id'], $poste_id);
            
            // Récupérer le test QCM associé au poste
            $test = $this->candidatModel->getTestByPosteId($poste_id);
            
            if ($test && isset($test['id'])) {
                // Rediriger vers la route du test QCM avec test_id et candidature_id
                Flight::redirect("/questions_qcm/take?id={$test['id']}&candidature_id={$candidature_id}");
            } else {
                // Si aucun test n'est associé, rediriger vers une page de succès ou autre
                Flight::render('success_candidature');
            }
        } else {
            Flight::json(['success' => false, 'message' => 'Erreur lors de la création de la candidature']);
        }

    } catch (\Exception $e) {
        Flight::json(['success' => false, 'message' => 'Erreur: ' . $e->getMessage()], 500);
    }
}

    private function uploadDocument($fieldName, $candidat_id, $poste_id) {
        $targetDir = "uploads/candidatures/" . $poste_id . "/" . $candidat_id . "/";
        if (!file_exists($targetDir)) {
            mkdir($targetDir, 0777, true);
        }

        $fileName = uniqid() . '_' . basename($_FILES[$fieldName]["name"]);
        $targetFile = $targetDir . $fileName;
        $uploadOk = 1;
        $fileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));

        // Vérifier la taille du fichier (5MB max)
        if ($_FILES[$fieldName]["size"] > 5000000) {
            return ['success' => false, 'message' => 'Fichier trop volumineux'];
        }

        // Autoriser certains formats de fichiers
        $allowedTypes = ['pdf', 'doc', 'docx', 'jpg', 'jpeg', 'png'];
        if (!in_array($fileType, $allowedTypes)) {
            return ['success' => false, 'message' => 'Format de fichier non autorisé'];
        }

        if (move_uploaded_file($_FILES[$fieldName]["tmp_name"], $targetFile)) {
            return ['success' => true, 'filename' => $fileName];
        } else {
            return ['success' => false, 'message' => 'Erreur lors du téléchargement'];
        }
    }

        
    public function verifierCandidatsPourPoste($poste_id) {
        try {
            $candidats_satisfaisants = $this->candidatModel->getCandidatsSatisfaisants($poste_id);
            $tous_candidats = $this->candidatModel->verifierTousCandidatsPourPoste($poste_id);
            
            Flight::json([
                'success' => true,
                'total_candidats' => count($tous_candidats),
                'candidats_satisfaisants' => count($candidats_satisfaisants),
                'candidats_satisfaisants_liste' => $candidats_satisfaisants,
                'tous_candidats' => $tous_candidats
            ]);
            
        } catch (\Exception $e) {
            Flight::json(['success' => false, 'message' => 'Erreur: ' . $e->getMessage()], 500);
        }
    }

    public function listeCandidatsSatisfaisants($poste_id) {
        try {
            $candidats_satisfaisants = $this->candidatModel->getCandidatsSatisfaisants($poste_id);
            
            Flight::render('liste_candidats_satisfaisants', [
                'poste_id' => $poste_id,
                'candidats' => $candidats_satisfaisants
            ]);
            
        } catch (\Exception $e) {
            Flight::error($e);
        }
    }

    // Ajoutez ces méthodes à votre classe CandidatController

    public function showFiltresCV($poste_id) {
        try {
            $proximites = $this->candidatModel->getProximites();
            $genres = $this->candidatModel->getGenres();
            $niveauxDiplomes = $this->candidatModel->getNiveauxDiplomes();
            
            // Récupérer les candidatures sans filtre initial
            $candidatures = $this->candidatModel->getCandidaturesAvecFiltres($poste_id);
            
            Flight::render('filtres_cv', [
                'poste_id' => $poste_id,
                'candidatures' => $candidatures,
                'proximites' => $proximites,
                'genres' => $genres,
                'niveauxDiplomes' => $niveauxDiplomes,
                'filtres_actifs' => [],
                'current_page' => 'candidats'
            ]);
            
        } catch (\Exception $e) {
            echo "Erreur : " . $e->getMessage();
            echo "<br>Trace : <pre>" . $e->getTraceAsString() . "</pre>";
            exit;
        }
    }

    public function appliquerFiltresCV($poste_id) {
        try {
            $filtres = [
                'age_min' => !empty($_POST['age_min']) ? (int)$_POST['age_min'] : null,
                'age_max' => !empty($_POST['age_max']) ? (int)$_POST['age_max'] : null,
                'genre' => !empty($_POST['genre']) ? $_POST['genre'] : null,
                'experience_min' => !empty($_POST['experience_min']) ? (int)$_POST['experience_min'] : null,
                'experience_max' => !empty($_POST['experience_max']) ? (int)$_POST['experience_max'] : null,
                'proximite' => !empty($_POST['proximite']) ? $_POST['proximite'] : null,
                'diplome_superieur' => !empty($_POST['diplome_superieur']) ? $_POST['diplome_superieur'] : null
            ];
            
            $proximites = $this->candidatModel->getProximites();
            $genres = $this->candidatModel->getGenres();
            $niveauxDiplomes = $this->candidatModel->getNiveauxDiplomes();
            
            $candidatures = $this->candidatModel->getCandidaturesAvecFiltres($poste_id, $filtres);
            $current_page = 'candidats';
            Flight::render('filtres_cv', [
                'poste_id' => $poste_id,
                'candidatures' => $candidatures,
                'proximites' => $proximites,
                'genres' => $genres,
                'niveauxDiplomes' => $niveauxDiplomes,
                'filtres_actifs' => $filtres,
                'current_page' => $current_page
            ]);
            
        } catch (\Exception $e) {
            Flight::error($e);
        }
    }

    public function exporterCVFiltres($poste_id) {
        try {
            $filtres = [
                'age_min' => !empty($_GET['age_min']) ? (int)$_GET['age_min'] : null,
                'age_max' => !empty($_GET['age_max']) ? (int)$_GET['age_max'] : null,
                'genre' => !empty($_GET['genre']) ? $_GET['genre'] : null,
                'experience_min' => !empty($_GET['experience_min']) ? (int)$_GET['experience_min'] : null,
                'experience_max' => !empty($_GET['experience_max']) ? (int)$_GET['experience_max'] : null,
                'proximite' => !empty($_GET['proximite']) ? $_GET['proximite'] : null,
                'diplome_superieur' => !empty($_GET['diplome_superieur']) ? $_GET['diplome_superieur'] : null
            ];
            
            $candidatures = $this->candidatModel->getCandidaturesAvecFiltres($poste_id, $filtres);
            
            // Générer un CSV
            header('Content-Type: text/csv; charset=utf-8');
            header('Content-Disposition: attachment; filename=candidatures_poste_' . $poste_id . '.csv');
            
            $output = fopen('php://output', 'w');
            fputcsv($output, [
                'Nom', 'Prénom', 'Email', 'Âge', 'Proximité', 
                'Expérience (années)', 'Dernier poste', 'Diplôme', 
                'Filière', 'Compétences', 'Date candidature'
            ], ';');
            
            foreach ($candidatures as $candidat) {
                fputcsv($output, [
                    $candidat['nom'],
                    $candidat['prenom'],
                    $candidat['email'],
                    $candidat['age'],
                    $candidat['proximite'],
                    $candidat['experience_annees'],
                    $candidat['dernier_poste'],
                    $candidat['type_diplome'],
                    $candidat['filiere'],
                    $candidat['competences'],
                    $candidat['date_candidature']
                ], ';');
            }
            
            fclose($output);
            exit;
            
        } catch (\Exception $e) {
            Flight::json(['success' => false, 'message' => 'Erreur export: ' . $e->getMessage()], 500);
        }
    }
}


?>