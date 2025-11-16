<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'customer') {
    header("Location: ../login.php");
    exit();
}

include '../db_connect.php';

$username = $_SESSION['username'];


$sql = "SELECT * FROM branches";
$result = $conn->query($sql);
$branches = $result->fetch_all(MYSQLI_ASSOC);

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Dashboard - PrintHub</title>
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
        .branch-container {
            background-color: white;
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 50px;
            margin-right: 60%;
            margin-bottom: 20px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .branch-container h3 {
            color: #333;
            margin-bottom: 10px;
            font-size: 30px;
        }
        .branch-container p {
            color: #666;
            margin-bottom: 15px;
            font-size: 30px;
        }
        .btn {
            background-color: goldenrod;
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }
        .btn:hover {
            background-color: goldenrod;
        }
        .maincontent h2 {
            font-size: 50px;
        }
    </style>
</head>
<body>
    <div class="header">
        <img src="../PrintHub_LOGO.png" alt="PrintHub Logo" style="height: 40px; vertical-align: middle; margin-right: 10px;">
        <h1 style="display: inline; vertical-align: middle; margin-left: 60px;">Welcome to PrintHub, <?php echo htmlspecialchars($username); ?></h1>
    </div>

    <div class="sidebar">
        <a href="#branches">Branches</a>
        <a href="profile.php">Profile Information</a>
        <a href="transactions.php">Transaction History</a>
        <a href="../logout.php">Logout</a>
    </div>

    <div class="main-content" id="branches">
        <h2>Our Branches</h2>
        <?php foreach ($branches as $branch): ?>
            <div class="branch-container">
                <h3><?php echo htmlspecialchars($branch['branch_name']); ?></h3>
                <p><?php echo htmlspecialchars($branch['location']); ?></p>
                <a href="submit_print.php?branch=<?php echo urlencode($branch['branch_name']); ?>" class="btn">Submit a Print Job</a>
            </div>
        <?php endforeach; ?>
    </div>
</body>
</html>
