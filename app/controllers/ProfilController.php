<?php 
namespace app\controllers;

use Flight;
use app\models\ProfilModel;
use app\models\DepartementModel;
 
class ProfilController {
    protected $profilModel;
    protected $deModel; 
    protected $db;

    public function __construct() {
        $this->db = Flight::db();
        $this->profilModel = new ProfilModel(Flight::db());
        $this->deModel = new DepartementModel(Flight::db());
    }

    public function index() {
        // Récupérer tous les profils avec tri par urgence
        $stmt = $this->db->prepare("
            SELECT p.*, po.titre as poste_titre,stp.libelle as status_postes, d.nom as departement_nom,
                   nu.libelle as urgence_libelle, td.libelle as diplome_libelle,
                   f.libelle as filiere_libelle
            FROM profils p
            LEFT JOIN postes po ON p.poste_id = po.id
            LEFT JOIN departements d ON po.departement_id = d.id
            LEFT JOIN niveau_urgences nu ON p.niveau_urgence_id = nu.id
            LEFT JOIN types_diplomes td ON p.type_diplome_id = td.id
            LEFT JOIN filieres f ON p.filiere_id = f.id
            LEFT JOIN statuts_poste stp ON po.statut_poste_id =stp.id
            ORDER BY nu.id ASC, p.date_limite ASC
        "); 
        $stmt->execute();
        $profils = $stmt->fetchAll(\PDO::FETCH_ASSOC);

        // Récupérer les niveaux d'urgence pour le filtre
        $stmt = $this->db->prepare("SELECT * FROM niveau_urgences ORDER BY id ASC");
        $stmt->execute();
        $niveauUrgences = $stmt->fetchAll(\PDO::FETCH_ASSOC);

        Flight::render('profil/index', [
            'profils' => $profils,
            'niveauUrgences' => $niveauUrgences,
            'current_page' => 'annonces'
        ]);
    }

    public function create() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->save();
            return;
        }

