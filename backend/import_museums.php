<?php
include 'config.php';

// Load environment variables using parse_ini_file (recommended for .env files)
$envPath = __DIR__ . '/.env';
if (file_exists($envPath)) {
    $env = parse_ini_file($envPath);
    if (isset($env['OPENTRIPMAP_API_KEY'])) {
        $apiKey = $env['OPENTRIPMAP_API_KEY'];
    } else {
        die("❌ API key not found in .env file.");
    }
} else {
    die("❌ .env file not found.");
}

// Get city input from URL
$userInput = isset($_GET['city']) ? $_GET['city'] : 'Paris';

// Strip state/region to help OpenTripMap geocode better
$cityParts = explode(',', $userInput);
$city = trim($cityParts[0]);

// Step 1: Get lat/lon for the city
$geoUrl = "https://api.opentripmap.com/0.1/en/places/geoname?name=" . urlencode($city) . "&apikey=$apiKey";
$geoData = json_decode(file_get_contents($geoUrl), true);

if (!isset($geoData['lat']) || !isset($geoData['lon'])) {
    die("❌ Could not find coordinates for: $userInput");
}

$lat = $geoData['lat'];
$lon = $geoData['lon'];

// Step 2: Search for museums in a 25 km radius
$radiusUrl = "https://api.opentripmap.com/0.1/en/places/radius?radius=25000&lon=$lon&lat=$lat&kinds=museums&format=json&limit=10&apikey=$apiKey";
$places = json_decode(file_get_contents($radiusUrl), true);

if (empty($places)) {
    die("⚠️ No museums found near $userInput.");
}

foreach ($places as $place) {
    $name = $conn->real_escape_string($place['name'] ?? 'Unnamed Museum');
    $category = 'Other';
    $location = $conn->real_escape_string($userInput);
    $address = '';
    $contact = '';
    $website = '';
    $description = '';

    if (!isset($place['xid'])) {
        continue;
    }

    $xid = $place['xid'];
    $detailUrl = "https://api.opentripmap.com/0.1/en/places/xid/$xid?apikey=$apiKey";
    $details = json_decode(file_get_contents($detailUrl), true);

    if (isset($details['address'])) {
        $addressParts = $details['address'];
        $address = $conn->real_escape_string(implode(', ', $addressParts));
    }

    if (isset($details['wikipedia_extracts']['text'])) {
        $description = $conn->real_escape_string($details['wikipedia_extracts']['text']);
    }

    if (isset($details['url'])) {
        $website = $conn->real_escape_string($details['url']);
    }

    $sql = "INSERT INTO museums (name, category, location, address, contact, website, description)
            VALUES ('$name', '$category', '$location', '$address', '$contact', '$website', '$description')";

    $conn->query($sql);
}

echo "✅ Museums imported successfully for $userInput!";
$conn->close();
?>
