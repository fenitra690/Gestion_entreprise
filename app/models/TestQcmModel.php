<?php

namespace app\models;

use Flight;

class TestQcmModel {
    protected $db;  

    // Only one constructor, receives PDO or compatible object
    public function __construct($db) {
        $this->db = $db;
    }
    
    public function insert($titre, $profil_id, $description) {
        $stmt = $this->db->prepare("INSERT INTO tests_qcm (titre, profil_id, description) VALUES (?, ?, ?)");
        return $stmt->execute([$titre, $profil_id, $description]);
    }

    public function getAll() {
        $stmt = $this->db->prepare("SELECT * FROM tests_qcm");
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }


    public function insertQcmTestPassages($candidat_id, $test_id, $date_passage, $score) {
        $stmt = $this->db->prepare(
            "INSERT INTO tests_qcm_passages (candidat_id, test_id, date_passage, score) VALUES (?, ?, ?, ?)"
        );
        return $stmt->execute([$candidat_id, $test_id, $date_passage, $score]);
    }

    public function getLastInsertId() {
        return $this->db->lastInsertId();
    }

    public function insertResponseQcmCandidats($candidat_id, $question_id, $passage_id, $reponse_donnee, $est_correct) {
        $stmt = $this->db->prepare(
            "INSERT INTO reponses_qcm_candidats (candidat_id, question_id, passage_id, reponse_donnee, est_correct) VALUES (?, ?, ?, ?, ?)"
        );
        return $stmt->execute([$candidat_id, $question_id, $passage_id, $reponse_donnee, $est_correct]);
    }

    public function getPassageIdByCandidatAndTest($candidat_id, $test_id) {
        $stmt = $this->db->prepare(
            "SELECT id FROM tests_qcm_passages WHERE candidat_id = ? AND test_id = ? ORDER BY date_passage DESC LIMIT 1"
        );
        $stmt->execute([$candidat_id, $test_id]);
        return $stmt->fetch(\PDO::FETCH_ASSOC)['id'];
    }

    public function updateTestScore($passage_id, $score) {
        $stmt = $this->db->prepare(
            "UPDATE tests_qcm_passages SET score = ? WHERE id = ?"
        );
        return $stmt->execute([$score, $passage_id]);
    }

    public function insertQuestion($test_id, $enonce, $reponses_possibles, $reponse_valide) {
    $stmt = $this->db->prepare(
        "INSERT INTO questions_qcm (test_id, enonce, reponses_possibles, reponse_valide) VALUES (?, ?, ?, ?)"
    );
    return $stmt->execute([$test_id, $enonce, $reponses_possibles, $reponse_valide]);
}

    public function getAllQuestionsByTestId($test_id) {
        $stmt = $this->db->prepare(
            "SELECT * FROM questions_qcm WHERE test_id = ?"
        );
        $stmt->execute([$test_id]);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }
    //Get tests by ID
    public function getById($id) {
        $stmt = $this->db->prepare("SELECT * FROM tests_qcm WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }

    
public function getAllQuestions() {
    $stmt = $this->db->prepare("SELECT * FROM questions_qcm");
    $stmt->execute();
    return $stmt->fetchAll(\PDO::FETCH_ASSOC);
}



//GET PASSAGE BY Candidature_id
public function getPassagesByCandidature_id($candidature_id) {
    $stmt = $this->db->prepare("SELECT id FROM tests_qcm_passages WHERE candidature_id = ? ORDER BY id DESC LIMIT 1");
    $stmt->execute([$candidature_id]);
    $row = $stmt->fetch(\PDO::FETCH_ASSOC);
    return $row ? $row['id'] : null;
}



}

