<?php

require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/Event.php';
require_once __DIR__ . '/../models/Announcement.php';
require_once __DIR__ . '/../models/Benefit.php';
require_once __DIR__ . '/../models/Carousel.php';

class AdminController {
    private $eventModel;
    private $announcementModel;
    private $benefitModel;
    private $userModel;
    private $carouselModel;
    
    public function __construct() {
        // Check if user is admin
        if (!User::isAdmin()) {
            header('Location: ' . SITE_URL . '/login');
            exit;
        }
        
        $this->eventModel = new Event();
        $this->announcementModel = new Announcement();
        $this->benefitModel = new Benefit();
        $this->userModel = new User();
        $this->carouselModel = new Carousel();
    }
    
    /**
     * Admin Dashboard
     */
    public function dashboard() {
        $stats = [
            'total_students' => count($this->userModel->getAllStudents()),
            'total_events' => count($this->eventModel->getAll()),
            'total_announcements' => count($this->announcementModel->getAll()),
            'total_benefits' => count($this->benefitModel->getAll()),
            'upcoming_events' => $this->eventModel->getUpcoming(),
            'recent_announcements' => $this->announcementModel->getRecent(3)
        ];
        
        require_once __DIR__ . '/../views/admin/dashboard.php';
    }
    
    /**
     * Manage Events
     */
    public function events() {
        $events = $this->eventModel->getAll();
        require_once __DIR__ . '/../views/admin/events.php';
    }
    
    /**
     * Create Event
     */
    public function createEvent() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $title = $_POST['title'] ?? '';
            $description = $_POST['description'] ?? '';
            $eventDate = $_POST['event_date'] ?? '';
            $location = $_POST['location'] ?? '';
            
            // Process membership tiers
            $allowedTiers = 'all'; // Default to all
            if (isset($_POST['allowed_tiers']) && is_array($_POST['allowed_tiers']) && !empty($_POST['allowed_tiers'])) {
                $tiers = $_POST['allowed_tiers'];
                // If all three tiers are selected, set to 'all'
                if (count($tiers) === 3) {
                    $allowedTiers = 'all';
                } else {
                    $allowedTiers = implode(',', $tiers);
                }
            }
            
            // Generate QR code data (event ID will be added after creation)
            $eventId = $this->eventModel->create($title, $description, $eventDate, $location, $allowedTiers);
            
            // Generate QR code for the event
            $qrData = json_encode(['event_id' => $eventId, 'type' => 'event_attendance']);
            $qrCodePath = $this->generateQRCode($qrData, $eventId);
            
            // Update event with QR code path
            $this->eventModel->update($eventId, $title, $description, $eventDate, $location, $allowedTiers, $qrCodePath);
            
