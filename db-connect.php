<?php
$servername = "localhost";
$username = "root";
$password = ""; // Leave empty if no password
$dbname = "school_db"; // Use the DB name you created in Step 1

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
