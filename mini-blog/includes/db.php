<?php
// Database configuration
$host = 'localhost';
$user = 'root'; // Change as needed
$pass = ''; // Change as needed
$dbname = 'blog_system';

// Create connection
$conn = new mysqli($host, $user, $pass, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>