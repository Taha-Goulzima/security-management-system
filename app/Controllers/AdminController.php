<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Agent;
use App\Models\Site;
use App\Models\Assignment;
use App\Models\Shift;

class AdminController extends Controller {
    public function __construct() {
        if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
            $this->redirect('/login');
        }
    }

    public function dashboard() {
        $data = [
            'total_agents' => 12,
            'active_sites' => 5,
            'today_shifts' => 8,
            'pending_assignments' => 3
        ];
        $this->view('admin/dashboard', $data);
    }

    public function indexAgents() {
        $agentModel = new Agent();
        $agents = $agentModel->getAll();
        $this->view('admin/agents/index', ['agents' => $agents]);
    }

    public function createAgent() {
        $this->view('admin/agents/create');
    }

    public function storeAgent() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'full_name' => $_POST['full_name'],
                'cin' => $_POST['cin'],
                'email' => $_POST['email'],
                'phone' => $_POST['phone'],
                'password' => $_POST['password'],
                'status' => $_POST['status']
            ];

            $agentModel = new Agent();
            if ($agentModel->createWithUser($data)) {
                $this->redirect('/admin/agents');
            } else {
                $this->view('admin/agents/create', ['error' => 'Failed to create agent. Email or CIN might be duplicate.']);
            }
        }
    }

    // Site Management
    public function indexSites() {
        $siteModel = new Site();
        $sites = $siteModel->getAll();
        $this->view('admin/sites/index', ['sites' => $sites]);
    }

    public function createSite() {
        $this->view('admin/sites/create');
    }

    public function storeSite() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'name' => $_POST['name'],
                'address' => $_POST['address'],
                'risk_level' => $_POST['risk_level']
            ];

            $siteModel = new Site();
            if ($siteModel->create($data)) {
                $this->redirect('/admin/sites');
            } else {
                $this->view('admin/sites/create', ['error' => 'Failed to add site.']);
            }
        }
    }

    // Assignment Management
    public function assignments() {
        $assignmentModel = new Assignment();
        $assignments = $assignmentModel->getAll();
        $this->view('admin/assignments/index', ['assignments' => $assignments]);
    }

    public function createAssignment() {
        $agentModel = new Agent();
        $siteModel = new Site();
        $shiftModel = new Shift();

        $data = [
            'agents' => $agentModel->getAll(),
            'sites' => $siteModel->getAll(),
            'shifts' => $shiftModel->getAll()
        ];

        $this->view('admin/assignments/create', $data);
    }

    public function storeAssignment() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'agent_id' => $_POST['agent_id'],
                'site_id' => $_POST['site_id'],
                'shift_id' => $_POST['shift_id'],
                'date' => $_POST['date']
            ];

            $assignmentModel = new Assignment(); // Fixed variable name from siteModel
            if ($assignmentModel->create($data)) {
                $this->redirect('/admin/assignments');
            } else {
                $this->redirect('/admin/assignments/create?error=Failed');
            }
        }
    }
}
