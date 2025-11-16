<?php
include 'db_connect.php';

$sql = "ALTER TABLE print_jobs MODIFY COLUMN status ENUM('Pending', 'Approved', 'Completed', 'Ready for pickup') DEFAULT 'Pending'";
if ($conn->query($sql) === TRUE) {
    echo "Status column updated successfully.";
} else {
    echo "Error updating status column: " . $conn->error;
}

$conn->close();
?>
