<?php
// Quick diagnostic script
echo "<!DOCTYPE html><html><head><title>USSP Diagnostic</title></head><body>";
echo "<h1>USSP Portal - Diagnostic Info</h1>";
echo "<h2>Server Information:</h2>";
echo "<pre>";
echo "PHP Version: " . phpversion() . "\n";
echo "Document Root: " . $_SERVER['DOCUMENT_ROOT'] . "\n";
echo "Script Filename: " . $_SERVER['SCRIPT_FILENAME'] . "\n";
echo "Request URI: " . $_SERVER['REQUEST_URI'] . "\n";
echo "Script Name: " . $_SERVER['SCRIPT_NAME'] . "\n";
echo "\nmod_rewrite enabled: " . (in_array('mod_rewrite', apache_get_modules()) ? 'YES ✓' : 'NO ✗') . "\n";
echo "</pre>";
echo "<h2>Next Steps:</h2>";
echo "<ol>";
if (!in_array('mod_rewrite', apache_get_modules())) {
    echo "<li>mod_rewrite is NOT enabled. Follow the steps below to enable it.</li>";
} else {
    echo "<li>mod_rewrite is enabled ✓</li>";
    echo "<li>Try accessing: <a href='/USSP/public/'>http://localhost/USSP/public/</a></li>";
}
echo "</ol>";
echo "</body></html>";
