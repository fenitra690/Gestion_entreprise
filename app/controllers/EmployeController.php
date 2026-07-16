<?php

namespace app\controllers;

use Flight;
use PDO;
use app\models\EmployeModel;
 
class EmployeController {
    protected $db;
    protected $employeModel; 

    public function __construct() {
        $config = require __DIR__ . '/../config/config.php';
        $this->db = new PDO(
            'mysql:host=' . $config['database']['host'] . ';dbname=' . $config['database']['dbname'],
            $config['database']['user'],
            $config['database']['password']
        );
        $this->db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $this->employeModel = new EmployeModel(Flight::db());
    }

    /**
     * Endpoint pour embaucher un candidat
     * Reçoit l'ID du candidat et l'ID du poste via GET ou POST
     * URL: /embaucher?candidat_id=X&poste_id=Y
     */
    public function embaucher() {
        try {
            // Récupérer les paramètres
            $candidatId = $_REQUEST['candidat_id'] ?? null;
            $posteId = $_REQUEST['poste_id'] ?? null;

            // Validation des paramètres
            if (!$candidatId) {
                throw new \Exception("ID du candidat manquant");
            }

            if (!$posteId) {
                throw new \Exception("ID du poste manquant");
            }

            // Vérifier que le candidat existe
            $stmt = $this->db->prepare("SELECT * FROM candidats WHERE id = ?");
            $stmt->execute([$candidatId]);
            $candidat = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$candidat) {
                throw new \Exception("Candidat non trouvé");
            }

            // Vérifier que le poste existe
            $stmt = $this->db->prepare("SELECT * FROM postes WHERE id = ?");
            $stmt->execute([$posteId]);
            $poste = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$poste) {
                throw new \Exception("Poste non trouvé");
            }

            // Vérifier si le candidat n'est pas déjà employé
            $stmt = $this->db->prepare("SELECT * FROM employes WHERE utilisateur_id = ?");
            $stmt->execute([$candidat['utilisateur_id']]);
            $employeExistant = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($employeExistant) {
                throw new \Exception("Ce candidat est déjà employé");
            }

            // Créer l'employé
            $employeId = $this->creerEmploye($candidatId, $posteId);

