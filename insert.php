<?php
include 'db-connect.php'; // Connect to database

ini_set('display_errors', 1);
error_reporting(E_ALL);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['name'], $_POST['tell'], $_POST['course']) &&
        !empty($_POST['name']) && !empty($_POST['tell']) && !empty($_POST['course'])) {
        
        $name = $_POST['name'];
        $tell = $_POST['tell'];
        $course = $_POST['course'];

        $stmt = $conn->prepare("INSERT INTO staff (name, tell, course) VALUES (?, ?, ?)");
        if ($stmt) {
            $stmt->bind_param("sss", $name, $tell, $course);

            if ($stmt->execute()) {
                echo "Record submitted successfully.";
            } else {
                echo "Execute failed: " . $stmt->error;
            }

            $stmt->close();
        } else {
            echo "Prepare failed: " . $conn->error;
        }

        $conn->close();
    } else {
        echo "All fields are required.";
    }
} else {
    echo "Invalid request.";
}
?>