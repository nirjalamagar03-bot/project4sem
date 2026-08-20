<?php
$host = "localhost";
$user = "root";
$password = ""; // Default XAMPP password is empty
$dbname = "twowheeler"; // Updated to match your phpMyAdmin database name

$conn = new mysqli($host, $user, $password, $dbname);

if ($conn->connect_error) {
    die("Database Connection Failed: " . $conn->connect_error);
}
?>