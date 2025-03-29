<?php
// Set headers for JSON response
header('Content-Type: application/json');

// Load environment variables
$envPath = __DIR__ . '/.env';
if (file_exists($envPath)) {
    $env = parse_ini_file($envPath);
    if (isset($env['OPENTRIPMAP_API_KEY'])) {
        $apiKey = $env['OPENTRIPMAP_API_KEY'];
    } else {
        echo json_encode([
            "status" => "error",
            "message" => "API key not found in .env file."
        ]);
        exit;
    }
} else {
    echo json_encode([
        "status" => "error",
        "message" => ".env file not found."
    ]);
    exit;
}

// Get location from URL parameter
$location = isset($_GET['location']) ? trim($_GET['location']) : '';

if (empty($location)) {
    echo json_encode([
        "status" => "error",
        "message" => "Location parameter is required."
    ]);
    exit;
}

// Step 1: Get coordinates for the location using geoname API
$geoUrl = "https://api.opentripmap.com/0.1/en/places/geoname?name=" . urlencode($location) . "&apikey=$apiKey";

$geoResponse = @file_get_contents($geoUrl);
if ($geoResponse === false) {
    echo json_encode([
        "status" => "error",
        "message" => "Could not connect to OpenTripMap geoname API."
    ]);
    exit;
}

$geoData = json_decode($geoResponse, true);
if (!isset($geoData['lat']) || !isset($geoData['lon'])) {
    echo json_encode([
        "status" => "error",
        "message" => "Could not find coordinates for: $location"
    ]);
    exit;
}

$lat = $geoData['lat'];
$lon = $geoData['lon'];

// Step 2: Search for museums using the radius endpoint
$radius = isset($_GET['radius']) ? intval($_GET['radius']) : 25000; // Default 25km radius
$limit = isset($_GET['limit']) ? intval($_GET['limit']) : 20; // Default 20 results

$radiusUrl = "https://api.opentripmap.com/0.1/en/places/radius?radius=$radius&lon=$lon&lat=$lat&kinds=museums&format=json&limit=$limit&apikey=$apiKey";

$radiusResponse = @file_get_contents($radiusUrl);
if ($radiusResponse === false) {
    echo json_encode([
        "status" => "error",
        "message" => "Could not connect to OpenTripMap radius API."
    ]);
    exit;
}

$places = json_decode($radiusResponse, true);
if (empty($places)) {
    echo json_encode([
        "status" => "success",
        "count" => 0,
        "results" => []
    ]);
    exit;
}

// Step 3: Get detailed information for each place
$museums = [];
$detailsFetched = 0;

foreach ($places as $place) {
    // Limit the number of detailed API calls to avoid timeouts
    if ($detailsFetched >= 10) break;
    
    if (!isset($place['xid'])) continue;
    
    $xid = $place['xid'];
    $detailUrl = "https://api.opentripmap.com/0.1/en/places/xid/$xid?apikey=$apiKey";
    
    $detailsResponse = @file_get_contents($detailUrl);
    if ($detailsResponse === false) continue;
    
    $details = json_decode($detailsResponse, true);
    $detailsFetched++;
    
    $museum = [
        'name' => $place['name'] ?? 'Unnamed Museum',
        'category' => 'Art', // Default category, can be refined with more API data
        'location' => $location,
        'address' => '',
        'contact' => '',
        'website' => '',
        'description' => '',
        'source' => 'live_api',
        'distance' => round($place['dist'] / 1000, 2) . ' km'
    ];
    
    // Extract address if available
    if (isset($details['address'])) {
        $addressParts = [];
        foreach ($details['address'] as $key => $value) {
            if (!empty($value)) {
                $addressParts[] = $value;
            }
        }
        $museum['address'] = implode(', ', $addressParts);
    }
    
    // Extract description from Wikipedia if available
    if (isset($details['wikipedia_extracts']['text'])) {
        $museum['description'] = $details['wikipedia_extracts']['text'];
    }
    
    // Add website if available
    if (isset($details['url'])) {
        $museum['website'] = $details['url'];
    }
    
    $museums[] = $museum;
}

// Return results
echo json_encode([
    "status" => "success",
    "count" => count($museums),
    "results" => $museums,
    "location" => [
        "name" => $location,
        "lat" => $lat,
        "lon" => $lon
    ]
]);
?>
