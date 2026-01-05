<?php

namespace App\Models;

use App\Core\Model;
use PDO;

class Site extends Model {
    
    public function getAll() {
        $stmt = $this->db->query("SELECT * FROM sites ORDER BY created_at DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create($data) {
        $stmt = $this->db->prepare("INSERT INTO sites (name, address, risk_level) VALUES (:name, :address, :risk_level)");
        return $stmt->execute([
            ':name' => $data['name'],
            ':address' => $data['address'],
            ':risk_level' => $data['risk_level']
        ]);
    }
}
