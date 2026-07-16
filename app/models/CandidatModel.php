<?php 
namespace App\Models;

use Flight;

class CandidatModel {
    protected $db;

    public function __construct($db) {
        $this->db = $db; 
    }

    public function checkCandidatExists($utilisateur_id) {
        $sql = "SELECT * FROM candidats WHERE utilisateur_id = :utilisateur_id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':utilisateur_id' => $utilisateur_id]);
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }
 
    public function createCandidat($data) {
        $sql = "INSERT INTO candidats (utilisateur_id, date_naissance, adresse, proximite_id) 
                VALUES (:utilisateur_id, :date_naissance, :adresse, :proximite_id)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($data);
        return $this->db->lastInsertId();
    }

    public function createExperience($data) {
        $sql = "INSERT INTO experiences (annee_debut, annee_fin, poste, lieu) 
                VALUES (:annee_debut, :annee_fin, :poste, :lieu)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($data);
        return $this->db->lastInsertId();
    }

    public function updateCandidatExperience($candidat_id, $experience_id) {
        $sql = "UPDATE candidats SET experience_id = :experience_id WHERE id = :candidat_id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':experience_id' => $experience_id, ':candidat_id' => $candidat_id]);
    }

    public function addCandidatDiplome($data) {
        $sql = "INSERT INTO candidat_diplomes (candidat_id, type_diplome_id, filiere_id, annee_debut, annee_fin, mention_id, ecole) 
                VALUES (:candidat_id, :type_diplome_id, :filiere_id, :annee_debut, :annee_fin, :mention_id, :ecole)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($data);
    }

    public function addCandidatCompetence($data) {
        $sql = "INSERT INTO candidat_competences (candidat_id, competence_id) 
                VALUES (:candidat_id, :competence_id)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($data);
    }

    public function createCandidature($data) {
        $sql = "INSERT INTO candidatures (candidat_id, poste_id, statut_candidature_id) 
                VALUES (:candidat_id, :poste_id, :statut_candidature_id)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($data);
    }