            $_SESSION['success'] = 'Event created successfully with QR code';
            header('Location: ' . SITE_URL . '/admin/events');
            exit;
        }
    }
    
    /**
     * Edit Event
     */
    public function editEvent($id) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $title = $_POST['title'] ?? '';
            $description = $_POST['description'] ?? '';
            $eventDate = $_POST['event_date'] ?? '';
            $location = $_POST['location'] ?? '';
            
            $this->eventModel->update($id, $title, $description, $eventDate, $location);
            
            $_SESSION['success'] = 'Event updated successfully';
            header('Location: ' . SITE_URL . '/admin/events');
            exit;
        }
    }
    
    /**
     * Delete Event
     */
    public function deleteEvent($id) {
        $this->eventModel->delete($id);
        $_SESSION['success'] = 'Event deleted successfully';
        header('Location: ' . SITE_URL . '/admin/events');
        exit;
    }
    
    /**
     * View Event Attendance
     */
    public function eventAttendance($id) {
        $event = $this->eventModel->getById($id);
        
        // Check if event exists
        if (!$event) {
            $_SESSION['error'] = 'Event not found';
            header('Location: ' . SITE_URL . '/admin/events');
            exit;
        }
        
        $attendance = $this->eventModel->getAttendance($id);
        require_once __DIR__ . '/../views/admin/event-attendance.php';
    }
    
    /**
     * Scan QR for attendance (AJAX endpoint)
     */
    public function scanAttendance() {
        header('Content-Type: application/json');
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = json_decode(file_get_contents('php://input'), true);
            $qrData = json_decode($data['qr_data'] ?? '{}', true);
            $selectedEventId = $data['event_id'] ?? null; // Event selected from dropdown
            
            // Support both QR formats: {"event_id": 1, "user_id": 2} OR just {"user_id": 2}
            // If QR has event_id, it overrides the dropdown (optional, but good for specific event QRs)
            $eventId = $qrData['event_id'] ?? $selectedEventId;
            $userId = $qrData['user_id'] ?? null;
            
            if (!$eventId) {
                echo json_encode(['success' => false, 'message' => 'Please select an event first']);
                exit;
            }
            
            if (!$userId) {
                echo json_encode(['success' => false, 'message' => 'Invalid QR code: No user ID found']);
                exit;
            }
            
            // 1. Get Event Details
            $event = $this->eventModel->getById($eventId);
            if (!$event) {
                echo json_encode(['success' => false, 'message' => 'Event not found']);
                exit;
            }
            
            // 2. Get User's Effective Tier
            $effectiveTier = $this->userModel->getEffectiveTier($userId);
            $user = $this->userModel->getUserById($userId); // Get name for message
            
            if (!$user) {
                echo json_encode(['success' => false, 'message' => 'User not found']);
                exit;
            }
            
            // 3. Validate Tier
            $allowedTiers = $event['allowed_tiers'] ?? 'all';
            $isAllowed = false;
            
            if ($allowedTiers === 'all' || empty($allowedTiers)) {
                $isAllowed = true;
            } else {
                $allowedArray = explode(',', $allowedTiers);
                if (in_array($effectiveTier, $allowedArray)) {
                    $isAllowed = true;
                }
            }
            
            if (!$isAllowed) {
                $tierName = ucfirst($effectiveTier);
                echo json_encode([
                    'success' => false, 
                    'message' => "Access Denied: {$user['name']} has {$tierName} membership (Event requires: " . str_replace(',', ', ', ucfirst($allowedTiers)) . ")"
                ]);
                exit;
            }
            
            // 4. Record Attendance
            // Check if already attended
            if ($this->eventModel->hasAttended($eventId, $userId)) {
                 echo json_encode(['success' => false, 'message' => "{$user['name']} is already registered for this event"]);
                 exit;
            }
            
            $this->eventModel->recordAttendance($eventId, $userId);
            echo json_encode(['success' => true, 'message' => "Success! {$user['name']} registered for {$event['title']}"]);
        }
        exit;
    }
    
    /**
     * Manage Announcements
     */
    public function announcements() {
        $announcements = $this->announcementModel->getAll();
        require_once __DIR__ . '/../views/admin/announcements.php';
    }
    
    /**
     * Create Announcement
     */
    public function createAnnouncement() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $title = $_POST['title'] ?? '';
            $content = $_POST['content'] ?? '';
            $priority = $_POST['priority'] ?? 'normal';
            
            // Process membership tiers
            $allowedTiers = 'all';
            if (isset($_POST['allowed_tiers']) && is_array($_POST['allowed_tiers']) && !empty($_POST['allowed_tiers'])) {
                $tiers = $_POST['allowed_tiers'];
                if (count($tiers) === 3) {
                    $allowedTiers = 'all';
                } else {
                    $allowedTiers = implode(',', $tiers);
                }
            }
            
            $this->announcementModel->create($title, $content, $priority, $allowedTiers);
            
            $_SESSION['success'] = 'Announcement created successfully';
            header('Location: ' . SITE_URL . '/admin/announcements');
            exit;
        }
    }
    
    /**
     * Edit Announcement
     */
    public function editAnnouncement($id) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $title = $_POST['title'] ?? '';
            $content = $_POST['content'] ?? '';
            $priority = $_POST['priority'] ?? 'normal';
            
            $this->announcementModel->update($id, $title, $content, $priority);
            
            $_SESSION['success'] = 'Announcement updated successfully';
            header('Location: ' . SITE_URL . '/admin/announcements');
            exit;
        }
    }
    
    /**
     * Delete Announcement
     */
    public function deleteAnnouncement($id) {
        $this->announcementModel->delete($id);
        $_SESSION['success'] = 'Announcement deleted successfully';
        header('Location: ' . SITE_URL . '/admin/announcements');
        exit;
    }
    
    /**
     * Manage Benefits
     */
    public function benefits() {
        $benefits = $this->benefitModel->getAll();
        require_once __DIR__ . '/../views/admin/benefits.php';
    }
    
    /**
     * Create Benefit
     */
    public function createBenefit() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $title = $_POST['title'] ?? '';
            $description = $_POST['description'] ?? '';
            $allowedTiers = $_POST['allowed_tiers'] ?? 'all';
            
            // Convert array to comma-separated string
            if (is_array($allowedTiers)) {
                $allowedTiers = implode(',', $allowedTiers);
            }
            
            $this->benefitModel->create($title, $description, $allowedTiers);
            
            $_SESSION['success'] = 'Benefit created successfully';
            header('Location: ' . SITE_URL . '/admin/benefits');
            exit;
        }
    }
    
    /**
     * Edit Benefit
     */
    public function editBenefit($id) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $title = $_POST['title'] ?? '';
            $description = $_POST['description'] ?? '';
            $allowedTiers = $_POST['allowed_tiers'] ?? 'all';
            
            // Convert array to comma-separated string
            if (is_array($allowedTiers)) {
                $allowedTiers = implode(',', $allowedTiers);
            }
            
            $this->benefitModel->update($id, $title, $description, $allowedTiers);
            
            $_SESSION['success'] = 'Benefit updated successfully';
            header('Location: ' . SITE_URL . '/admin/benefits');
            exit;
        }
    }
    
    /**
     * Delete Benefit
     */
    public function deleteBenefit($id) {
        $this->benefitModel->delete($id);
        $_SESSION['success'] = 'Benefit deleted successfully';
        header('Location: ' . SITE_URL . '/admin/benefits');
        exit;
    }
    
    /**
     * Manage Students
     */
    public function students() {
        $students = $this->userModel->getAllStudents();
        require_once __DIR__ . '/../views/admin/students.php';
    }
    
    /**
     * Add Student View - Redirect to students page with modal
     */
    public function addStudent() {
        header('Location: ' . SITE_URL . '/admin/students');
        exit;
    }

    /**
     * Create Student Logic
     */
    public function createStudent() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = $_POST['name'] ?? '';
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';
            $contactNumber = $_POST['contact_number'] ?? '';
            $membershipTier = $_POST['membership_tier'] ?? 'blue';
            $membershipExpiry = !empty($_POST['membership_expiry']) ? $_POST['membership_expiry'] : null;
            
            // Basic validation
            if (empty($name) || empty($email) || empty($password)) {
                $_SESSION['error'] = 'All fields are required';
                header('Location: ' . SITE_URL . '/admin/students');
                exit;
            }
            
            if ($this->userModel->getUserByEmail($email)) {
                $_SESSION['error'] = 'Email already registered';
                header('Location: ' . SITE_URL . '/admin/students');
                exit;
            }
            
            // Create user
            $this->userModel->register($email, $password, $name, 'student', $membershipTier, $contactNumber, $membershipExpiry);
            
            $_SESSION['success'] = 'Student added successfully';
            header('Location: ' . SITE_URL . '/admin/students');
            exit;
        }
    }
    
    /**
     * Update Student Logic
     */
    public function updateStudent() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['id'] ?? '';
            $name = $_POST['name'] ?? '';
            $email = $_POST['email'] ?? '';
            $contactNumber = $_POST['contact_number'] ?? '';
            $membershipTier = $_POST['membership_tier'] ?? 'blue';
            $membershipExpiry = !empty($_POST['membership_expiry']) ? $_POST['membership_expiry'] : null;
            
            if (empty($id) || empty($name) || empty($email)) {
                $_SESSION['error'] = 'Required fields missing';
                header('Location: ' . SITE_URL . '/admin/students');
                exit;
            }
            
            // Check if email is taken by another user
            $existingUser = $this->userModel->getUserByEmail($email);
            if ($existingUser && $existingUser['id'] != $id) {
                $_SESSION['error'] = 'Email already registered by another user';
                header('Location: ' . SITE_URL . '/admin/students');
                exit;
            }
            
            $this->userModel->updateStudent($id, $name, $email, $contactNumber, $membershipTier, $membershipExpiry);
            
            $_SESSION['success'] = 'Student updated successfully';
            header('Location: ' . SITE_URL . '/admin/students');
            exit;
        }
    }
    
    /**
     * Delete Student
     */
    public function deleteStudent($id) {
        // Don't allow deleting admins
        $user = $this->userModel->getUserById($id);
        if ($user && $user['role'] === 'student') {
            $this->userModel->deleteUser($id);
            $_SESSION['success'] = 'Student deleted successfully';
        } else {
            $_SESSION['error'] = 'Cannot delete this user';
        }
        header('Location: ' . SITE_URL . '/admin/students');
        exit;
    }

    /**
     * QR Scanner View
     */
    public function qrScanner() {
        $upcomingEvents = $this->eventModel->getUpcoming();
        require_once __DIR__ . '/../views/admin/qr-scanner.php';
    }
    
    /**
     * Accept Applicant
     */
    public function acceptApplicant($eventId, $userId) {
        error_log("acceptApplicant called with eventId: $eventId, userId: $userId");
        
        try {
            $this->eventModel->updateApplicantStatus($eventId, $userId, 'accepted');
            $_SESSION['success'] = 'Applicant accepted successfully';
            error_log("Applicant accepted, redirecting...");
        } catch (Exception $e) {
            error_log("Error accepting applicant: " . $e->getMessage());
            $_SESSION['error'] = 'Failed to accept applicant';
        }
        
        header('Location: ' . SITE_URL . '/admin/event-attendance/' . $eventId);
        exit;
    }
    
    /**
     * Reject Applicant
     */
    public function rejectApplicant($eventId, $userId) {
        error_log("rejectApplicant called with eventId: $eventId, userId: $userId");
        
        try {
            $this->eventModel->updateApplicantStatus($eventId, $userId, 'rejected');
            $_SESSION['success'] = 'Applicant rejected successfully';
            error_log("Applicant rejected, redirecting...");
        } catch (Exception $e) {
            error_log("Error rejecting applicant: " . $e->getMessage());
            $_SESSION['error'] = 'Failed to reject applicant';
        }
        
        header('Location: ' . SITE_URL . '/admin/event-attendance/' . $eventId);
        exit;
    }

    /**
     * Manage Carousel Slides
     */
    public function carousel() {
        $slides = $this->carouselModel->getAllSlides();
        require_once __DIR__ . '/../views/admin/carousel.php';
    }
    
    /**
     * Upload New Carousel Slide
     */
    public function uploadCarouselSlide() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $title = $_POST['title'] ?? '';
            $displayOrder = isset($_POST['display_order']) ? (int)$_POST['display_order'] : $this->carouselModel->getNextOrder();
            
            // Validate title
            if (empty($title)) {
                $_SESSION['error'] = 'Slide title is required';
                header('Location: ' . SITE_URL . '/admin/carousel');
                exit;
            }
            
            // Handle file upload
            if (!isset($_FILES['image']) || $_FILES['image']['error'] !== UPLOAD_ERR_OK) {
                $_SESSION['error'] = 'Please select a valid image file';
                header('Location: ' . SITE_URL . '/admin/carousel');
                exit;
            }
            
            $file = $_FILES['image'];
            $allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
            $maxSize = 5 * 1024 * 1024; // 5MB
            
            // Validate file type
            if (!in_array($file['type'], $allowedTypes)) {
                $_SESSION['error'] = 'Invalid file type. Only JPG, PNG, and GIF are allowed';
                header('Location: ' . SITE_URL . '/admin/carousel');
                exit;
            }
            
            // Validate file size
            if ($file['size'] > $maxSize) {
                $_SESSION['error'] = 'File size exceeds 5MB limit';
                header('Location: ' . SITE_URL . '/admin/carousel');
                exit;
            }
            
            // Create upload directory if it doesn't exist
            $uploadDir = __DIR__ . '/../../public/uploads/carousel';
            if (!file_exists($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }
            
            // Generate unique filename
            $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
            $filename = 'carousel_' . time() . '_' . uniqid() . '.' . $extension;
            $uploadPath = $uploadDir . '/' . $filename;
            $dbPath = '/uploads/carousel/' . $filename;
            
            // Move uploaded file
            if (move_uploaded_file($file['tmp_name'], $uploadPath)) {
                // Save to database
                $this->carouselModel->addSlide([
                    'title' => $title,
                    'image_path' => $dbPath,
                    'display_order' => $displayOrder
                ]);
                $_SESSION['success'] = 'Carousel slide uploaded successfully';
            } else {
                $_SESSION['error'] = 'Failed to upload file';
            }
            
            header('Location: ' . SITE_URL . '/admin/carousel');
            exit;
        }
    }
    
    /**
     * Delete Carousel Slide
     */
    public function deleteCarouselSlide($id) {
        $slide = $this->carouselModel->getSlideById($id);
        
        if (!$slide) {
            $_SESSION['error'] = 'Slide not found';
            header('Location: ' . SITE_URL . '/admin/carousel');
            exit;
        }
        
        // Delete physical file
        $filePath = __DIR__ . '/../../public' . $slide['image_path'];
        if (file_exists($filePath)) {
            unlink($filePath);
        }
        
        // Delete from database
        $this->carouselModel->deleteSlide($id);
        
        $_SESSION['success'] = 'Carousel slide deleted successfully';
        header('Location: ' . SITE_URL . '/admin/carousel');
        exit;
    }

    /**
     * Generate QR Code
     */
    private function generateQRCode($data, $eventId) {
        // Create QR codes directory if it doesn't exist
        $qrDir = __DIR__ . '/../../public/assets/qrcodes';
        if (!file_exists($qrDir)) {
            mkdir($qrDir, 0777, true);
        }
        
        // For now, we'll store the QR data and let the frontend generate it using a JS library
        // In production, you could use a PHP QR library like phpqrcode
        $filename = 'event_' . $eventId . '.txt';
        $filepath = $qrDir . '/' . $filename;
        file_put_contents($filepath, $data);
        
        return '/assets/qrcodes/' . $filename;
    }
}
