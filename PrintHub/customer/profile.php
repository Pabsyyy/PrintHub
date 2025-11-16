<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'customer') {
    header("Location: ../login.php");
    exit();
}

include '../db_connect.php';

$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile Information - PrintHub</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
        }
        .header {
            background-color: black;
            color: white;
            padding: 15px;
            position: fixed;
            top: 0;
            width: 100%;
            z-index: 1000;
        }
        .sidebar {
            width: 200px;
            background-color: black;
            color: white;
            position: fixed;
            height: 100%;
            padding-top: 60px;
        }
        .sidebar a {
            display: block;
            padding: 15px;
            color: white;
            text-decoration: none;
            border-bottom: 1px solid goldenrod;
        }
        .sidebar a:hover {
            background-color: goldenrod;
        }
        .main-content {
            margin-left: 200px;
            padding: 80px 20px 20px 20px;
        }
        .profile-container {
            background-color: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            max-width: 500px;
        }
        h2 {
            margin-bottom: 20px;
            color: #333;
        }
        p {
            margin-bottom: 10px;
            color: #555;
        }
        .label {
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>PrintHub - Profile Information</h1>
    </div>

    <div class="sidebar">
        <a href="dashboard.php">Dashboard</a>
        <a href="#profile">Profile Information</a>
        <a href="transactions.php">Transaction History</a>
        <a href="../logout.php">Logout</a>
    </div>

    <div class="main-content">
        <div class="profile-container">
            <h2>Your Profile</h2>
            <p><span class="label">Username:</span> <?php echo htmlspecialchars($username); ?></p>
            <p><span class="label">Role:</span> Customer</p>
            <p><span class="label">User ID:</span> <?php echo htmlspecialchars($user_id); ?></p>
        </div>
    </div>
</body>
</html>
