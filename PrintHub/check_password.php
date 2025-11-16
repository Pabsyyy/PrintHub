<?php
include 'db_connect.php';

$username = 'admin';
$password = 'admin123';

$sql = "SELECT password FROM users WHERE username = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 1) {
    $user = $result->fetch_assoc();
    if (password_verify($password, $user['password'])) {
        echo "Password is correct.";
    } else {
        echo "Password is incorrect.";
    }
} else {
    echo "User not found.";
}

$stmt->close();
$conn->close();
?>
