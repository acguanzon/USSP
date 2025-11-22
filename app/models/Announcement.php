<?php

require_once __DIR__ . '/Database.php';

class Announcement {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance();
    }
    
    /**
     * Create a new announcement
     */
    public function create($title, $content, $priority = 'normal', $allowedTiers = 'all') {
        $sql = "INSERT INTO announcements (title, content, priority, allowed_tiers, created_at) 
                VALUES (?, ?, ?, ?, NOW())";
        
        $this->db->query($sql, [$title, $content, $priority, $allowedTiers]);
        return $this->db->lastInsertId();
    }
    
    /**
     * Get all announcements
     */
    public function getAll() {
        $sql = "SELECT * FROM announcements ORDER BY created_at DESC";
        return $this->db->fetchAll($sql);
    }
    
    /**
     * Get recent announcements (optionally filtered by membership tier)
     */
    public function getRecent($limit = 5, $membershipTier = null) {
        $sql = "SELECT * FROM announcements ORDER BY created_at DESC LIMIT ?";
        $stmt = $this->db->getConnection()->prepare($sql);
        $stmt->execute([$limit]);
        $announcements = $stmt->fetchAll();
        
        // Filter by membership tier if provided
        if ($membershipTier) {
            $announcements = array_filter($announcements, function($announcement) use ($membershipTier) {
                $allowedTiers = $announcement['allowed_tiers'] ?? 'all';
                
                if ($allowedTiers === 'all' || empty($allowedTiers)) {
                    return true;
                }
                
                $allowedTiersArray = explode(',', $allowedTiers);
                return in_array($membershipTier, $allowedTiersArray);
            });
        }
        
        return array_values($announcements);
    }
    
    /**
     * Get announcement by ID
     */
    public function getById($id) {
        $sql = "SELECT * FROM announcements WHERE id = ?";
        return $this->db->fetch($sql, [$id]);
    }
    
    /**
     * Update announcement
     */
    public function update($id, $title, $content, $priority = 'normal', $allowedTiers = 'all') {
        $sql = "UPDATE announcements SET title = ?, content = ?, priority = ?, allowed_tiers = ? WHERE id = ?";
        $this->db->query($sql, [$title, $content, $priority, $allowedTiers, $id]);
        return true;
    }
    
    /**
     * Delete announcement
     */
    public function delete($id) {
        $sql = "DELETE FROM announcements WHERE id = ?";
        $this->db->query($sql, [$id]);
        return true;
    }
}
