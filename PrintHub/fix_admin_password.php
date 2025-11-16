<?php
include 'db_connect.php';

$username = 'admin';
$password = 'admin123';
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

$sql = "UPDATE users SET password = ? WHERE username = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $hashed_password, $username);

if ($stmt->execute()) {
    echo "Password updated successfully for user '$username'.\n";
    echo "New hash: $hashed_password\n";
} else {
    echo "Error updating password: " . $stmt->error . "\n";
}

$stmt->close();
$conn->close();
?>
