<?php
// Database configuration for the E-Learning Platform.
// Update these values to match your local MySQL installation.
$db = "gpa";
$userName = "gpa2026";
$password = "gpa2026";
$host = "localhost";

$connection = new mysqli($host, $userName, $password, $db);

if ($connection->connect_error) {
    die("Not connected");
}
echo "connected successfully"
?>
