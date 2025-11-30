<?php

class Carousel {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance();
    }
    
    /**
     * Get all slides ordered by display_order
     */
    public function getAllSlides() {
        $sql = "SELECT * FROM carousel_slides ORDER BY display_order ASC, created_at DESC";
        return $this->db->fetchAll($sql);
    }
    
    /**
     * Add a new slide
     */
    public function addSlide($data) {
        $sql = "INSERT INTO carousel_slides (title, image_path, display_order) VALUES (?, ?, ?)";
        $this->db->query($sql, [
            $data['title'],
            $data['image_path'],
            $data['display_order'] ?? 0
        ]);
        return $this->db->lastInsertId();
    }
    
    /**
     * Get slide by ID
     */
    public function getSlideById($id) {
        $sql = "SELECT * FROM carousel_slides WHERE id = ?";
        return $this->db->fetch($sql, [$id]);
    }
    
    /**
     * Delete a slide
     */
    public function deleteSlide($id) {
        $sql = "DELETE FROM carousel_slides WHERE id = ?";
        return $this->db->query($sql, [$id]);
    }
    
    /**
     * Update slide order
     */
    public function updateOrder($id, $order) {
        $sql = "UPDATE carousel_slides SET display_order = ? WHERE id = ?";
        return $this->db->query($sql, [$order, $id]);
    }
}
