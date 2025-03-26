<?php
include 'config.php';

// Get search term from URL
$query = isset($_GET['query']) ? $conn->real_escape_string($_GET['query']) : '';

$sql = "SELECT * FROM museums 
        WHERE name LIKE '%$query%'
        OR category LIKE '%$query%'
        OR location LIKE '%$query%'
        OR address LIKE '%$query%'";

$result = $conn->query($sql);

$museums = [];

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $museums[] = $row;
    }
}

header('Content-Type: application/json');
echo json_encode($museums);

$conn->close();
?>
