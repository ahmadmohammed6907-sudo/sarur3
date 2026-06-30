<?php

namespace App\Models;

use Config\Database;
use PDO;

class Project {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function getAll($limit = 10) {
        $stmt = $this->db->prepare("SELECT p.*, u.full_name as client_name FROM projects p JOIN users u ON p.client_id = u.id WHERE p.status = 'open' ORDER BY p.created_at DESC LIMIT ?");
        $stmt->bindValue(1, $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function find($id) {
        $stmt = $this->db->prepare("SELECT p.*, u.full_name as client_name FROM projects p JOIN users u ON p.client_id = u.id WHERE p.id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
}
