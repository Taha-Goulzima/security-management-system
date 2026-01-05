<?php

namespace App\Models;

use App\Core\Model;
use PDO;

class Attendance extends Model {
    
    public function getByAssignmentId($assignmentId) {
        $stmt = $this->db->prepare("SELECT * FROM attendance WHERE assignment_id = :aid");
        $stmt->execute([':aid' => $assignmentId]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function checkIn($assignmentId) {
        $stmt = $this->db->prepare("INSERT INTO attendance (assignment_id, check_in) VALUES (:aid, NOW())");
        return $stmt->execute([':aid' => $assignmentId]);
    }

    public function checkOut($assignmentId) {
        // Find the record
        $stmt = $this->db->prepare("UPDATE attendance SET check_out = NOW() WHERE assignment_id = :aid");
        return $stmt->execute([':aid' => $assignmentId]);
    }
}
