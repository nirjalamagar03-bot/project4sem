
<?php
// Display common environment variables

echo "Path: " . getenv("PATH") . "<br>";
echo "Home Directory: " . getenv("HOME") . "<br>";
echo "User: " . getenv("USER") . "<br>";

// Check if an environment variable exists
if (isset($_ENV["DATABASE_URL"])) {
    echo "Database URL: " . $_ENV["DATABASE_URL"] . "<br>";
} else {
    echo "Database URL not configured.<br>";
}
?>