<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

include '../db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_status'])) {
    $job_id = $_POST['job_id'];
    $status = $_POST['status'];

    $sql = "UPDATE print_jobs SET status = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("si", $status, $job_id);
    $stmt->execute();
    $stmt->close();
}


$sql = "SELECT pj.*, u.username FROM print_jobs pj JOIN users u ON pj.user_id = u.id ORDER BY pj.date_submitted DESC";
$result = $conn->query($sql);
$print_jobs = $result->fetch_all(MYSQLI_ASSOC);

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - PrintHub</title>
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
        .main-content {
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
        .status.Pending { background-color: #ff2c07ff; }
        .status.Approved { background-color: #28a745; }
        .status.Completed { background-color: #007bff; }
        select {
            padding: 5px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        .btn {
            background-color: #4CAF50;
            color: white;
            padding: 5px 10px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        .btn:hover {
            background-color: #45a049;
        }
        a {
            color: #007bff;
            text-decoration: none;
        }
        a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>PrintHub Admin Panel</h1>
        <a href="../logout.php" style="color: white; float: right; margin-top: -30px;">Logout</a>
    </div>

    <div class="main-content">
        <h2>All Print Job Requests</h2>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Customer</th>
                    <th>Branch</th>
                    <th>Paper Size</th>
                    <th>Paper Type</th>
                    <th>Color</th>
                    <th>Copies</th>
                    <th>Cost</th>
                    <th>Pickup Date</th>
                    <th>Pickup Time</th>
                    <th>Payment Method</th>
                    <th>File</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($print_jobs as $job): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($job['id']); ?></td>
                        <td><?php echo htmlspecialchars($job['username']); ?></td>
                        <td><?php echo htmlspecialchars($job['branch']); ?></td>
                        <td><?php echo htmlspecialchars($job['paper_size']); ?></td>
                        <td><?php echo htmlspecialchars($job['paper_type']); ?></td>
                        <td><?php echo htmlspecialchars($job['color_option']); ?></td>
                        <td><?php echo htmlspecialchars($job['copies']); ?></td>
                        <td>₱<?php echo htmlspecialchars($job['cost']); ?></td>
                        <td><?php echo htmlspecialchars($job['preferred_pickup_date']); ?></td>
                        <td><?php echo htmlspecialchars($job['preferred_pickup_time']); ?></td>
                        <td><?php echo htmlspecialchars($job['payment_method']); ?></td>
                        <td>
                            <?php if ($job['file_path']): ?>
                                <a href="<?php echo htmlspecialchars($job['file_path']); ?>" download>Download</a>
                            <?php else: ?>
                                No file
                            <?php endif; ?>
                        </td>
                        <td>
                            <form method="POST" style="display: inline;">
                                <select name="status" onchange="this.form.submit()">
                                    <option value="Pending" <?php if ($job['status'] == 'Pending') echo 'selected'; ?>>Pending</option>
                                    <option value="Approved" <?php if ($job['status'] == 'Approved') echo 'selected'; ?>>Approved</option>
                                    <option value="Completed" <?php if ($job['status'] == 'Completed') echo 'selected'; ?>>Completed</option>
                                </select>
                                <input type="hidden" name="job_id" value="<?php echo $job['id']; ?>">
                                <input type="hidden" name="update_status" value="1">
                            </form>
                        </td>
                        <td><?php echo htmlspecialchars($job['date_submitted']); ?></td>
                        <td>
                            
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