            if ($employeId) {
                // Redirection vers la page de détails de l'employé
                header('Location: /employes/show/' . $employeId);
                exit;
            } else {
                throw new \Exception("Erreur lors de la création de l'employé");
            }

        } catch (\Exception $e) {
            // Redirection avec message d'erreur
            header('Location: /admin/validation?error=' . urlencode($e->getMessage()));
            exit;
        }
    }
 
    /**
     * Fonction pour créer un employé à partir d'un candidat
     */
    private function creerEmploye($candidatId, $posteId) {
        try {
            // Récupérer les informations du candidat
            $stmt = $this->db->prepare("
                SELECT c.*, u.nom, u.prenom, u.email
                FROM candidats c
                JOIN utilisateurs u ON c.utilisateur_id = u.id
                WHERE c.id = ?
            ");
            $stmt->execute([$candidatId]);
            $candidat = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$candidat) {
                return false;
            }

            // Insérer dans la table employes
            $stmt = $this->db->prepare("
                INSERT INTO employes (utilisateur_id, poste_id, date_embauche)
                VALUES (?, ?, CURDATE())
            ");
            $result = $stmt->execute([$candidat['utilisateur_id'], $posteId]);

            if ($result) {
                $employeId = $this->db->lastInsertId();

                // Mettre à jour le statut de la candidature si elle existe
                $stmt = $this->db->prepare("
                    UPDATE candidatures
                    SET statut_candidature_id = (SELECT id FROM statuts_candidature WHERE libelle = 'Accepté' LIMIT 1)
                    WHERE candidat_id = ? AND poste_id = ?
                ");
                $stmt->execute([$candidatId, $posteId]);

                return $employeId;
            }

            return false;

        } catch (\Exception $e) {
            error_log("Erreur lors de la création de l'employé: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Lister tous les employés
     */
    public function index() { 
        try {
            $stmt = $this->db->prepare("
                SELECT e.*, u.nom, u.prenom, u.email, p.titre as poste_titre,
                       d.nom as departement_nom
                FROM employes e
                JOIN utilisateurs u ON e.utilisateur_id = u.id
                JOIN postes p ON e.poste_id = p.id
                LEFT JOIN departements d ON p.departement_id = d.id
                ORDER BY e.date_embauche DESC
            ");
            $stmt->execute();
            $employes = $stmt->fetchAll(PDO::FETCH_ASSOC);

            Flight::render('employe/index', [
                'employes' => $employes
            ]);

        } catch (\Exception $e) {
            Flight::render('error', [
                'message' => 'Erreur lors de la récupération des employés: ' . $e->getMessage()
            ]);
        }
    }

    public function show($id) {
        try {
            // Requête principale pour les informations de base de l'employé
            $stmt = $this->db->prepare("
                SELECT 
                    e.*, 
                    u.nom, u.prenom, u.email, u.telephone, u.photo, u.date_creation as utilisateur_date_creation,
                    g.libelle as genre_libelle,
                    p.titre as poste_actuel_titre, p.description as poste_description,
                    p.salaire_min, p.salaire_max,
                    d.nom as departement_nom, d.description as departement_description,
                    se.libelle as statut_employe_libelle
                FROM employes e
                JOIN utilisateurs u ON e.utilisateur_id = u.id
                JOIN genres g ON u.genre_id = g.id
                LEFT JOIN postes p ON e.poste_id = p.id
                LEFT JOIN departements d ON p.departement_id = d.id
                LEFT JOIN statuts_employe se ON e.statut_employe_id = se.id
                WHERE e.id = ?
            ");
            $stmt->execute([$id]);
            $employe = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$employe) {
                Flight::render('error', ['message' => 'Employé non trouvé']);
                return;
            }

            // Historique des postes occupés par l'employé
            $stmtHistoriquePostes = $this->db->prepare("
                SELECT 
                    p.titre, p.description, 
                    d.nom as departement_nom,
                    p.salaire_min, p.salaire_max,
                    psh.date_changement,
                    sp.libelle as statut_poste_libelle,
                    u_changer.nom as utilisateur_changer_nom,
                    u_changer.prenom as utilisateur_changer_prenom
                FROM postes_statut_historique psh
                JOIN postes p ON psh.poste_id = p.id
                LEFT JOIN departements d ON p.departement_id = d.id
                JOIN statuts_poste sp ON psh.statut_poste_id = sp.id
                JOIN utilisateurs u_changer ON psh.utilisateur_id = u_changer.id
                WHERE p.id IN (
                    SELECT DISTINCT poste_id 
                    FROM employes 
                    WHERE utilisateur_id = ?
                )
                ORDER BY psh.date_changement DESC
            ");
            $stmtHistoriquePostes->execute([$employe['utilisateur_id']]);
            $historiquePostes = $stmtHistoriquePostes->fetchAll(PDO::FETCH_ASSOC);

            // Historique des statuts de l'employé
            $stmtHistoriqueStatuts = $this->db->prepare("
                SELECT 
                    esh.date_changement,
                    se.libelle as statut_libelle,
                    esh.commentaire,
                    u_changer.nom as utilisateur_changer_nom,
                    u_changer.prenom as utilisateur_changer_prenom
                FROM employes_statut_historique esh
                JOIN statuts_employe se ON esh.statut_employe_id = se.id
                JOIN utilisateurs u_changer ON esh.utilisateur_id = u_changer.id
                WHERE esh.employe_id = ?
                ORDER BY esh.date_changement DESC
            ");
            $stmtHistoriqueStatuts->execute([$id]);
            $historiqueStatuts = $stmtHistoriqueStatuts->fetchAll(PDO::FETCH_ASSOC);

            // Affiliations aux organismes sociaux
            $stmtAffiliations = $this->db->prepare("
                SELECT 
                    ao.*,
                    os.nom as organisme_nom, os.type_organisme, os.contact,
                    sa.libelle as statut_affiliation_libelle
                FROM affiliations_organisme ao
                JOIN organismes_sociaux os ON ao.organisme_id = os.id
                JOIN statuts_affiliation sa ON ao.statut_affiliation_id = sa.id
                WHERE ao.employe_id = ?
                ORDER BY ao.date_affiliation DESC
            ");
            $stmtAffiliations->execute([$id]);
            $affiliations = $stmtAffiliations->fetchAll(PDO::FETCH_ASSOC);

            // Historique des statuts des affiliations
            $stmtHistoriqueAffiliations = $this->db->prepare("
                SELECT 
                    ash.*,
                    sa.libelle as statut_affiliation_libelle,
                    u_changer.nom as utilisateur_changer_nom,
                    u_changer.prenom as utilisateur_changer_prenom
                FROM affiliations_statut_historique ash
                JOIN statuts_affiliation sa ON ash.statut_affiliation_id = sa.id
                JOIN utilisateurs u_changer ON ash.utilisateur_id = u_changer.id
                WHERE ash.affiliation_id IN (
                    SELECT id FROM affiliations_organisme WHERE employe_id = ?
                )
                ORDER BY ash.date_changement DESC
            ");
            $stmtHistoriqueAffiliations->execute([$id]);
            $historiqueAffiliations = $stmtHistoriqueAffiliations->fetchAll(PDO::FETCH_ASSOC);

            // Contrats d'essai (historique des contrats)
            $stmtContrats = $this->db->prepare("
                SELECT 
                    ce.*,
                    p.titre as poste_titre,
                    sc.libelle as statut_contrat_libelle
                FROM contrats_essai ce
                JOIN postes p ON ce.poste_id = p.id
                JOIN statuts_contrat sc ON ce.statut_contrat_id = sc.id
                WHERE ce.candidat_id IN (
                    SELECT id FROM candidats WHERE utilisateur_id = ?
                )
                ORDER BY ce.date_debut DESC
            ");
            $stmtContrats->execute([$employe['utilisateur_id']]);
            $contrats = $stmtContrats->fetchAll(PDO::FETCH_ASSOC);

            // Historique des statuts des contrats
            $stmtHistoriqueContrats = $this->db->prepare("
                SELECT 
                    csh.*,
                    sc.libelle as statut_contrat_libelle,
                    u_changer.nom as utilisateur_changer_nom,
                    u_changer.prenom as utilisateur_changer_prenom
                FROM contrats_essai_statut_historique csh
                JOIN statuts_contrat sc ON csh.statut_contrat_id = sc.id
                JOIN utilisateurs u_changer ON csh.utilisateur_id = u_changer.id
                WHERE csh.contrat_essai_id IN (
                    SELECT id FROM contrats_essai WHERE candidat_id IN (
                        SELECT id FROM candidats WHERE utilisateur_id = ?
                    )
                )
                ORDER BY csh.date_changement DESC
            ");
            $stmtHistoriqueContrats->execute([$employe['utilisateur_id']]);
            $historiqueContrats = $stmtHistoriqueContrats->fetchAll(PDO::FETCH_ASSOC);

            // Candidatures de l'employé (avant embauche)
            $stmtCandidatures = $this->db->prepare("
                SELECT 
                    c.*,
                    p.titre as poste_titre,
                    sc.libelle as statut_candidature_libelle,
                    c.score
                FROM candidatures c
                JOIN postes p ON c.poste_id = p.id
                JOIN statuts_candidature sc ON c.statut_candidature_id = sc.id
                WHERE c.candidat_id IN (
                    SELECT id FROM candidats WHERE utilisateur_id = ?
                )
                ORDER BY c.date_candidature DESC
            ");
            $stmtCandidatures->execute([$employe['utilisateur_id']]);
            $candidatures = $stmtCandidatures->fetchAll(PDO::FETCH_ASSOC);

            // Historique des statuts des candidatures
            $stmtHistoriqueCandidatures = $this->db->prepare("
                SELECT 
                    csh.*,
                    sc.libelle as statut_candidature_libelle,
                    u_changer.nom as utilisateur_changer_nom,
                    u_changer.prenom as utilisateur_changer_prenom
                FROM candidatures_statut_historique csh
                JOIN statuts_candidature sc ON csh.statut_candidature_id = sc.id
                JOIN utilisateurs u_changer ON csh.utilisateur_id = u_changer.id
                WHERE csh.candidature_id IN (
                    SELECT id FROM candidatures WHERE candidat_id IN (
                        SELECT id FROM candidats WHERE utilisateur_id = ?
                    )
                )
                ORDER BY csh.date_changement DESC
            ");
            $stmtHistoriqueCandidatures->execute([$employe['utilisateur_id']]);
            $historiqueCandidatures = $stmtHistoriqueCandidatures->fetchAll(PDO::FETCH_ASSOC);

            // Informations du candidat (diplômes, compétences, etc.)
            $stmtCandidat = $this->db->prepare("
                SELECT 
                    ca.*,
                    pr.ville as proximite_ville,
                    exp.annee_debut, exp.annee_fin, exp.poste as experience_poste, exp.lieu as experience_lieu
                FROM candidats ca
                LEFT JOIN proximites pr ON ca.proximite_id = pr.id
                LEFT JOIN experiences exp ON ca.experience_id = exp.id
                WHERE ca.utilisateur_id = ?
            ");


            $stmtCandidat->execute([$employe['utilisateur_id']]);
            $candidat = $stmtCandidat->fetch(PDO::FETCH_ASSOC);

            // Diplômes du candidat
            $stmtDiplomes = $this->db->prepare("
                SELECT 
                    cd.*,
                    td.libelle as type_diplome_libelle,
                    f.libelle as filiere_libelle,
                    m.libelle as mention_libelle
                FROM candidat_diplomes cd
                JOIN types_diplomes td ON cd.type_diplome_id = td.id
                JOIN filieres f ON cd.filiere_id = f.id
                LEFT JOIN mention m ON cd.mention_id = m.id
                WHERE cd.candidat_id = ?
                ORDER BY cd.annee_fin DESC
            ");

            // var_dump($candidat);

            if (!$candidat || !isset($candidat['id'])) {
                $candidat = ['id' => 1]; 
            }
            $stmtDiplomes->execute([$candidat['id']]);
            $diplomes = $stmtDiplomes->fetchAll(PDO::FETCH_ASSOC);

            // Compétences du candidat
            $stmtCompetences = $this->db->prepare("
                SELECT 
                    c.libelle as competence_libelle
                FROM candidat_competences cc
                JOIN competences c ON cc.competence_id = c.id
                WHERE cc.candidat_id = ?
            ");
            $stmtCompetences->execute([$candidat['id']]);
            $competences = $stmtCompetences->fetchAll(PDO::FETCH_ASSOC);

            Flight::render('employe/show', [
                'employe' => $employe,
                'historiquePostes' => $historiquePostes,
                'historiqueStatuts' => $historiqueStatuts,
                'affiliations' => $affiliations,
                'historiqueAffiliations' => $historiqueAffiliations,
                'contrats' => $contrats,
                'historiqueContrats' => $historiqueContrats,
                'candidatures' => $candidatures,
                'historiqueCandidatures' => $historiqueCandidatures,
                'candidat' => $candidat,
                'diplomes' => $diplomes,
                'competences' => $competences,
                'current_page' => 'employes'
            ]);

        } catch (\Exception $e) {
            Flight::render('error', [
                'message' => 'Erreur lors de la récupération des informations de l\'employé: ' . $e->getMessage()
            ]);
        }
    }

     public function index2() {
        $employes = $this->employeModel->getAllEmployes();
        $departements = $this->employeModel->getDepartements();
        $genres = $this->employeModel->getGenres();
        $typesUtilisateurs = $this->employeModel->getTypesUtilisateurs();
        
        Flight::render('admin/employes', [
            'employes' => $employes,
            'departements' => $departements,
            'genres' => $genres,
            'typesUtilisateurs' => $typesUtilisateurs,
            'current_page' => 'employes'
        ]);
    }
    
    public function assignerOrganismes($id) {
        try {
            // Vérifier si l'employé existe
            $employe = $this->employeModel->getEmployeById($id);
            
            if (!$employe) {
                Flight::json([
                    'success' => false,
                    'message' => 'Employé non trouvé avec ID: ' . $id
                ], 404);
                return;
            }

            // Assigner l'employé à tous les organismes sociaux
            $result = $this->employeModel->assignerATousLesOrganismes($id);

            if ($result) {
                Flight::json([
                    'success' => true,
                    'message' => 'Employé ' . $employe['nom'] . ' ' . $employe['prenom'] . ' assigné avec succès à tous les organismes sociaux'
                ]);
   
            } else {
                Flight::json([
                    'success' => false,
                    'message' => 'Erreur lors de l\'assignation aux organismes sociaux'
                ], 500);
            }

        } catch (\Exception $e) {
            Flight::json([
                'success' => false,
                'message' => 'Erreur: ' . $e->getMessage()
            ], 500);
        }
    }
    public function create() {
        $data = [
            'nom' => Flight::request()->data->nom,
            'prenom' => Flight::request()->data->prenom,
            'email' => Flight::request()->data->email,
            'mot_de_passe' => password_hash(Flight::request()->data->mot_de_passe, PASSWORD_DEFAULT),
            'genre_id' => Flight::request()->data->genre_id,
            'telephone' => Flight::request()->data->telephone,
            'photo' => 'default.png',
            'type_utilisateur_id' => Flight::request()->data->type_utilisateur_id,
            'date_embauche' => Flight::request()->data->date_embauche,
            'departement_id' => Flight::request()->data->departement_id ?: null
        ];
        
        // Validation des données
        if (empty($data['nom']) || empty($data['prenom']) || empty($data['email']) || empty(Flight::request()->data->mot_de_passe)) {
            Flight::json(['success' => false, 'message' => 'Tous les champs obligatoires doivent être remplis.'], 400);
            return;
        }
        
        if ($this->employeModel->createEmploye($data)) {
            Flight::json(['success' => true, 'message' => 'Employé créé avec succès.']);
        } else {
            Flight::json(['success' => false, 'message' => 'Erreur lors de la création de l\'employé.'], 500);
        }
    }
    
    public function update($id) {
        $data = [
            'nom' => Flight::request()->data->nom,
            'prenom' => Flight::request()->data->prenom,
            'email' => Flight::request()->data->email,
            'genre_id' => Flight::request()->data->genre_id,
            'telephone' => Flight::request()->data->telephone,
            'photo' => 'default.png',
            'type_utilisateur_id' => Flight::request()->data->type_utilisateur_id,
            'date_embauche' => Flight::request()->data->date_embauche,
            'departement_id' => Flight::request()->data->departement_id ?: null
        ];
        
        // Si un nouveau mot de passe est fourni
        if (!empty(Flight::request()->data->mot_de_passe)) {
            $data['mot_de_passe'] = password_hash(Flight::request()->data->mot_de_passe, PASSWORD_DEFAULT);
        }
        
        // Validation des données
        if (empty($data['nom']) || empty($data['prenom']) || empty($data['email'])) {
            Flight::json(['success' => false, 'message' => 'Tous les champs obligatoires doivent être remplis.'], 400);
            return;
        }
        
        if ($this->employeModel->updateEmploye($id, $data)) {
            Flight::json(['success' => true, 'message' => 'Employé modifié avec succès.']);
        } else {
            Flight::json(['success' => false, 'message' => 'Erreur lors de la modification de l\'employé.'], 500);
        }
    }
    
    public function delete($id) {
        if ($this->employeModel->deleteEmploye($id)) {
            Flight::json(['success' => true, 'message' => 'Employé supprimé avec succès.']);
        } else {
            Flight::json(['success' => false, 'message' => 'Erreur lors de la suppression de l\'employé.'], 500);
        }
    }
    
    public function get($id) {
        $employe = $this->employeModel->getEmployeById($id);
        
        if ($employe) {
            Flight::json(['success' => true, 'employe' => $employe]);
        } else {
            Flight::json(['success' => false, 'message' => 'Employé non trouvé.'], 404);
        }
    }
}
