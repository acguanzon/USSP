<?php
echo "<h1>USSP System Diagnostics</h1>";
echo "<style>
    body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; padding: 30px; background: #f5f5f5; }
    h1 { color: #333; border-bottom: 3px solid #667eea; padding-bottom: 10px; }
    h2 { color: #555; margin-top: 30px; }
    .success { color: #28a745; display: flex; align-items: center; gap: 8px; }
    .error { color: #dc3545; display: flex; align-items: center; gap: 8px; }
    .icon { 
        display: inline-flex; 
        align-items: center; 
        justify-content: center; 
        width: 20px; 
        height: 20px; 
        border-radius: 50%; 
        font-weight: bold; 
        font-size: 14px;
    }
    .icon-check { background: #28a745; color: white; }
    .icon-cross { background: #dc3545; color: white; }
    pre { background: #fff; padding: 15px; border-left: 4px solid #667eea; border-radius: 4px; }
    .container { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
</style>";

echo "<div class='container'>";

// Check if mod_rewrite is loaded
echo "<h2>1. mod_rewrite Status</h2>";
if (function_exists('apache_get_modules')) {
    $modules = apache_get_modules();
    if (in_array('mod_rewrite', $modules)) {
        echo "<p class='success'><span class='icon icon-check'>✓</span> mod_rewrite is ENABLED</p>";
    } else {
        echo "<p class='error'><span class='icon icon-cross'>✕</span> mod_rewrite is NOT enabled</p>";
        echo "<p>Enable it in httpd.conf by uncommenting: LoadModule rewrite_module modules/mod_rewrite.so</p>";
    }
} else {
    echo "<p>Cannot check (function not available). Check phpinfo() manually.</p>";
}

// Check .htaccess
echo "<h2>2. .htaccess Files</h2>";
$htaccess = __DIR__ . '/.htaccess';
if (file_exists($htaccess)) {
    echo "<p class='success'><span class='icon icon-check'>✓</span> public/.htaccess exists</p>";
} else {
    echo "<p class='error'><span class='icon icon-cross'>✕</span> public/.htaccess NOT found</p>";
}

$rootHtaccess = dirname(__DIR__) . '/.htaccess';
if (file_exists($rootHtaccess)) {
    echo "<p class='success'><span class='icon icon-check'>✓</span> root .htaccess exists</p>";
} else {
    echo "<p class='error'><span class='icon icon-cross'>✕</span> root .htaccess NOT found</p>";
}

// Check paths
echo "<h2>3. Path Information</h2>";
echo "<pre>";
echo "SCRIPT_NAME: " . $_SERVER['SCRIPT_NAME'] . "\n";
echo "REQUEST_URI: " . $_SERVER['REQUEST_URI'] . "\n";
echo "DOCUMENT_ROOT: " . $_SERVER['DOCUMENT_ROOT'] . "\n";
echo "Current directory: " . __DIR__ . "\n";
echo "</pre>";

// Check database
echo "<h2>4. Database Connection</h2>";
require_once __DIR__ . '/../config/database.php';
try {
    $pdo = Database::getInstance()->getConnection();
    echo "<p class='success'><span class='icon icon-check'>✓</span> Database connection successful</p>";
} catch (Exception $e) {
    echo "<p class='error'><span class='icon icon-cross'>✕</span> Database error: " . $e->getMessage() . "</p>";
}

echo "<h2>5. Access URLs</h2>";
echo "<p>Try accessing these URLs:</p>";
echo "<ul style='list-style: none; padding-left: 0;'>";
echo "<li style='margin: 10px 0;'><a href='/USSP/public/index.php' style='color: #667eea; text-decoration: none; font-weight: 500;'>→ Direct: /USSP/public/index.php</a></li>";
echo "<li style='margin: 10px 0;'><a href='/USSP/public/' style='color: #667eea; text-decoration: none; font-weight: 500;'>→ With trailing slash: /USSP/public/</a></li>";
echo "<li style='margin: 10px 0;'><a href='/USSP/' style='color: #667eea; text-decoration: none; font-weight: 500;'>→ Root redirect: /USSP/</a></li>";
echo "<li style='margin: 10px 0;'><a href='/USSP' style='color: #667eea; text-decoration: none; font-weight: 500;'>→ Root (no slash): /USSP</a></li>";
echo "</ul>";

echo "</div>"; // Close container

