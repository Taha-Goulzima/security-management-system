<?php

namespace App\Models;

use App\Core\Model;
use PDO;

class Shift extends Model {
    public function getAll() {
        $stmt = $this->db->query("SELECT * FROM shifts");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
