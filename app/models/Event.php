<?php

require_once __DIR__ . '/Database.php';

class Event {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance();
    }
    
    /**
     * Create a new event with QR code
     */
    public function create($title, $description, $eventDate, $location, $allowedTiers = 'all', $qrCode = null) {
        $sql = "INSERT INTO events (title, description, event_date, location, allowed_tiers, qr_code, created_at) 
                VALUES (?, ?, ?, ?, ?, ?, NOW())";
        
        $this->db->query($sql, [$title, $description, $eventDate, $location, $allowedTiers, $qrCode]);
        return $this->db->lastInsertId();
    }
    
    /**
     * Get all events
     */
    public function getAll() {
        $sql = "SELECT * FROM events ORDER BY event_date DESC";
        return $this->db->fetchAll($sql);
    }
    
    /**
     * Get upcoming events (optionally filtered by membership tier)
     */
    public function getUpcoming($membershipTier = null) {
        $sql = "SELECT * FROM events WHERE event_date >= CURDATE() ORDER BY event_date ASC";
        $events = $this->db->fetchAll($sql);
        
        // Filter by membership tier if provided
        if ($membershipTier) {
            $events = array_filter($events, function($event) use ($membershipTier) {
                $allowedTiers = $event['allowed_tiers'] ?? 'all';
                
                // If all tiers are allowed, show event
                if ($allowedTiers === 'all' || empty($allowedTiers)) {
                    return true;
                }
                
                // Check if student's tier is in the allowed tiers
                $allowedTiersArray = explode(',', $allowedTiers);
                return in_array($membershipTier, $allowedTiersArray);
            });
        }
        
        return $events;
    }
    
    /**
     * Get event by ID
     */
    public function getById($id) {
        $sql = "SELECT * FROM events WHERE id = ?";
        return $this->db->fetch($sql, [$id]);
    }
    
    /**
     * Update event
     */
    public function update($id, $title, $description, $eventDate, $location, $allowedTiers = 'all', $qrCode = null) {
        if ($qrCode) {
            $sql = "UPDATE events SET title = ?, description = ?, event_date = ?, location = ?, allowed_tiers = ?, qr_code = ? WHERE id = ?";
            $this->db->query($sql, [$title, $description, $eventDate, $location, $allowedTiers, $qrCode, $id]);
        } else {
            $sql = "UPDATE events SET title = ?, description = ?, event_date = ?, location = ?, allowed_tiers = ? WHERE id = ?";
            $this->db->query($sql, [$title, $description, $eventDate, $location, $allowedTiers, $id]);
        }
        return true;
    }
    
    /**
     * Delete event
     */
    public function delete($id) {
        $sql = "DELETE FROM events WHERE id = ?";
        $this->db->query($sql, [$id]);
        return true;
    }
    
    /**
     * Apply to event (creates pending application)
     */
    public function applyToEvent($eventId, $userId) {
        $sql = "INSERT INTO event_attendance (event_id, user_id, attended_at, status) 
                VALUES (?, ?, NOW(), 'pending')
                ON DUPLICATE KEY UPDATE attended_at = NOW()";
        
        $this->db->query($sql, [$eventId, $userId]);
        return true;
    }
    
    /**
     * Record attendance via QR scan (auto-accepts)
     */
    public function recordAttendance($eventId, $userId) {
        $sql = "INSERT INTO event_attendance (event_id, user_id, attended_at, status) 
                VALUES (?, ?, NOW(), 'accepted')
                ON DUPLICATE KEY UPDATE attended_at = NOW(), status = 'accepted'";
        
        $this->db->query($sql, [$eventId, $userId]);
        return true;
    }
    
    /**
     * Get event attendance
     */
    public function getAttendance($eventId) {
        $sql = "SELECT ea.*, u.name, u.email, u.membership_tier 
                FROM event_attendance ea 
                JOIN users u ON ea.user_id = u.id 
                WHERE ea.event_id = ? 
                ORDER BY ea.attended_at DESC";
        
        return $this->db->fetchAll($sql, [$eventId]);
    }
    
    /**
     * Check if user attended event
     */
    public function hasAttended($eventId, $userId) {
        $sql = "SELECT COUNT(*) as count FROM event_attendance WHERE event_id = ? AND user_id = ?";
        $result = $this->db->fetch($sql, [$eventId, $userId]);
        return $result['count'] > 0;
    }
    
    /**
     * Update applicant status
     */
    public function updateApplicantStatus($eventId, $userId, $status) {
        $sql = "UPDATE event_attendance SET status = ? WHERE event_id = ? AND user_id = ?";
        $this->db->query($sql, [$status, $eventId, $userId]);
        return true;
    }
    
    /**
     * Get registered users (accepted applicants) for an event
     */
    public function getRegisteredUsers($eventId) {
        $sql = "SELECT ea.*, u.name, u.email, u.membership_tier 
                FROM event_attendance ea 
                JOIN users u ON ea.user_id = u.id 
                WHERE ea.event_id = ? AND ea.status = 'accepted'
                ORDER BY ea.attended_at DESC";
        
        return $this->db->fetchAll($sql, [$eventId]);
    }
    
    /**
     * Get pending applicants for an event
     */
    public function getPendingApplicants($eventId) {
        $sql = "SELECT ea.*, u.name, u.email, u.membership_tier 
                FROM event_attendance ea 
                JOIN users u ON ea.user_id = u.id 
                WHERE ea.event_id = ? AND ea.status = 'pending'
                ORDER BY ea.attended_at DESC";
        
        return $this->db->fetchAll($sql, [$eventId]);
    }
}
