<?php
include 'db_connect.php';

$sql = "SELECT id, username, password, role FROM users";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo "Users in database:\n";
    while($row = $result->fetch_assoc()) {
        echo "ID: " . $row["id"]. " - Username: " . $row["username"]. " - Role: " . $row["role"]. "\n";
    }
} else {
    echo "No users found.\n";
}

$conn->close();
?>
