<?php

require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/Event.php';
require_once __DIR__ . '/../models/Announcement.php';
require_once __DIR__ . '/../models/Benefit.php';
require_once __DIR__ . '/../models/Carousel.php';

class StudentController {
    private $eventModel;
    private $announcementModel;
    private $benefitModel;
    
    public function __construct() {
        // Check if user is logged in
        if (!User::isLoggedIn()) {
            header('Location: ' . SITE_URL . '/login');
            exit;
        }
        
        // Redirect admin to admin dashboard
        if (User::isAdmin()) {
            header('Location: ' . SITE_URL . '/admin/dashboard');
            exit;
        }
        
        $this->eventModel = new Event();
        $this->announcementModel = new Announcement();
        $this->benefitModel = new Benefit();
    }
    
    /**
     * Student Dashboard
     */
    public function dashboard() {
        $membershipTier = User::getMembershipTier();
        $userId = $_SESSION['user_id'];
        $upcomingEvents = $this->eventModel->getUpcoming($membershipTier);
        
        // Add attendance status to each event
        foreach ($upcomingEvents as &$event) {
            $event['has_attended'] = $this->eventModel->hasAttended($event['id'], $userId);
        }
        
        $recentAnnouncements = $this->announcementModel->getRecent(5, $membershipTier);
        $benefits = $this->benefitModel->getByTier($membershipTier);
        
        // Fetch carousel slides
        $carouselModel = new Carousel();
        $slides = $carouselModel->getAllSlides();
        
        require_once __DIR__ . '/../views/student/dashboard.php';
    }
    
    /**
     * View Events
     */
    public function events() {
        $userId = $_SESSION['user_id'];
        $membershipTier = User::getMembershipTier();
        $events = $this->eventModel->getUpcoming($membershipTier);
        
        // Add attendance status to each event
        foreach ($events as &$event) {
            $event['has_attended'] = $this->eventModel->hasAttended($event['id'], $userId);
        }
        
        require_once __DIR__ . '/../views/student/events.php';
    }
    
    /**
     * View Single Event
     */
    public function viewEvent($id) {
        $event = $this->eventModel->getById($id);
        if (!$event) {
            header('Location: ' . SITE_URL . '/student/events');
            exit;
        }
        
        $hasAttended = false;
        if (isset($_SESSION['user_id'])) {
            $hasAttended = $this->eventModel->hasAttended($id, $_SESSION['user_id']);
        }
        
        require_once __DIR__ . '/../views/student/event-detail.php';
    }
    
    /**
     * Apply for Event
     */
    public function applyEvent($id) {
        if (!isset($_SESSION['user_id'])) {
            header('Location: ' . SITE_URL . '/login');
            exit;
        }
        
        $userId = $_SESSION['user_id'];
        $event = $this->eventModel->getById($id);
        
        if (!$event) {
            $_SESSION['error'] = 'Event not found';
            header('Location: ' . SITE_URL . '/student/dashboard');
            exit;
        }
        
        // Check if already applied
        if ($this->eventModel->hasAttended($id, $userId)) {
            $_SESSION['error'] = 'You have already applied for this event';
            header('Location: ' . SITE_URL . '/student/dashboard');
            exit;
        }
        
        // Record the application as pending
        $this->eventModel->applyToEvent($id, $userId);
        
        $_SESSION['success'] = 'Successfully applied for: ' . $event['title'] . '. Your application is pending approval.';
        header('Location: ' . SITE_URL . '/student/dashboard');
        exit;
    }
    
    /**
     * View Announcements
     */
    public function announcements() {
        $announcements = $this->announcementModel->getAll();
        require_once __DIR__ . '/../views/student/announcements.php';
    }
    
    /**
     * View Benefits
     */
    public function benefits() {
        $membershipTier = User::getMembershipTier();
        $benefits = $this->benefitModel->getByTier($membershipTier);
        require_once __DIR__ . '/../views/student/benefits.php';
    }
    
    /**
     * Get student QR code for attendance
     */
    public function getMyQRCode() {
        if (isset($_SESSION['user_id'])) {
            $qrData = json_encode([
                'user_id' => $_SESSION['user_id'],
                'name' => $_SESSION['user_name'],
                'membership_tier' => $_SESSION['membership_tier']
            ]);
            
            require_once __DIR__ . '/../views/student/my-qrcode.php';
        }
    }
}
