<?php

require_once __DIR__ . '/Database.php';

class User {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance();
    }
    
    /**
     * Register a new user
     */
    public function register($email, $password, $name, $role = 'student', $membershipTier = 'blue', $contactNumber = null, $membershipExpiry = null) {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        
        $sql = "INSERT INTO users (email, password, name, role, membership_tier, contact_number, membership_expiry, created_at) 
                VALUES (?, ?, ?, ?, ?, ?, ?, NOW())";
        
        try {
            $this->db->query($sql, [$email, $hashedPassword, $name, $role, $membershipTier, $contactNumber, $membershipExpiry]);
            return $this->db->lastInsertId();
        } catch (PDOException $e) {
            return false;
        }
    }
    
    /**
     * Login user
     */
    public function login($email, $password) {
        $sql = "SELECT * FROM users WHERE email = ?";
        $user = $this->db->fetch($sql, [$email]);
        
        if ($user && password_verify($password, $user['password'])) {
            // Start session and store user data
            if (session_status() === PHP_SESSION_NONE) {
                session_start();
            }
            
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_role'] = $user['role'];
            $_SESSION['membership_tier'] = $user['membership_tier'];
            $_SESSION['membership_expiry'] = $user['membership_expiry'] ?? null;
            
            return $user;
        }
        
        return false;
    }
    
    /**
     * Get user by ID
     */
    public function getUserById($id) {
        $sql = "SELECT id, email, name, role, membership_tier, membership_expiry, contact_number, created_at FROM users WHERE id = ?";
        return $this->db->fetch($sql, [$id]);
    }
    
    /**
     * Get user by email
     */
    public function getUserByEmail($email) {
        $sql = "SELECT id, email, name, role, membership_tier, created_at FROM users WHERE email = ?";
        return $this->db->fetch($sql, [$email]);
    }
    
    /**
     * Check if user is logged in
     */
    public static function isLoggedIn() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        return isset($_SESSION['user_id']);
    }
    
    /**
     * Check if user is admin
     */
    public static function isAdmin() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
    }
    
    /**
     * Get current user's membership tier (checks expiry)
     */
    public static function getMembershipTier() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        // Check if membership has expired
        if (isset($_SESSION['membership_expiry']) && !empty($_SESSION['membership_expiry'])) {
            $expiryDate = new DateTime($_SESSION['membership_expiry']);
            $today = new DateTime();
            
            if ($today > $expiryDate) {
                return 'blue'; // Downgrade to default tier if expired
            }
        }
        
        return $_SESSION['membership_tier'] ?? 'blue';
    }
    
    /**
     * Logout user
     */
    public static function logout() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        session_destroy();
    }
    
    /**
     * Get all students
     */
    public function getAllStudents() {
        $sql = "SELECT id, email, contact_number, name, membership_tier, membership_expiry, created_at FROM users WHERE role = 'student' ORDER BY created_at DESC";
        return $this->db->fetchAll($sql);
    }
    
    /**
     * Update membership tier
     */
    public function updateMembershipTier($userId, $tier) {
        $sql = "UPDATE users SET membership_tier = ? WHERE id = ?";
        $this->db->query($sql, [$tier, $userId]);
        return true;
    }
    
    /**
     * Update student details
     */
    public function updateStudent($id, $name, $email, $contactNumber, $membershipTier, $membershipExpiry) {
        $sql = "UPDATE users SET name = ?, email = ?, contact_number = ?, membership_tier = ?, membership_expiry = ? WHERE id = ?";
        $this->db->query($sql, [$name, $email, $contactNumber, $membershipTier, $membershipExpiry, $id]);
        return true;
    }

    /**
     * Get user's effective tier (checking expiry)
     */
    public function getEffectiveTier($userId) {
        $user = $this->getUserById($userId);
        if (!$user) return 'blue'; // Default fallback
        
        $expiry = $user['membership_expiry'];
        $tier = $user['membership_tier'];
        
        if ($expiry) {
            $expiryDate = new DateTime($expiry);
            $today = new DateTime();
            
            if ($today > $expiryDate) {
                return 'blue'; // Downgrade if expired
            }
        }
        
        return $tier;
    }
    
    /**
     * Delete user
     */
    public function deleteUser($userId) {
        $sql = "DELETE FROM users WHERE id = ?";
        $this->db->query($sql, [$userId]);
        return true;
    }
}
