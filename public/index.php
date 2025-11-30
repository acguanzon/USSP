<?php
/**
 * USSP Portal - Application Entry Point
 * University Student Service Portal
 */

// Start session
session_start();

// Error reporting (disable in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Include core files
require_once __DIR__ . '/../app/core/Router.php';
require_once __DIR__ . '/../app/models/Database.php';
require_once __DIR__ . '/../app/models/User.php';

// Initialize router
$router = new Router();

// Dynamic Base URL Detection
$scriptName = $_SERVER['SCRIPT_NAME'];
$scriptDir = dirname($scriptName);
// Ensure scriptDir starts with / and doesn't end with /
$scriptDir = str_replace('\\', '/', $scriptDir); // Fix for Windows paths

// If scriptDir is just '/', make it empty to avoid //index.php (protocol relative URL)
if ($scriptDir === '/') {
    $scriptDir = '';
} else {
    $scriptDir = rtrim($scriptDir, '/');
}

// Define constants
define('ROOT_URL', $scriptDir); // e.g., /USSP/public or empty
define('SITE_URL', $scriptDir . '/index.php'); // e.g., /USSP/public/index.php or /index.php



// Make constants available to Router if needed, but Router can also detect.


// Public Homepage
$router->get('/', 'HomeController', 'index');
$router->get('/home', 'HomeController', 'index');

// Authentication Routes
$router->get('/login', 'AuthController', 'showLogin');
$router->post('/login', 'AuthController', 'login');
$router->get('/register', 'AuthController', 'showRegister');
$router->post('/register', 'AuthController', 'register');
$router->get('/logout', 'AuthController', 'logout');

// Admin Routes
$router->get('/admin/dashboard', 'AdminController', 'dashboard');

// Admin Events
$router->get('/admin/events', 'AdminController', 'events');
$router->post('/admin/create-event', 'AdminController', 'createEvent');
$router->post('/admin/edit-event/:id', 'AdminController', 'editEvent');
$router->get('/admin/delete-event/:id', 'AdminController', 'deleteEvent');
$router->get('/admin/event-attendance/:id', 'AdminController', 'eventAttendance');
$router->post('/admin/scan-attendance', 'AdminController', 'scanAttendance');
$router->get('/admin/accept-applicant/:eventId/:userId', 'AdminController', 'acceptApplicant');
$router->get('/admin/reject-applicant/:eventId/:userId', 'AdminController', 'rejectApplicant');

// Admin Announcements
$router->get('/admin/announcements', 'AdminController', 'announcements');
$router->post('/admin/create-announcement', 'AdminController', 'createAnnouncement');
$router->post('/admin/edit-announcement/:id', 'AdminController', 'editAnnouncement');
$router->get('/admin/delete-announcement/:id', 'AdminController', 'deleteAnnouncement');

// Admin Benefits
$router->get('/admin/benefits', 'AdminController', 'benefits');
$router->post('/admin/create-benefit', 'AdminController', 'createBenefit');
$router->post('/admin/edit-benefit/:id', 'AdminController', 'editBenefit');
$router->get('/admin/delete-benefit/:id', 'AdminController', 'deleteBenefit');

// Admin Students
$router->get('/admin/students', 'AdminController', 'students');
$router->post('/admin/create-student', 'AdminController', 'createStudent');
$router->post('/admin/update-student', 'AdminController', 'updateStudent');
$router->get('/admin/delete-student/:id', 'AdminController', 'deleteStudent');

// Admin Carousel (Homepage Banner)
$router->get('/admin/carousel', 'AdminController', 'carousel');
$router->post('/admin/carousel/upload', 'AdminController', 'uploadCarouselSlide');
$router->get('/admin/carousel/delete/:id', 'AdminController', 'deleteCarouselSlide');

// Admin Quick Actions
$router->get('/admin/add-student', 'AdminController', 'addStudent');
$router->post('/admin/create-student', 'AdminController', 'createStudent');
$router->get('/admin/qr-scanner', 'AdminController', 'qrScanner');

// Student Routes
$router->get('/student/dashboard', 'StudentController', 'dashboard');
$router->get('/student/events', 'StudentController', 'events');
$router->get('/student/event/:id', 'StudentController', 'viewEvent');
$router->get('/student/apply-event/:id', 'StudentController', 'applyEvent');
$router->get('/student/announcements', 'StudentController', 'announcements');
$router->get('/student/benefits', 'StudentController', 'benefits');
$router->get('/student/my-qrcode', 'StudentController', 'getMyQRCode');

// Dispatch the request
$router->dispatch();

