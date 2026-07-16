<?php

namespace app\controllers;

use Flight;
use PDO;

class RecrutementController {

    protected $db;

    public function __construct() {
        $config = require __DIR__ . '/../config/config.php';
        $this->db = new PDO(
            'mysql:host=' . $config['database']['host'] . ';dbname=' . $config['database']['dbname'],
            $config['database']['user'],
            $config['database']['password']
        );
        $this->db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    }

    // List all postes with optional filter for validation status and expiration date
    public function index() {
        $stmt = $this->db->prepare("SELECT p.*, sp.libelle as validation_status FROM postes p
            JOIN statuts_poste as sp ON p.statut_poste_id = sp.id
            WHERE p.date_expiration IS NULL OR p.date_expiration > NOW()");
        $stmt->execute();
        $postes = $stmt->fetchAll(PDO::FETCH_ASSOC);
        Flight::render('recrutement/index', ['postes' => $postes]);
    }

    // Show form for creating or editing a poste
    public function form($id = null) {
        $poste = null;
        if ($id) {
            $stmt = $this->db->prepare("SELECT * FROM postes WHERE id = ?");
            $stmt->execute([$id]);
            $poste = $stmt->fetch(PDO::FETCH_ASSOC);
        }

        // Fetch options
        $stmt = $this->db->prepare("SELECT id, nom FROM departements");
        $stmt->execute();
        $departements = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $stmt = $this->db->prepare("SELECT id, libelle FROM statuts_poste");
        $stmt->execute();
        $statuts_poste = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Fetch existing postes for cloning dropdown only if creating new poste
        $existingPostes = [];
        if (!$id) {
            $stmt = $this->db->prepare("SELECT id, titre FROM postes ORDER BY date_creation DESC");
            $stmt->execute();
            $existingPostes = $stmt->fetchAll(PDO::FETCH_ASSOC);
        }

        Flight::render('recrutement/form', [
            'poste' => $poste,
            'departements' => $departements,
            'statuts_poste' => $statuts_poste,
            'existingPostes' => $existingPostes
        ]);
    }

    // Save poste (create or update) with expiration date
    public function save() {
        $data = Flight::request()->data;
        $id = $data->id ?? null;
        $clone_from = $data->clone_from ?? null;
        $titre = $data->titre;
        $description = $data->description;
        $departement_id = $data->departement_id;
        $salaire_min = $data->salaire_min;
        $salaire_max = $data->salaire_max;
        $statut_poste_id = $data->statut_poste_id;
        $date_expiration = $data->date_expiration ?? null;
        // Removed is_modele usage as per request
        //$is_modele = isset($data->is_modele) ? 1 : 0;
        $created_by = Flight::get('user')['id'] ?? 1; // Default to admin user

        if ($clone_from && !$id) {
            // Clone existing poste data
            $stmt = $this->db->prepare("SELECT * FROM postes WHERE id = ?");
            $stmt->execute([$clone_from]);
            $originalPoste = $stmt->fetch(PDO::FETCH_ASSOC);
            if ($originalPoste) {
                $titre = $originalPoste['titre'] . ' (Copie)';
                $description = $originalPoste['description'];
                $departement_id = $originalPoste['departement_id'];
                $salaire_min = $originalPoste['salaire_min'];
                $salaire_max = $originalPoste['salaire_max'];
                $statut_poste_id = $originalPoste['statut_poste_id'];
                $date_expiration = $originalPoste['date_expiration'] ?? null;
            }
        }

        if ($id) {
            $stmt = $this->db->prepare("UPDATE postes SET titre=?, description=?, departement_id=?, salaire_min=?, salaire_max=?, statut_poste_id=?, date_expiration=? WHERE id=?");
            $stmt->execute([$titre, $description, $departement_id, $salaire_min, $salaire_max, $statut_poste_id, $date_expiration, $id]);
            $action = 'UPDATE';
        } else {
            $stmt = $this->db->prepare("INSERT INTO postes (titre, description, departement_id, salaire_min, salaire_max, statut_poste_id, date_expiration, created_by) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$titre, $description, $departement_id, $salaire_min, $salaire_max, $statut_poste_id, $date_expiration, $created_by]);
            $id = $this->db->lastInsertId();
            $action = 'CREATE';
        }

        // Log history
        $stmt = $this->db->prepare("INSERT INTO postes_statut_historique (poste_id, statut_poste_id, utilisateur_id, commentaire) VALUES (?, ?, ?, ?)");
        $stmt->execute([$id, $statut_poste_id, $created_by, $action]);

        Flight::redirect('/recrutement');
    }

    // Validation by hierarchy (responsable -> direction)
    public function validate($id) {
        // Check if poste is expired
        $stmt = $this->db->prepare("SELECT date_expiration FROM postes WHERE id = ?");
        $stmt->execute([$id]);
        $poste = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($poste && $poste['date_expiration'] && strtotime($poste['date_expiration']) < time()) {
            Flight::redirect('/recrutement?error=expired');
            return;
        }

        $data = Flight::request()->data;
        $validation_status = $data->validation_status; // 'Validé' or 'Rejeté'
        $validated_by = Flight::get('user')['id'] ?? 1; // Default to admin user

        $stmt = $this->db->prepare("UPDATE postes SET validation_status=?, validated_by=? WHERE id=?");
        $stmt->execute([$validation_status, $validated_by, $id]);

        // Optionally log history here

        Flight::redirect('/recrutement');
    }

    // Clone an existing poste to create a new one
    public function clone($id) {
        $stmt = $this->db->prepare("SELECT * FROM postes WHERE id = ?");
        $stmt->execute([$id]);
        $originalPoste = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$originalPoste) {
            Flight::redirect('/recrutement');
            return;
        }

        // Create new poste data based on original
        $newPosteData = [
            'titre' => $originalPoste['titre'] . ' (Copie)',
            'description' => $originalPoste['description'],
            'departement_id' => $originalPoste['departement_id'],
            'salaire_min' => $originalPoste['salaire_min'],
            'salaire_max' => $originalPoste['salaire_max'],
            'statut_poste_id' => $originalPoste['statut_poste_id'],
            'created_by' => Flight::get('user')['id'] ?? 1
        ];

        // Insert new poste
        $stmt = $this->db->prepare("INSERT INTO postes (titre, description, departement_id, salaire_min, salaire_max, statut_poste_id, created_by) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute(array_values($newPosteData));
        $newId = $this->db->lastInsertId();

        // Log history
        $stmt = $this->db->prepare("INSERT INTO postes_statut_historique (poste_id, statut_poste_id, utilisateur_id, commentaire) VALUES (?, ?, ?, ?)");
        $stmt->execute([$newId, $newPosteData['statut_poste_id'], $newPosteData['created_by'], 'CLONE from poste ' . $id]);

        Flight::redirect('/recrutement');
    }

    // Show history of postes
    public function history() {
        $stmt = $this->db->prepare("SELECT * FROM postes_statut_historique ORDER BY date_changement DESC");
        $stmt->execute();
        $history = $stmt->fetchAll(PDO::FETCH_ASSOC);
        Flight::render('recrutement/history', ['history' => $history]);
    }

    // Show expired postes
    public function expired() {
        $stmt = $this->db->prepare("SELECT p.*, u1.nom as created_by_name, u2.nom as validated_by_name FROM postes p
            LEFT JOIN utilisateurs u1 ON p.created_by = u1.id
            LEFT JOIN utilisateurs u2 ON p.validated_by = u2.id
            WHERE p.date_expiration IS NOT NULL AND p.date_expiration < NOW()
            ORDER BY p.date_expiration DESC");
        $stmt->execute();
        $postes = $stmt->fetchAll(PDO::FETCH_ASSOC);
        Flight::render('recrutement/expired', ['postes' => $postes]);
    }

    // Show user's candidatures
    public function candidatures() {
        $user = Flight::get('user');
        if (!$user) {
            Flight::redirect('/recrutement?error=not_logged_in');
            return;
        }

        $stmt = $this->db->prepare("SELECT c.*, p.titre as poste_titre, p.description as poste_description, sc.libelle as statut_candidature
            FROM candidatures c
            JOIN postes p ON c.poste_id = p.id
            JOIN statuts_candidature sc ON c.statut_candidature_id = sc.id
            WHERE c.candidat_id = ?
            ORDER BY c.date_candidature DESC");
        $stmt->execute([$user['id']]);
        $candidatures = $stmt->fetchAll(PDO::FETCH_ASSOC);
        Flight::render('recrutement/candidatures', ['candidatures' => $candidatures]);
    }

    // Show all candidatures (for HR/admin)
    public function toutesCandidatures() {
        $stmt = $this->db->prepare("SELECT c.*, p.titre as poste_titre, p.description as poste_description,
            sc.libelle as statut_candidature, u.nom as candidat_nom, u.prenom as candidat_prenom, u.email as candidat_email
            FROM candidatures c
            JOIN postes p ON c.poste_id = p.id
            JOIN statuts_candidature sc ON c.statut_candidature_id = sc.id
            JOIN utilisateurs u ON c.candidat_id = u.id
            ORDER BY c.date_candidature DESC");
        $stmt->execute();
        $candidatures = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Fetch available statuses
        $stmt = $this->db->prepare("SELECT id, libelle FROM statuts_candidature");
        $stmt->execute();
        $statuts_candidature = $stmt->fetchAll(PDO::FETCH_ASSOC);

        Flight::render('recrutement/toutes-candidatures', [
            'candidatures' => $candidatures,
            'statuts_candidature' => $statuts_candidature
        ]);
    }

    // Update candidature status
    public function updateStatutCandidature($id) {
        $data = Flight::request()->data;
        $statut_candidature_id = $data->statut_candidature_id;

        if ($statut_candidature_id) {
            $stmt = $this->db->prepare("UPDATE candidatures SET statut_candidature_id = ? WHERE id = ?");
            $stmt->execute([$statut_candidature_id, $id]);
        }

        Flight::redirect('/recrutement/toutes-candidatures');
    }

    // Apply to a poste (for candidates)
    public function apply($id) {
        // Check if the poste is expired or not valid
        $stmt = $this->db->prepare("SELECT date_expiration, validation_status FROM postes WHERE id = ?");
        $stmt->execute([$id]);
        $poste = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$poste) {
            Flight::redirect('/recrutement?error=not_found');
            return;
        }

        if ($poste['date_expiration'] && strtotime($poste['date_expiration']) < time()) {
            Flight::redirect('/recrutement?error=expired');
            return;
        }

        if ($poste['validation_status'] !== 'Validé') {
            Flight::redirect('/recrutement?error=not_validated');
            return;
        }

        // Insert candidature record
        $user = Flight::get('user');
        if (!$user) {
            Flight::redirect('/recrutement?error=not_logged_in');
            return;
        }

        $stmt = $this->db->prepare("INSERT INTO candidatures (candidat_id, poste_id, statut_candidature_id, date_candidature) VALUES (?, ?, (SELECT id FROM statuts_candidature WHERE libelle = 'En attente' LIMIT 1), NOW())");
        $stmt->execute([$user['id'], $id]);

        Flight::redirect('/recrutement/candidatures');
    }
}
