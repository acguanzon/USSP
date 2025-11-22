<?php
// Test database connection and login
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h2>USSP Portal - Database Connection Test</h2>";

// Test 1: Database Connection
echo "<h3>Test 1: Database Connection</h3>";
try {
    require_once __DIR__ . '/../app/models/Database.php';
    $db = Database::getInstance();
    echo "✅ Database connection successful!<br>";
} catch (Exception $e) {
    echo "❌ Database connection failed: " . $e->getMessage() . "<br>";
    exit;
}

// Test 2: Check if users table exists
echo "<h3>Test 2: Users Table</h3>";
try {
    $users = $db->fetchAll("SELECT id, email, role FROM users LIMIT 3");
    echo "✅ Users table exists with " . count($users) . " users shown:<br>";
    foreach ($users as $user) {
        echo "- ID: {$user['id']}, Email: {$user['email']}, Role: {$user['role']}<br>";
    }
} catch (Exception $e) {
    echo "❌ Error querying users: " . $e->getMessage() . "<br>";
}

// Test 3: Test login with admin credentials
echo "<h3>Test 3: Login Test</h3>";
try {
    require_once __DIR__ . '/../app/models/User.php';
    $userModel = new User();
    
    $testEmail = 'admin@ussp.edu';
    $testPassword = 'admin123';
    
    echo "Testing login with email: $testEmail<br>";
    
    // Get user from database
    $user = $db->fetch("SELECT * FROM users WHERE email = ?", [$testEmail]);
    if ($user) {
        echo "✅ User found in database<br>";
        echo "- User ID: {$user['id']}<br>";
        echo "- User Role: {$user['role']}<br>";
        echo "- Password hash: " . substr($user['password'], 0, 30) . "...<br>";
        
        // Test password verification
        if (password_verify($testPassword, $user['password'])) {
            echo "✅ Password verification successful!<br>";
            
            // Try actual login() method
            $loginResult = $userModel->login($testEmail, $testPassword);
            if ($loginResult) {
                echo "✅ Login method returned success!<br>";
                echo "Session data:<br>";
                echo "- user_id: " . ($_SESSION['user_id'] ?? 'NOT SET') . "<br>";
                echo "- user_role: " . ($_SESSION['user_role'] ?? 'NOT SET') . "<br>";
            } else {
                echo "❌ Login method returned false<br>";
            }
        } else {
            echo "❌ Password verification failed<br>";
        }
    } else {
        echo "❌ User not found in database<br>";
    }
} catch (Exception $e) {
    echo "❌ Error during login test: " . $e->getMessage() . "<br>";
    echo "Stack trace: <pre>" . $e->getTraceAsString() . "</pre>";
}

echo "<h3>Test Complete</h3>";
echo "<a href='index.php'>Back to Login</a>";
?>