    public function getProximites() {
        $sql = "SELECT * FROM proximites ORDER BY ville";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function getTypesDiplomes() {
        $sql = "SELECT * FROM types_diplomes ORDER BY libelle";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function getFilieres() {
        $sql = "SELECT * FROM filieres ORDER BY libelle";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function getMentions() {
        $sql = "SELECT * FROM mention ORDER BY libelle";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function getCompetences() {
        $sql = "SELECT * FROM competences ORDER BY libelle";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    // Ajoutez ces méthodes à votre classe CandidatModel

    public function getCandidaturesByPoste($poste_id) {
        $sql = "SELECT c.*, cv.candidat_id , u.nom, u.prenom, u.email 
                FROM candidatures cv
                JOIN candidats c ON c.id = cv.candidat_id
                JOIN utilisateurs u ON u.id = c.utilisateur_id
                WHERE cv.poste_id = :poste_id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':poste_id' => $poste_id]);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function getProfilRequirements($poste_id) {
        $sql = "SELECT p.*, pc.competence_id, pc.est_obligatoire as competence_obligatoire
                FROM profils p
                LEFT JOIN profils_competences pc ON p.id = pc.profil_id
                WHERE p.poste_id = :poste_id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':poste_id' => $poste_id]);
        
        $requirements = ['profil' => null, 'competences' => []];
        
        while ($row = $stmt->fetch(\PDO::FETCH_ASSOC)) {
            if ($requirements['profil'] === null) {
                $requirements['profil'] = [
                    'annee_experience' => $row['annee_experience'],
                    'annee_experience_obligatoire' => $row['annee_experience_obligatoire'],
                    'age_min' => $row['age_min'],
                    'age_max' => $row['age_max'],
                    'age_obligatoire' => $row['age_obligatoire'],
                    'genre_id' => $row['genre_id'],
                    'genre_obligatoire' => $row['genre_obligatoire'],
                    'type_diplome_id' => $row['type_diplome_id'],
                    'diplome_obligatoire' => $row['diplome_obligatoire']
                ];
            }
            
            if ($row['competence_id']) {
                $requirements['competences'][] = [
                    'competence_id' => $row['competence_id'],
                    'obligatoire' => $row['competence_obligatoire']
                ];
            }
        }
        
        return $requirements;
    }

    public function getCandidatDetails($candidat_id) {
        // Informations personnelles du candidat
        $sql = "SELECT c.*, u.nom, u.prenom, u.email, 
                TIMESTAMPDIFF(YEAR, c.date_naissance, CURDATE()) as age,
                e.annee_debut as exp_annee_debut, e.annee_fin as exp_annee_fin,
                e.poste as exp_poste, e.lieu as exp_lieu
                FROM candidats c
                JOIN utilisateurs u ON u.id = c.utilisateur_id
                LEFT JOIN experiences e ON e.id = c.experience_id
                WHERE c.id = :candidat_id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':candidat_id' => $candidat_id]);
        $candidat = $stmt->fetch(\PDO::FETCH_ASSOC);
        
        if (!$candidat) {
            return null;
        }
        
        // Diplômes du candidat
        $sql = "SELECT cd.*, td.libelle as type_diplome, f.libelle as filiere, m.libelle as mention
                FROM candidat_diplomes cd
                LEFT JOIN types_diplomes td ON td.id = cd.type_diplome_id
                LEFT JOIN filieres f ON f.id = cd.filiere_id
                LEFT JOIN mention m ON m.id = cd.mention_id
                WHERE cd.candidat_id = :candidat_id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':candidat_id' => $candidat_id]);
        $candidat['diplomes'] = $stmt->fetchAll(\PDO::FETCH_ASSOC);
        
        // Compétences du candidat
        $sql = "SELECT c.* 
                FROM candidat_competences cc
                JOIN competences c ON c.id = cc.competence_id
                WHERE cc.candidat_id = :candidat_id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':candidat_id' => $candidat_id]);
        $candidat['competences'] = $stmt->fetchAll(\PDO::FETCH_ASSOC);
        
        return $candidat;
    }

    public function verifierCandidatProfil($candidat_id, $poste_id) {
        $requirements = $this->getProfilRequirements($poste_id);
        $candidat = $this->getCandidatDetails($candidat_id);
        
        if (!$requirements['profil'] || !$candidat) {
            return false;
        }
        
        $resultat = [
            'candidat_id' => $candidat_id,
            'nom' => $candidat['nom'],
            'prenom' => $candidat['prenom'],
            'email' => $candidat['email'],
            'satisfait_profil' => true,
            'details' => []
        ];
        
        $profil = $requirements['profil'];
        
        // Vérification de l'expérience
        if ($profil['annee_experience_obligatoire'] && $profil['annee_experience'] > 0) {
            $experience_candidat = 0;
            if ($candidat['exp_annee_debut'] && $candidat['exp_annee_fin']) {
                $experience_candidat = $candidat['exp_annee_fin'] - $candidat['exp_annee_debut'];
            }
            
            if ($experience_candidat < $profil['annee_experience']) {
                $resultat['satisfait_profil'] = false;
                $resultat['details'][] = "Expérience insuffisante: {$experience_candidat} ans au lieu de {$profil['annee_experience']} ans requis";
            }
        }
        
        // Vérification de l'âge
        if ($profil['age_obligatoire']) {
            $age_candidat = $candidat['age'];
            
            if ($profil['age_min'] && $age_candidat < $profil['age_min']) {
                $resultat['satisfait_profil'] = false;
                $resultat['details'][] = "Âge trop jeune: {$age_candidat} ans au lieu de {$profil['age_min']} ans minimum";
            }
            
            if ($profil['age_max'] && $age_candidat > $profil['age_max']) {
                $resultat['satisfait_profil'] = false;
                $resultat['details'][] = "Âge trop élevé: {$age_candidat} ans au lieu de {$profil['age_max']} ans maximum";
            }
        }
        
        // Vérification du genre
        if ($profil['genre_obligatoire'] && $profil['genre_id']) {
            if ($candidat['genre_id'] != $profil['genre_id']) {
                $resultat['satisfait_profil'] = false;
                $resultat['details'][] = "Genre ne correspond pas au profil recherché";
            }
        }
        
        // Vérification du diplôme
        if ($profil['diplome_obligatoire'] && $profil['type_diplome_id']) {
            $a_le_diplome = false;
            foreach ($candidat['diplomes'] as $diplome) {
                if ($diplome['type_diplome_id'] == $profil['type_diplome_id']) {
                    $a_le_diplome = true;
                    break;
                }
            }
            
            if (!$a_le_diplome) {
                $resultat['satisfait_profil'] = false;
                $resultat['details'][] = "Diplôme requis non obtenu";
            }
        }
        
        // Vérification des compétences obligatoires
        $competences_candidat = array_column($candidat['competences'], 'id');
        
        foreach ($requirements['competences'] as $competence_req) {
            if ($competence_req['obligatoire'] && !in_array($competence_req['competence_id'], $competences_candidat)) {
                $resultat['satisfait_profil'] = false;
                
                // Récupérer le libellé de la compétence manquante
                $sql = "SELECT libelle FROM competences WHERE id = :competence_id";
                $stmt = $this->db->prepare($sql);
                $stmt->execute([':competence_id' => $competence_req['competence_id']]);
                $competence = $stmt->fetch(\PDO::FETCH_ASSOC);
                
                $resultat['details'][] = "Compétence obligatoire manquante: " . ($competence['libelle'] ?? 'Inconnue');
            }
        }
        
        return $resultat;
    }

    public function verifierTousCandidatsPourPoste($poste_id) {
        $candidatures = $this->getCandidaturesByPoste($poste_id);
        $resultats = [];
        
        foreach ($candidatures as $candidature) {
            $verification = $this->verifierCandidatProfil($candidature['candidat_id'], $poste_id);
            $resultats[] = $verification;
        }
        
        return $resultats;
    }

    public function getCandidatsSatisfaisants($poste_id) {
        $tous_candidats = $this->verifierTousCandidatsPourPoste($poste_id);
        $candidats_satisfaisants = [];
        
        foreach ($tous_candidats as $candidat) {
            if ($candidat['satisfait_profil']) {
                $candidats_satisfaisants[] = $candidat;
            }
        }
        
        return $candidats_satisfaisants;
    }

    // Gestion des filtres pour la liste 

    public function getCandidaturesAvecFiltres($poste_id, $filtres = []) {
        $sql = "SELECT 
                    c.id as candidat_id,
                    u.nom,
                    u.prenom,
                    u.email,
                    c.date_naissance,
                    TIMESTAMPDIFF(YEAR, c.date_naissance, CURDATE()) as age,
                    c.adresse,
                    p.ville as proximite,
                    e.annee_debut as exp_annee_debut,
                    e.annee_fin as exp_annee_fin,
                    (e.annee_fin - e.annee_debut) as experience_annees,
                    e.poste as dernier_poste,
                    e.lieu as lieu_experience,
                    cd.type_diplome_id,
                    td.libelle as type_diplome,
                    cd.filiere_id,
                    f.libelle as filiere,
                    cd.mention_id,
                    m.libelle as mention,
                    cd.annee_debut as diplome_annee,
                    cd.ecole,
                    GROUP_CONCAT(DISTINCT comp.libelle SEPARATOR ', ') as competences,
                    cv.date_candidature,
                    cv.statut_candidature_id,
                    sc.libelle as statut_candidature
                FROM candidatures cv
                JOIN candidats c ON c.id = cv.candidat_id
                JOIN utilisateurs u ON u.id = c.utilisateur_id
                LEFT JOIN proximites p ON p.id = c.proximite_id
                LEFT JOIN experiences e ON e.id = c.experience_id
                LEFT JOIN candidat_diplomes cd ON cd.candidat_id = c.id
                LEFT JOIN types_diplomes td ON td.id = cd.type_diplome_id
                LEFT JOIN filieres f ON f.id = cd.filiere_id
                LEFT JOIN mention m ON m.id = cd.mention_id
                LEFT JOIN candidat_competences cc ON cc.candidat_id = c.id
                LEFT JOIN competences comp ON comp.id = cc.competence_id
                LEFT JOIN statuts_candidature sc ON sc.id = cv.statut_candidature_id
                WHERE cv.poste_id = :poste_id";
        
        $params = [':poste_id' => $poste_id];
        
        // Application des filtres
        if (!empty($filtres)) {
            if (!empty($filtres['age_min'])) {
                $sql .= " AND TIMESTAMPDIFF(YEAR, c.date_naissance, CURDATE()) >= :age_min";
                $params[':age_min'] = $filtres['age_min'];
            }
            
            if (!empty($filtres['age_max'])) {
                $sql .= " AND TIMESTAMPDIFF(YEAR, c.date_naissance, CURDATE()) <= :age_max";
                $params[':age_max'] = $filtres['age_max'];
            }
            
            if (!empty($filtres['genre'])) {
                $sql .= " AND c.genre_id = :genre";
                $params[':genre'] = $filtres['genre'];
            }
            
            if (!empty($filtres['experience_min'])) {
                $sql .= " AND (e.annee_fin - e.annee_debut) >= :exp_min";
                $params[':exp_min'] = $filtres['experience_min'];
            }
            
            if (!empty($filtres['experience_max'])) {
                $sql .= " AND (e.annee_fin - e.annee_debut) <= :exp_max";
                $params[':exp_max'] = $filtres['experience_max'];
            }
            
            if (!empty($filtres['proximite'])) {
                $sql .= " AND c.proximite_id = :proximite";
                $params[':proximite'] = $filtres['proximite'];
            }
            
            if (!empty($filtres['diplome_superieur'])) {
                if ($filtres['diplome_superieur'] === 'superieur') {
                    $sql .= " AND td.niveau >= :niveau_diplome";
                    $params[':niveau_diplome'] = 3; // Niveau licence et plus
                } elseif ($filtres['diplome_superieur'] === 'inferieur') {
                    $sql .= " AND td.niveau < :niveau_diplome";
                    $params[':niveau_diplome'] = 3; // En dessous de licence
                }
            }
        }
        
        $sql .= " GROUP BY c.id, cd.candidat_id
                ORDER BY cv.date_candidature DESC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function getGenres() {
        $sql = "SELECT * FROM genres ORDER BY libelle";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function getNiveauxDiplomes() {
        $sql = "SELECT libelle FROM types_diplomes";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function getLastCandidatureId($candidat_id, $poste_id) {
    $sql = "SELECT id FROM candidatures WHERE candidat_id = :candidat_id AND poste_id = :poste_id ORDER BY id DESC LIMIT 1";
    $stmt = $this->db->prepare($sql);
    $stmt->execute([':candidat_id' => $candidat_id, ':poste_id' => $poste_id]);
    $result = $stmt->fetch(\PDO::FETCH_ASSOC);
    return $result ? $result['id'] : null;
}

public function getCandidatsIdByCandidatureId($candidature_id) {
    $sql = "SELECT candidat_id FROM candidatures WHERE id = :candidature_id";
    $stmt = $this->db->prepare($sql);
    $stmt->execute([':candidature_id' => $candidature_id]);
    $result = $stmt->fetch(\PDO::FETCH_ASSOC);
    return $result ? $result['candidat_id'] : null;
}

public function getTestByPosteId($poste_id) {
    $sql = "SELECT t.id FROM tests_qcm AS t JOIN profils as p ON t.profil_id = p.id WHERE p.poste_id = :poste_id LIMIT 1";
    $stmt = $this->db->prepare($sql);
    $stmt->execute([':poste_id' => $poste_id]);
    $result = $stmt->fetch(\PDO::FETCH_ASSOC);
    return $result ?: null;
}
}
?>