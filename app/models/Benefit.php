<?php

require_once __DIR__ . '/Database.php';

class Benefit {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance();
    }
    
    /**
     * Create a new benefit
     */
    public function create($title, $description, $allowedTiers = 'all') {
        $sql = "INSERT INTO benefits (title, description, allowed_tiers, created_at) 
                VALUES (?, ?, ?, NOW())";
        
        $this->db->query($sql, [$title, $description, $allowedTiers]);
        return $this->db->lastInsertId();
    }
    
    /**
     * Get all benefits
     */
    public function getAll() {
        $sql = "SELECT * FROM benefits ORDER BY created_at DESC";
        return $this->db->fetchAll($sql);
    }
    
    /**
     * Get benefits for specific membership tier
     */
    public function getByTier($tier) {
        $sql = "SELECT * FROM benefits WHERE allowed_tiers = 'all' OR FIND_IN_SET(?, allowed_tiers) > 0 ORDER BY created_at DESC";
        return $this->db->fetchAll($sql, [$tier]);
    }
    
    /**
     * Get benefit by ID
     */
    public function getById($id) {
        $sql = "SELECT * FROM benefits WHERE id = ?";
        return $this->db->fetch($sql, [$id]);
    }
    
    /**
     * Update benefit
     */
    public function update($id, $title, $description, $allowedTiers = 'all') {
        $sql = "UPDATE benefits SET title = ?, description = ?, allowed_tiers = ? WHERE id = ?";
        $this->db->query($sql, [$title, $description, $allowedTiers, $id]);
        return true;
    }
    
    /**
     * Delete benefit
     */
    public function delete($id) {
        $sql = "DELETE FROM benefits WHERE id = ?";
        $this->db->query($sql, [$id]);
        return true;
    }
    
    /**
     * Check if user can access benefit
     */
    public function canAccess($benefitId, $userTier) {
        $benefit = $this->getById($benefitId);
        if (!$benefit) return false;
        
        if ($benefit['allowed_tiers'] === 'all') return true;
        
        $allowedTiers = explode(',', $benefit['allowed_tiers']);
        return in_array($userTier, $allowedTiers);
    }
}
