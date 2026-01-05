<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\User;

class AuthController extends Controller {
    public function login() {
        // If already logged in, redirect based on role
        if (isset($_SESSION['user_id'])) {
            $this->redirectDashboard($_SESSION['role']);
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = $_POST['email'];
            $password = $_POST['password'];

            $userModel = new User();
            $user = $userModel->findByEmail($email);

            if ($user && password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['role'] = $user['role'];
                $_SESSION['email'] = $user['email'];

                $this->redirectDashboard($user['role']);
            } else {
                $this->view('auth/login', ['error' => 'Invalid credentials']);
            }
        } else {
            $this->view('auth/login');
        }
    }

    public function logout() {
        session_destroy();
        $this->redirect('/login');
    }

    private function redirectDashboard($role) {
        if ($role === 'admin') {
            $this->redirect('/admin/dashboard');
        } else {
            $this->redirect('/agent/dashboard');
        }
    }
}
