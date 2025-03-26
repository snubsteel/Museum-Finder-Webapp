<?php
include 'config.php';

$sql = "SELECT * FROM museums";
$result = $conn->query($sql);

$museums = [];

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $museums[] = $row;
    }
}

header('Content-Type: application/json');
echo json_encode($museums);

$conn->close();
?>