        $this->renderForm();
    }

    private function renderForm($profil = null, $profilCompetences = []) {
        // Récupérer les données nécessaires pour le formulaire
        $stmt = $this->db->prepare("SELECT * FROM postes ORDER BY titre ASC");
        $stmt->execute();
        $postes = $stmt->fetchAll(\PDO::FETCH_ASSOC);

        $stmt = $this->db->prepare("SELECT * FROM niveau_urgences ORDER BY id ASC");
        $stmt->execute();
        $niveauUrgences = $stmt->fetchAll(\PDO::FETCH_ASSOC);

        $stmt = $this->db->prepare("SELECT * FROM types_diplomes ORDER BY libelle ASC");
        $stmt->execute();
        $typesDiplomes = $stmt->fetchAll(\PDO::FETCH_ASSOC);

        $stmt = $this->db->prepare("SELECT * FROM filieres ORDER BY libelle ASC");
        $stmt->execute();
        $filieres = $stmt->fetchAll(\PDO::FETCH_ASSOC);

        $stmt = $this->db->prepare("SELECT * FROM genres ORDER BY libelle ASC");
        $stmt->execute();
        $genres = $stmt->fetchAll(\PDO::FETCH_ASSOC);

        $stmt = $this->db->prepare("SELECT * FROM competences ORDER BY libelle ASC");
        $stmt->execute();
        $competences = $stmt->fetchAll(\PDO::FETCH_ASSOC);

        $data = [
            'postes' => $postes,
            'niveauUrgences' => $niveauUrgences,
            'typesDiplomes' => $typesDiplomes,
            'filieres' => $filieres,
            'genres' => $genres,
            'competences' => $competences,
            'current_page' => 'annonces'

        ];

        if ($profil) {
            $data['profil'] = $profil;
            $data['profilCompetences'] = $profilCompetences;
        }

        Flight::render('profil/form', $data);
    }

    public function edit($id) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->save($id);
            return;
        }

        // Récupérer le profil
        $stmt = $this->db->prepare("SELECT * FROM profils WHERE id = ?");
        $stmt->execute([$id]);
        $profil = $stmt->fetch(\PDO::FETCH_ASSOC);

        if (!$profil) {
            header('Location: /profil');
            exit;
        }

        // Récupérer les compétences du profil
        $stmt = $this->db->prepare("SELECT competence_id, est_obligatoire FROM profils_competences WHERE profil_id = ?");
        $stmt->execute([$id]);
        $profilCompetences = $stmt->fetchAll(\PDO::FETCH_ASSOC);

        $this->renderForm($profil, $profilCompetences);
    }

    public function save($id = null) {
        $data = [
            'poste_id' => !empty($_POST['poste_id']) ? $_POST['poste_id'] : null,
            'annee_experience' => !empty($_POST['annee_experience']) ? $_POST['annee_experience'] : null,
            'annee_experience_obligatoire' => isset($_POST['annee_experience_obligatoire']) ? 1 : 0,
            'age_min' => !empty($_POST['age_min']) ? $_POST['age_min'] : null,
            'age_max' => !empty($_POST['age_max']) ? $_POST['age_max'] : null,
            'age_obligatoire' => isset($_POST['age_obligatoire']) ? 1 : 0,
            'genre_id' => !empty($_POST['genre_id']) ? $_POST['genre_id'] : null,
            'genre_obligatoire' => isset($_POST['genre_obligatoire']) ? 1 : 0,
            'niveau_urgence_id' => !empty($_POST['niveau_urgence_id']) ? $_POST['niveau_urgence_id'] : null,
            'type_diplome_id' => !empty($_POST['type_diplome_id']) ? $_POST['type_diplome_id'] : null,
            'filiere_id' => !empty($_POST['filiere_id']) ? $_POST['filiere_id'] : null,
            'diplome_obligatoire' => isset($_POST['diplome_obligatoire']) ? 1 : 0,
            'date_limite' => !empty($_POST['date_limite']) ? $_POST['date_limite'] : null
        ];

        // Check for duplicate before insert (including competencies)
        if (!$id) {
            $competences = isset($_POST['competences']) ? $_POST['competences'] : [];

            // First check if profiles with same criteria exist
            $stmt = $this->db->prepare("
                SELECT id FROM profils WHERE
                poste_id <=> ? AND
                annee_experience <=> ? AND
                annee_experience_obligatoire <=> ? AND
                age_min <=> ? AND
                age_max <=> ? AND
                age_obligatoire <=> ? AND
                genre_id <=> ? AND
                genre_obligatoire <=> ? AND
                niveau_urgence_id <=> ? AND
                type_diplome_id <=> ? AND
                filiere_id <=> ? AND
                diplome_obligatoire <=> ? AND
                date_limite <=> ?
            ");
            $stmt->execute(array_values($data));
            $potentialDuplicates = $stmt->fetchAll(\PDO::FETCH_ASSOC);

            // Check if any of these profiles have the same competencies
            foreach ($potentialDuplicates as $duplicate) {
                $stmt = $this->db->prepare("
                    SELECT competence_id, est_obligatoire
                    FROM profils_competences
                    WHERE profil_id = ?
                    ORDER BY competence_id
                ");
                $stmt->execute([$duplicate['id']]);
                $existingCompetences = $stmt->fetchAll(\PDO::FETCH_ASSOC);

                // Compare competencies
                $existingCompArray = [];
                foreach ($existingCompetences as $comp) {
                    $existingCompArray[$comp['competence_id']] = $comp['est_obligatoire'];
                }

                $newCompArray = [];
                foreach ($competences as $compId => $compData) {
                    $newCompArray[$compId] = isset($compData['obligatoire']) ? 1 : 0;
                }

                // Sort both arrays for comparison
                ksort($existingCompArray);
                ksort($newCompArray);

                if ($existingCompArray === $newCompArray) {
                    // Exact duplicate found (same criteria + same competencies)
                    header('Location: /profil?error=duplicate');
                    exit;
                }
            }
        }

        if ($id) {
            // Mise à jour
            $stmt = $this->db->prepare("
                UPDATE profils SET
                    poste_id = ?, annee_experience = ?, annee_experience_obligatoire = ?,
                    age_min = ?, age_max = ?, age_obligatoire = ?, genre_id = ?, genre_obligatoire = ?,
                    niveau_urgence_id = ?, type_diplome_id = ?, filiere_id = ?, diplome_obligatoire = ?,
                    date_limite = ?
                WHERE id = ?
            ");
            $stmt->execute(array_merge(array_values($data), [$id]));
        } else {
            // Création
            $stmt = $this->db->prepare("
                INSERT INTO profils (
                    poste_id, annee_experience, annee_experience_obligatoire,
                    age_min, age_max, age_obligatoire, genre_id, genre_obligatoire,
                    niveau_urgence_id, type_diplome_id, filiere_id, diplome_obligatoire,
                    date_limite
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
            ");
            $stmt->execute(array_values($data));
            $id = $this->db->lastInsertId();
        }

        // Sauvegarder les compétences
        if (isset($_POST['competences'])) {
            // Supprimer les anciennes compétences
            $stmt = $this->db->prepare("DELETE FROM profils_competences WHERE profil_id = ?");
            $stmt->execute([$id]);

            // Ajouter les nouvelles compétences
            foreach ($_POST['competences'] as $competenceId => $data) {
                $stmt = $this->db->prepare("
                    INSERT INTO profils_competences (profil_id, competence_id, est_obligatoire)
                    VALUES (?, ?, ?)
                ");
                $stmt->execute([$id, $competenceId, isset($data['obligatoire']) ? 1 : 0]);
            }
        }

        header('Location: /profil');
        exit;
    }

    public function delete($id) {
        // Supprimer les compétences du profil
        $stmt = $this->db->prepare("DELETE FROM profils_competences WHERE profil_id = ?");
        $stmt->execute([$id]);

        // Supprimer le profil
        $stmt = $this->db->prepare("DELETE FROM profils WHERE id = ?");
        $stmt->execute([$id]);

        header('Location: /profil');
        exit;
    }

    public function filter() {
        $urgenceId = $_POST['urgence'] ?? null;

        if ($urgenceId) {
            $stmt = $this->db->prepare("
                SELECT p.*, po.titre as poste_titre, stp.libelle as status_postes, d.nom as departement_nom,
                       nu.libelle as urgence_libelle, td.libelle as diplome_libelle,
                       f.libelle as filiere_libelle
                FROM profils p
                LEFT JOIN postes po ON p.poste_id = po.id
                LEFT JOIN departements d ON po.departement_id = d.id
                LEFT JOIN niveau_urgences nu ON p.niveau_urgence_id = nu.id
                LEFT JOIN types_diplomes td ON p.type_diplome_id = td.id
                LEFT JOIN filieres f ON p.filiere_id = f.id
                LEFT JOIN statuts_poste stp ON po.statut_poste_id = stp.id
                WHERE p.niveau_urgence_id = ?
                ORDER BY p.date_limite ASC
            ");
            $stmt->execute([$urgenceId]);
        } else {
            $stmt = $this->db->prepare("
                SELECT p.*, po.titre as poste_titre, d.nom as departement_nom,
                       nu.libelle as urgence_libelle, td.libelle as diplome_libelle,
                       f.libelle as filiere_libelle
                FROM profils p
                LEFT JOIN postes po ON p.poste_id = po.id
                LEFT JOIN departements d ON po.departement_id = d.id
                LEFT JOIN niveau_urgences nu ON p.niveau_urgence_id = nu.id
                LEFT JOIN types_diplomes td ON p.type_diplome_id = td.id
                LEFT JOIN filieres f ON p.filiere_id = f.id
                ORDER BY nu.id ASC, p.date_limite ASC
            ");
            $stmt->execute();
        }

        $profils = $stmt->fetchAll(\PDO::FETCH_ASSOC);

        // Récupérer les niveaux d'urgence pour le filtre
        $stmt = $this->db->prepare("SELECT * FROM niveau_urgences ORDER BY id ASC");
        $stmt->execute();
        $niveauUrgences = $stmt->fetchAll(\PDO::FETCH_ASSOC);

        Flight::render('profil/index', [
            'profils' => $profils, 
            'niveauUrgences' => $niveauUrgences,
            'currentFilter' => $urgenceId,
            'current_page' => 'annonces'
        ]);
    }

    public function cleanDuplicates() {
        try {
            // Étape 1: Identifier les groupes de profils avec les mêmes critères principaux
            $stmt = $this->db->prepare("
                SELECT GROUP_CONCAT(id ORDER BY id) as ids,
                       poste_id, annee_experience, annee_experience_obligatoire,
                       age_min, age_max, age_obligatoire, genre_id, genre_obligatoire,
                       niveau_urgence_id, type_diplome_id, filiere_id, diplome_obligatoire,
                       date_limite
                FROM profils
                GROUP BY poste_id, annee_experience, annee_experience_obligatoire,
                         age_min, age_max, age_obligatoire, genre_id, genre_obligatoire,
                         niveau_urgence_id, type_diplome_id, filiere_id, diplome_obligatoire,
                         date_limite
                HAVING COUNT(*) > 1
            ");
            $stmt->execute();
            $duplicateGroups = $stmt->fetchAll(\PDO::FETCH_ASSOC);

            $deletedCount = 0;

            foreach ($duplicateGroups as $group) {
                $ids = explode(',', $group['ids']);
                $firstId = $ids[0]; // Garder le premier profil

                // Pour chaque profil dupliqué (sauf le premier), vérifier les compétences
                for ($i = 1; $i < count($ids); $i++) {
                    $currentId = $ids[$i];

                    // Récupérer les compétences du premier profil
                    $stmt = $this->db->prepare("
                        SELECT competence_id, est_obligatoire
                        FROM profils_competences
                        WHERE profil_id = ?
                        ORDER BY competence_id
                    ");
                    $stmt->execute([$firstId]);
                    $firstCompetences = $stmt->fetchAll(\PDO::FETCH_ASSOC);

                    // Récupérer les compétences du profil actuel
                    $stmt = $this->db->prepare("
                        SELECT competence_id, est_obligatoire
                        FROM profils_competences
                        WHERE profil_id = ?
                        ORDER BY competence_id
                    ");
                    $stmt->execute([$currentId]);
                    $currentCompetences = $stmt->fetchAll(\PDO::FETCH_ASSOC);

                    // Comparer les compétences
                    $firstCompArray = [];
                    foreach ($firstCompetences as $comp) {
                        $firstCompArray[$comp['competence_id']] = $comp['est_obligatoire'];
                    }

                    $currentCompArray = [];
                    foreach ($currentCompetences as $comp) {
                        $currentCompArray[$comp['competence_id']] = $comp['est_obligatoire'];
                    }

                    // Si les compétences sont identiques, supprimer ce doublon
                    if ($firstCompArray === $currentCompArray) {
                        // Supprimer les compétences du profil dupliqué
                        $stmt = $this->db->prepare("DELETE FROM profils_competences WHERE profil_id = ?");
                        $stmt->execute([$currentId]);

                        // Supprimer le profil dupliqué
                        $stmt = $this->db->prepare("DELETE FROM profils WHERE id = ?");
                        $stmt->execute([$currentId]);

                        $deletedCount++;
                    }
                }
            }

            header('Location: /profil?message=cleaned&count=' . $deletedCount);
            exit;
        } catch (Exception $e) {
            header('Location: /profil?error=clean_failed');
            exit;
        }
    }

     public function showListProfil() {
        $profils = $this->profilModel->getAllProfils();
        $departementsNames = $this->deModel->getAllDepartementsName(); 
        Flight::render('annonce_list', ['profils' => $profils, 'departementsNames' => $departementsNames]);
    }

    public function showProfilDetails($id) {
        $profil = $this->profilModel->getProfilDetails($id);
        $competences = $this->profilModel->getProfilCompetences($id);
        
        if (!$profil) {
            Flight::notFound();
            return;
        }
        
        Flight::render('profil_details', [
            'profil' => $profil,
            'competences' => $competences
        ]);
    }
}
?>
