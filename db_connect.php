<?php
$host = "localhost";
$user = "root"; // default for XAMPP
$pass = ""; // no password for XAMPP
$dbname = "homies_foods";

// Create connection
$conn = new mysqli($host, $user, $pass, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Database Connection Failed: " . $conn->connect_error);
}
// echo "Connected successfully"; // Uncomment to test
?>
