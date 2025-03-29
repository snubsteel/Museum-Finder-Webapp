<?php
// Show errors
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Load environment variables
$envPath = __DIR__ . '/.env';
if (file_exists($envPath)) {
    $env = parse_ini_file($envPath);
    
    // Database credentials from .env
    $dbHost     = $env['DB_HOST'] ?? '';
    $dbUsername = $env['DB_USERNAME'] ?? '';
    $dbPassword = $env['DB_PASSWORD'] ?? '';
    $dbName     = $env['DB_NAME'] ?? '';
    
    // API key from .env
    $apiKey     = $env['OPENTRIPMAP_API_KEY'] ?? '';
} else {
    die("Error: .env file not found. Please create one in the backend directory.");
}

// DB connection
$conn = new mysqli($dbHost, $dbUsername, $dbPassword, $dbName);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
