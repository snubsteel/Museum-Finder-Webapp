<?php
include 'config.php';
include 'api_helper.php';

// Set headers for JSON response
header('Content-Type: application/json');

// Optional filters from query parameters
$location = isset($_GET['location']) ? $conn->real_escape_string($_GET['location']) : null;
$category = isset($_GET['category']) ? $conn->real_escape_string($_GET['category']) : null;
$searchQuery = isset($_GET['query']) ? $conn->real_escape_string($_GET['query']) : null;
$skipApi = isset($_GET['skip_api']) && $_GET['skip_api'] === 'true';

// Flag to indicate if we're falling back to the API
$fallingBackToApi = false;

// Step 1: Search in the database first
$query = "SELECT * FROM museums";
$conditions = [];

if ($location) {
    $conditions[] = "LOWER(location) LIKE LOWER('%" . trim($location) . "%')";
}

if ($category) {
    $conditions[] = "LOWER(category) = LOWER('" . trim($category) . "')";
}

if ($searchQuery) {
    $conditions[] = "(
        LOWER(name) LIKE LOWER('%" . trim($searchQuery) . "%') OR
        LOWER(description) LIKE LOWER('%" . trim($searchQuery) . "%')
    )";
}

if (!empty($conditions)) {
    $query .= " WHERE " . implode(" AND ", $conditions);
}

$query .= " ORDER BY name ASC LIMIT 50";

$result = $conn->query($query);
$museums = [];

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        // Add source marker
        $row['source'] = 'database';
        $museums[] = $row;
    }
}

// Step 2: If no results found in the database, try the API if we have a location
if (empty($museums) && $location && !$skipApi) {
    $fallingBackToApi = true;
    
    // Get museums from API
    $apiResults = searchMuseumsApi($location, $category);
    
    if ($apiResults['status'] === 'success' && !empty($apiResults['results'])) {
        // Save the API results to the database for future searches
        $saveResult = saveMuseumsToDatabase($apiResults['results'], $conn);
        
        // Add source marker to results
        foreach ($apiResults['results'] as &$museum) {
            $museum['source'] = 'api';
            
            // Remove extra API metadata before returning to client
            if (isset($museum['raw_data'])) {
                unset($museum['raw_data']);
            }
        }
        
        // Add API results to our response
        $museums = $apiResults['results'];
    }
}

// If we have a searchQuery, we need to filter results manually
if ($searchQuery && !empty($museums)) {
    $searchQuery = strtolower($searchQuery);
    $filteredMuseums = [];
    
    foreach ($museums as $museum) {
        if (
            strpos(strtolower($museum['name']), $searchQuery) !== false ||
            (isset($museum['description']) && strpos(strtolower($museum['description']), $searchQuery) !== false)
        ) {
            $filteredMuseums[] = $museum;
        }
    }
    
    $museums = $filteredMuseums;
}

// Return results
echo json_encode([
    "status" => "success",
    "count" => count($museums),
    "results" => $museums,
    "source" => $fallingBackToApi ? "api_fallback" : "database",
    "fallback_activated" => $fallingBackToApi
]);

$conn->close();
?>
