<?php

namespace App\Models;

use App\Core\Model;
use PDO;

class Agent extends Model {
    
    public function getAll() {
        $sql = "SELECT agents.*, users.email, users.role 
                FROM agents 
                JOIN users ON agents.user_id = users.id 
                ORDER BY agents.created_at DESC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function createWithUser($data) {
        try {
            $this->db->beginTransaction();

            // 1. Create User
            $stmtUser = $this->db->prepare("INSERT INTO users (email, password, role) VALUES (:email, :password, 'agent')");
            $stmtUser->execute([
                ':email' => $data['email'],
                ':password' => password_hash($data['password'], PASSWORD_DEFAULT)
            ]);
            $userId = $this->db->lastInsertId();

            // 2. Create Agent Profile
            $stmtAgent = $this->db->prepare("INSERT INTO agents (user_id, full_name, cin, phone, status) VALUES (:user_id, :full_name, :cin, :phone, :status)");
            $stmtAgent->execute([
                ':user_id' => $userId,
                ':full_name' => $data['full_name'],
                ':cin' => $data['cin'],
                ':phone' => $data['phone'],
                ':status' => $data['status'] ?? 'active'
            ]);

            $this->db->commit();
            return true;
        } catch (\Exception $e) {
            $this->db->rollBack();
            // Log error or rethrow
            return false;
        }
    }
}
