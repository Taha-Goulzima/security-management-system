<?php

namespace App\Models;

use App\Core\Model;
use PDO;

class Assignment extends Model {
    
    public function getAll() {
        $sql = "SELECT a.*, ag.full_name as agent_name, s.name as site_name, sh.name as shift_name, sh.start_time, sh.end_time 
                FROM assignments a
                JOIN agents ag ON a.agent_id = ag.id
                JOIN sites s ON a.site_id = s.id
                JOIN shifts sh ON a.shift_id = sh.id
                ORDER BY a.date DESC, sh.start_time ASC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create($data) {
        // Simple check to prevent double booking (Optional but good)
        // For now just insert
        $stmt = $this->db->prepare("INSERT INTO assignments (agent_id, site_id, shift_id, date) VALUES (:agent_id, :site_id, :shift_id, :date)");
        return $stmt->execute([
            ':agent_id' => $data['agent_id'],
            ':site_id' => $data['site_id'],
            ':shift_id' => $data['shift_id'],
            ':date' => $data['date']
        ]);
    }

    public function getTodayAssignmentForUser($userId) {
        $today = date('Y-m-d');
        $sql = "SELECT a.*, s.name as site_name, s.address, sh.name as shift_name, sh.start_time, sh.end_time
                FROM assignments a
                JOIN agents ag ON a.agent_id = ag.id
                JOIN sites s ON a.site_id = s.id
                JOIN shifts sh ON a.shift_id = sh.id
                WHERE ag.user_id = :user_id AND a.date = :date
                LIMIT 1";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':user_id' => $userId, ':date' => $today]);
        return $stmt->fetch(PDO::FETCH_ASSOC);       
    }

    public function getAgentProfile($userId) {
        $stmt = $this->db->prepare("SELECT * FROM agents WHERE user_id = :user_id");
        $stmt->execute([':user_id' => $userId]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
