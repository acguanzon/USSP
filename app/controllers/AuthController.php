<?php

require_once __DIR__ . '/../models/User.php';

class AuthController {
    private $userModel;
    
    public function __construct() {
        $this->userModel = new User();
    }
    
    /**
     * Show login page
     */
    public function showLogin() {
        if (User::isLoggedIn()) {
            $this->redirect();
        }
        require_once __DIR__ . '/../views/auth/login.php';
    }
    
    /**
     * Show registration page
     */
    public function showRegister() {
        if (User::isLoggedIn()) {
            $this->redirect();
        }
        require_once __DIR__ . '/../views/auth/register.php';
    }
    
    /**
     * Process login
     */
    public function login() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . SITE_URL . '/login');
            exit;
        }
        
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';
        
        $user = $this->userModel->login($email, $password);
        
        if ($user) {
            $this->redirect();
        } else {
            $_SESSION['error'] = 'Invalid email or password';
            header('Location: ' . SITE_URL . '/login');
            exit;
        }
    }
    
    /**
     * Process registration
     */
    public function register() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . SITE_URL . '/register');
            exit;
        }
        
        $name = $_POST['name'] ?? '';
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';
        $membershipTier = $_POST['membership_tier'] ?? 'blue';
        
        // Validation
        if (empty($name) || empty($email) || empty($password)) {
            $_SESSION['error'] = 'All fields are required';
            header('Location: ' . SITE_URL . '/register');
            exit;
        }
        
        if ($password !== $confirmPassword) {
            $_SESSION['error'] = 'Passwords do not match';
            header('Location: ' . SITE_URL . '/register');
            exit;
        }
        
        if (strlen($password) < 6) {
            $_SESSION['error'] = 'Password must be at least 6 characters';
            header('Location: ' . SITE_URL . '/register');
            exit;
        }
        
        // Check if email already exists
        if ($this->userModel->getUserByEmail($email)) {
            $_SESSION['error'] = 'Email already registered';
            header('Location: ' . SITE_URL . '/register');
            exit;
        }
        
        // Register user
        $userId = $this->userModel->register($email, $password, $name, 'student', $membershipTier);
        
        if ($userId) {
            // Auto login after registration
            $this->userModel->login($email, $password);
            header('Location: ' . SITE_URL . '/student/dashboard');
            exit;
        } else {
            $_SESSION['error'] = 'Registration failed. Please try again.';
            header('Location: ' . SITE_URL . '/register');
            exit;
        }
    }
    
    /**
     * Logout
     */
    public function logout() {
        User::logout();
        header('Location: ' . SITE_URL . '/login');
        exit;
    }
    
    /**
     * Redirect to appropriate dashboard
     */
    private function redirect() {
        if (User::isAdmin()) {
            header('Location: ' . SITE_URL . '/admin/dashboard');
        } else {
            header('Location: ' . SITE_URL . '/student/dashboard');
        }
        exit;
    }
}
