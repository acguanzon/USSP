<?php
// Direct login test - bypass router
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/../app/models/Database.php';
require_once __DIR__ . '/../app/models/User.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    
    $userModel = new User();
    $user = $userModel->login($email, $password);
    
    if ($user) {
        echo "<h2>✅ Login Successful!</h2>";
        echo "<p>Welcome, " . htmlspecialchars($user['name']) . "!</p>";
        echo "<p>Role: " . htmlspecialchars($user['role']) . "</p>";
        echo "<p>Session ID: " . ($user['id']) . "</p>";
        echo "<hr>";
        echo "<h3>Session Data:</h3>";
        echo "<pre>" . print_r($_SESSION, true) . "</pre>";
        echo "<hr>";
        echo "<p><a href='index.php/admin/dashboard'>Go to Admin Dashboard</a></p>";
        echo "<p><a href='index.php'>Back to Login</a></p>";
    } else {
        echo "<h2>❌ Login Failed</h2>";
        echo "<p>Invalid credentials</p>";
        echo "<p><a href='test-login.php'>Try Again</a></p>";
    }
} else {
    ?>
    <!DOCTYPE html>
    <html>
    <head>
        <title>Direct Login Test</title>
        <link rel="stylesheet" href="assets/css/style.css">
    </head>
    <body>
        <divclass="container" style="min-height: 100vh; display: flex; align-items: center; justify-content: center;">
            <div class="card" style="max-width: 450px; width: 100%;">
                <div class="card-header text-center">
                    <h1>Direct Login Test</h1>
                    <p style="color: var(--text-secondary);">Bypass router for testing</p>
                </div>
                
                <div class="card-body">
                    <form method="POST">
                        <div class="form-group">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" value="admin@ussp.edu" class="form-control" required>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" value="admin123" class="form-control" required>
                        </div>
                        
                        <button type="submit" class="btn btn-primary" style="width: 100%;">Test Login</button>
                    </form>
                </div>
            </div>
        </div>
    </body>
    </html>
    <?php
}
?>
