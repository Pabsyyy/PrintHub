<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'customer') {
    header("Location: ../login.php");
    exit();
}

include '../db_connect.php';

$user_id = $_SESSION['user_id'];
$branch = isset($_GET['branch']) ? $_GET['branch'] : '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $paper_size = $_POST['paper_size'];
    $paper_type = $_POST['paper_type'];
    $color_option = $_POST['color_option'];
    $copies = (int)$_POST['copies'];
    $preferred_pickup_date = $_POST['preferred_pickup_date'];
    $preferred_pickup_time = $_POST['preferred_pickup_time'];
    $payment_method = $_POST['payment_method'];

    // Calculate cost 
    $base_cost = ($color_option == 'Colored') ? 5 : 2;
    $cost = $copies * $base_cost;

    // Handle file upload
    $file_path = '';
    if (isset($_FILES['print_file']) && $_FILES['print_file']['error'] == 0) {
        $upload_dir = '../uploads/';
        $file_name = basename($_FILES['print_file']['name']);
        $file_path = $upload_dir . time() . '_' . $file_name;

        if (move_uploaded_file($_FILES['print_file']['tmp_name'], $file_path)) {
           
        } else {
            $error = "File upload failed.";
        }
    }

    if (!isset($error)) {
        $sql = "INSERT INTO print_jobs (user_id, branch, paper_size, paper_type, color_option, copies, cost, file_path, preferred_pickup_date, preferred_pickup_time, payment_method) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("issssiissss", $user_id, $branch, $paper_size, $paper_type, $color_option, $copies, $cost, $file_path, $preferred_pickup_date, $preferred_pickup_time, $payment_method);

        if ($stmt->execute()) {
            header("Location: dashboard.php?success=1");
            exit();
        } else {
            $error = "Failed to submit print job.";
        }
        $stmt->close();
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Submit Print Job - PrintHub</title>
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
        .form-container {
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
        label {
            display: block;
            margin-bottom: 5px;
            color: #555;
        }
        select, input[type="number"], input[type="file"], input[type="date"], input[type="time"] {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        .btn {
            background-color: goldenrod;
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            width: 100%;
        }
        .btn:hover {
            background-color: goldenrod;
        }
        .error {
            color: red;
            margin-bottom: 15px;
        }
        .cost-display {
            font-weight: bold;
            color: #333;
            margin-bottom: 15px;
        }
    </style>
    <script>
        function calculateCost() {
            const colorOption = document.getElementById('color_option').value;
            const copies = document.getElementById('copies').value;
            const baseCost = colorOption === 'Colored' ? 5 : 2;
            const totalCost = copies * baseCost;
            document.getElementById('cost_display').innerText = 'Total Cost: ₱' + totalCost.toFixed(2);
        }
    </script>
</head>
<body>
    <div class="header">
        <h1>PrintHub - Submit Print Job</h1>
    </div>

    <div class="sidebar">
        <a href="dashboard.php">Dashboard</a>
        <a href="profile.php">Profile Information</a>
        <a href="transactions.php">Transaction History</a>
        <a href="../logout.php">Logout</a>
    </div>

    <div class="main-content">
        <div class="form-container">
            <h2>Submit Print Job for <?php echo htmlspecialchars($branch); ?></h2>
            <?php if (isset($error)) echo "<p class='error'>$error</p>"; ?>
            <form method="POST" enctype="multipart/form-data">
                <label for="paper_size">Paper Size:</label>
                <select name="paper_size" id="paper_size" required>
                    <option value="A4">A4</option>
                    <option value="Letter">Letter</option>
                    <option value="Long">Long</option>
                </select>

                <label for="paper_type">Paper Type:</label>
                <select name="paper_type" required>
                    <option value="Bond">Bond</option>
                    <option value="Photo">Photo</option>
                    <option value="Matte">Matte</option>
                    <option value="Glossy">Glossy</option>
                </select>

                <label for="color_option">Color Option:</label>
                <select name="color_option" id="color_option" onchange="calculateCost()" required>
                    <option value="Black & White">Black & White</option>
                    <option value="Colored">Colored</option>
                </select>

                <label for="copies">Number of Copies:</label>
                <input type="number" name="copies" id="copies" min="1" value="1" onchange="calculateCost()" required>

                <div class="cost-display" id="cost_display">Total Cost: ₱2.00</div>

                <label for="print_file">Upload File:</label>
                <input type="file" name="print_file" accept="*" required>

                <label for="preferred_pickup_date">Preferred Pickup Date:</label>
                <input type="date" name="preferred_pickup_date" required>

                <label for="preferred_pickup_time">Preferred Pickup Time:</label>
                <input type="time" name="preferred_pickup_time" required>

                <label for="payment_method">Payment Method:</label>
                <select name="payment_method" required>
                    <option value="Cash">Cash</option>
                    <option value="GCash">GCash</option>
                    <option value="PayMaya">PayMaya</option>
                    <option value="Bank Transfer">Bank Transfer</option>
                </select>

                <button type="submit" class="btn">Submit Print Job</button>
            </form>
        </div>
    </div>
</body>
</html>
