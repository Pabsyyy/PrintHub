<?php
include 'db_connect.php';

$sql = "DESCRIBE print_jobs";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo "Table structure for print_jobs:\n";
    while($row = $result->fetch_assoc()) {
        echo "Field: " . $row["Field"]. " - Type: " . $row["Type"] . "\n";
    }
} else {
    echo "No results.\n";
}

$conn->close();
?>
