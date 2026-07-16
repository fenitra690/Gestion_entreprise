<?php
namespace App\Models;

use Flight;

class UserModel {
    protected $db;
    
    public function __construct($db) {
        $this->db = $db;
    } 
    
    public function createUser($nom, $prenom, $email, $password, $genre_id, $telephone = null, $type_utilisateur_id = 4) {
        $photo = './assets/img/default.png'; 
        
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        
        $sql = "INSERT INTO utilisateurs (nom, prenom, email, mot_de_passe, genre_id, type_utilisateur_id, telephone, photo) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$nom, $prenom, $email, $hashedPassword, $genre_id, $type_utilisateur_id, $telephone, $photo]);
    }
    
    public function getUserByEmail($email) {
        $sql = "SELECT * FROM utilisateurs WHERE email = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$email]);
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }
    
    public function verifyUser($email, $password) {
        $user = $this->getUserByEmail($email);
        
        if ($user && password_verify($password, $user['mot_de_passe'])) {
            return $user;
        }
        
        return false;
    }

    public function getAllUsersWithDetails() {
        $sql = "SELECT u.*, t.libelle as type_utilisateur, g.libelle as genre 
                FROM utilisateurs u 
                LEFT JOIN types_utilisateurs t ON u.type_utilisateur_id = t.id 
                LEFT JOIN genres g ON u.genre_id = g.id 
                ORDER BY u.date_creation DESC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }
}