<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Assignment;
use App\Models\Attendance;

class AgentController extends Controller {
    public function __construct() {
        if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'agent') {
            $this->redirect('/login');
        }
    }

    public function dashboard() {
        $assignmentModel = new Assignment();
        $attendanceModel = new Attendance();
        
        // Fetch real data
        $agentProfile = $assignmentModel->getAgentProfile($_SESSION['user_id']);
        $todayAssignment = $assignmentModel->getTodayAssignmentForUser($_SESSION['user_id']);
        
        $attendance = null;
        if ($todayAssignment) {
            $attendance = $attendanceModel->getByAssignmentId($todayAssignment['id']);
        }

        $data = [
            'agent_name' => $agentProfile['full_name'] ?? 'Agent',
            'today_assignment' => $todayAssignment ? [
                'id' => $todayAssignment['id'],
                'site' => $todayAssignment['site_name'],
                'shift' => $todayAssignment['shift_name'] . ' (' . substr($todayAssignment['start_time'], 0, 5) . ' - ' . substr($todayAssignment['end_time'], 0, 5) . ')',
                'address' => $todayAssignment['address'],
                'status' => $todayAssignment['status']
            ] : null,
            'attendance' => $attendance
        ];

        $this->view('agent/dashboard', $data);
    }

    public function checkIn() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $assignmentId = $_POST['assignment_id'];
            $attendanceModel = new Attendance();
            $attendanceModel->checkIn($assignmentId);
            $this->redirect('/agent/dashboard');
        }
    }

    public function checkOut() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $assignmentId = $_POST['assignment_id'];
            $attendanceModel = new Attendance();
            $attendanceModel->checkOut($assignmentId);
            $this->redirect('/agent/dashboard');
        }
    }
}
