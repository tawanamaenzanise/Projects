<?php
// Database connection variables
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "s23167787s21128888s22156241";  

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
} else {
    // Connection is successful but avoid printing this in production
    // echo "Connected successfully to the database!";
}
?>
