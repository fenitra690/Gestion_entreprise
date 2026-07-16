<?php 

namespace App\Models;

use Flight;

class PosteModel {
    protected $db;

    public function __construct($db) {
        $this->db= $db; 
    }

    public function getAllPostes() {
        $sql = "SELECT p.*
                FROM postes p";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execut();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }
}

?>