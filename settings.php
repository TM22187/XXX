<?php

// Database configuration
$host = "feenix-mariadb.swin.edu.au";
$user = "s105690590"; // Your student ID
$pwd = "minh105690590"; // Your database password
$sql_db = "s105690590_db"; // Your database name

// Connect to the database
$conn = new mysqli($host, $user, $pwd, $sql_db);

// Check the connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

?>