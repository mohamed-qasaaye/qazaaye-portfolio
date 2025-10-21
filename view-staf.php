<?php
include 'db-connect.php'; // Connect to database

// Enable error reporting
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Fetch data from the database
$sql = "SELECT id, name, tell, course FROM staff";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Staff Records</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
</head>
<body>
<div class="container mt-5">
    <h2 class="text-center bg-success  mb-4">Staff Records</h2>
    <?php if ($result && $result->num_rows > 0): ?>
        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Tell</th>
                    <th>Course</th>
                </tr>
            </thead>
            <tbody>
            <?php while($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($row['id']) ?></td>
                    <td><?= htmlspecialchars($row['name']) ?></td>
                    <td><?= htmlspecialchars($row['tell']) ?></td>
                    <td><?= htmlspecialchars($row['course']) ?></td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <div class="alert alert-warning text-center">No records found.</div>
    <?php endif; ?>
</div>
</body>
</html>

<?php
$conn->close();
?>
