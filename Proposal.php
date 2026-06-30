<?php

namespace App\Models;

use Config\Database;
use PDO;

class Proposal {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function create($data) {
        $sql = "INSERT INTO proposals (id, project_id, freelancer_id, bid_amount, cover_letter, status) VALUES (?, ?, ?, ?, ?, 'pending')";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            bin2hex(random_bytes(18)),
            $data['project_id'],
            $data['freelancer_id'],
            $data['bid_amount'],
            $data['cover_letter']
        ]);
    }
}
