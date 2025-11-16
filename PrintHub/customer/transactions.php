<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'customer') {
    header("Location: ../login.php");
    exit();
}

include '../db_connect.php';

$user_id = $_SESSION['user_id'];

$sql = "SELECT pj.*, u.username FROM print_jobs pj JOIN users u ON pj.user_id = u.id WHERE pj.user_id = ? ORDER BY pj.date_submitted DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$transactions = $result->fetch_all(MYSQLI_ASSOC);

$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaction History - PrintHub</title>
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
            background-color: #000000;
            color: white;
            padding: 15px;
            position: fixed;
            top: 0;
            width: 100%;
            z-index: 1000;
        }
        .sidebar {
            width: 200px;
            background-color: #000000;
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
        table {
            width: 100%;
            border-collapse: collapse;
            background-color: white;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th {
            background-color: #f2f2f2;
            color: #333;
        }
        tr:hover {
            background-color: #f5f5f5;
        }
        .status {
            padding: 5px 10px;
            border-radius: 4px;
            color: white;
        }
        .status.Pending { background-color: #ffc107; }
        .status.Approved { background-color: #28a745; }
        .status.Completed { background-color: #0088ffff; }
        
    </style>
</head>
<body>
    <div class="header">
        <h1>PrintHub - Transaction History</h1>
    </div>

    <div class="sidebar">
        <a href="dashboard.php">Dashboard</a>
        <a href="profile.php">Profile Information</a>
        <a href="#transactions">Transaction History</a>
        <a href="../logout.php">Logout</a>
    </div>

    <div class="main-content">
        <h2>Your Print Job History</h2>
        <table>
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Branch</th>
                    <th>Paper Size</th>
                    <th>Color</th>
                    <th>Copies</th>
                    <th>Cost</th>
                    <th>Pickup Date</th>
                    <th>Pickup Time</th>
                    <th>Payment Method</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($transactions as $transaction): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($transaction['date_submitted']); ?></td>
                        <td><?php echo htmlspecialchars($transaction['branch']); ?></td>
                        <td><?php echo htmlspecialchars($transaction['paper_size']); ?></td>
                        <td><?php echo htmlspecialchars($transaction['color_option']); ?></td>
                        <td><?php echo htmlspecialchars($transaction['copies']); ?></td>
                        <td>₱<?php echo htmlspecialchars($transaction['cost']); ?></td>
                        <td><?php echo htmlspecialchars($transaction['preferred_pickup_date']); ?></td>
                        <td><?php echo htmlspecialchars($transaction['preferred_pickup_time']); ?></td>
                        <td><?php echo htmlspecialchars($transaction['payment_method']); ?></td>
                        <td><span class="status <?php echo htmlspecialchars($transaction['status']); ?>"><?php echo htmlspecialchars($transaction['status']); ?></span></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
