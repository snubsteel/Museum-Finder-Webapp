<?php
/**
 * API Helper for OpenTripMap
 * Provides reusable functions to interact with the OpenTripMap API
 */

// Load environment variables
function getApiKey() {
    $envPath = __DIR__ . '/.env';
    if (file_exists($envPath)) {
        $env = parse_ini_file($envPath);
        if (isset($env['OPENTRIPMAP_API_KEY'])) {
            return $env['OPENTRIPMAP_API_KEY'];
        }
    }
    return null;
}

/**
 * Get coordinates for a location using OpenTripMap geoname API
 * 
 * @param string $location Location to search for
 * @return array|null Array with lat and lon keys or null if not found
 */
function getCoordinates($location) {
    $apiKey = getApiKey();
    if (!$apiKey) {
        return null;
    }

    $geoUrl = "https://api.opentripmap.com/0.1/en/places/geoname?name=" . urlencode($location) . "&apikey=$apiKey";
    $geoResponse = @file_get_contents($geoUrl);
    
    if ($geoResponse === false) {
        return null;
    }

    $geoData = json_decode($geoResponse, true);
    if (!isset($geoData['lat']) || !isset($geoData['lon'])) {
        return null;
    }

    return [
        'lat' => $geoData['lat'],
        'lon' => $geoData['lon'],
        'name' => $geoData['name'] ?? $location
    ];
}

/**
 * Get museums near the specified coordinates
 * 
 * @param float $lat Latitude
 * @param float $lon Longitude
 * @param int $radius Search radius in meters
 * @param int $limit Maximum number of results
 * @return array Array of museums
 */
function getMuseumsNearby($lat, $lon, $radius = 25000, $limit = 20) {
    $apiKey = getApiKey();
    if (!$apiKey) {
        return [];
    }

    $radiusUrl = "https://api.opentripmap.com/0.1/en/places/radius?radius=$radius&lon=$lon&lat=$lat&kinds=museums&format=json&limit=$limit&apikey=$apiKey";
    $radiusResponse = @file_get_contents($radiusUrl);
    
    if ($radiusResponse === false) {
        return [];
    }

    return json_decode($radiusResponse, true) ?: [];
}

/**
 * Get detailed information for a place
 * 
 * @param string $xid OpenTripMap XID
 * @return array|null Place details or null if not found
 */
function getPlaceDetails($xid) {
    $apiKey = getApiKey();
    if (!$apiKey || !$xid) {
        return null;
    }

    $detailUrl = "https://api.opentripmap.com/0.1/en/places/xid/$xid?apikey=$apiKey";
    $detailsResponse = @file_get_contents($detailUrl);
    
    if ($detailsResponse === false) {
        return null;
    }

    return json_decode($detailsResponse, true);
}

/**
 * Search and fetch museum data from OpenTripMap API
 * 
 * @param string $location Location to search for
 * @param string $category Optional category filter
 * @return array Array with status, count, and results keys
 */
function searchMuseumsApi($location, $category = null) {
    // Get coordinates for the location
    $coordinates = getCoordinates($location);
    if (!$coordinates) {
        return [
            'status' => 'error',
            'message' => "Could not find coordinates for: $location",
            'results' => []
        ];
    }

    // Get nearby museums
    $places = getMuseumsNearby($coordinates['lat'], $coordinates['lon']);
    if (empty($places)) {
        return [
            'status' => 'success',
            'count' => 0,
            'results' => []
        ];
    }

    // Fetch details for each place
    $museums = [];
    $detailsFetched = 0;

    foreach ($places as $place) {
        // Limit the number of detailed API calls to avoid timeouts
        if ($detailsFetched >= 10) break;
        
        if (!isset($place['xid'])) continue;
        
        $details = getPlaceDetails($place['xid']);
        if (!$details) continue;
        
        $detailsFetched++;
        
        $museumCategory = determineCategoryFromApi($details, $place);
        
        // Skip if category filter is applied and doesn't match
        if ($category && strtolower($museumCategory) !== strtolower($category)) {
            continue;
        }
        
        $addressStr = '';
        if (isset($details['address'])) {
            $addressParts = [];
            foreach ($details['address'] as $key => $value) {
                if (!empty($value)) {
                    $addressParts[] = $value;
                }
            }
            $addressStr = implode(', ', $addressParts);
        }
        
        $description = '';
        if (isset($details['wikipedia_extracts']['text'])) {
            $description = $details['wikipedia_extracts']['text'];
        }
        
        $website = '';
        if (isset($details['url'])) {
            $website = $details['url'];
        }
        
        $museums[] = [
            'name' => $place['name'] ?? 'Unnamed Museum',
            'category' => $museumCategory,
            'location' => $coordinates['name'],
            'address' => $addressStr,
            'contact' => '',
            'website' => $website,
            'description' => $description,
            'distance' => round($place['dist'] / 1000, 2) . ' km',
            'raw_data' => [
                'xid' => $place['xid'],
                'lat' => $place['point']['lat'] ?? null,
                'lon' => $place['point']['lon'] ?? null
            ]
        ];
    }

    return [
        'status' => 'success',
        'count' => count($museums),
        'results' => $museums,
        'location' => [
            'name' => $coordinates['name'],
            'lat' => $coordinates['lat'],
            'lon' => $coordinates['lon']
        ]
    ];
}

/**
 * Try to determine the museum category from API data
 * 
 * @param array $details The place details
 * @param array $place The place basic info
 * @return string The determined category
 */
function determineCategoryFromApi($details, $place) {
    // Default category
    $category = 'Other';
    
    // Check kinds for category hints
    if (isset($place['kinds'])) {
        $kinds = explode(',', $place['kinds']);
        
        if (in_array('art_galleries', $kinds) || 
            in_array('arts_centres', $kinds) || 
            strpos(strtolower($place['name']), 'art') !== false) {
            $category = 'Art';
        } elseif (in_array('historic', $kinds) || 
                 in_array('monuments', $kinds) || 
                 in_array('archaeology', $kinds) ||
                 strpos(strtolower($place['name']), 'histor') !== false) {
            $category = 'History';
        } elseif (in_array('science', $kinds) || 
                 in_array('science_museums', $kinds) ||
                 strpos(strtolower($place['name']), 'science') !== false) {
            $category = 'Science';
        } elseif (in_array('childrens_museums', $kinds) ||
                 strpos(strtolower($place['name']), 'children') !== false) {
            $category = 'Children';
        }
    }
    
    // Also check the name for hints
    if ($category === 'Other' && isset($details['name'])) {
        $name = strtolower($details['name']);
        if (strpos($name, 'art') !== false) {
            $category = 'Art';
        } elseif (strpos($name, 'histor') !== false) {
            $category = 'History';
        } elseif (strpos($name, 'science') !== false) {
            $category = 'Science';
        } elseif (strpos($name, 'children') !== false) {
            $category = 'Children';
        }
    }
    
    return $category;
}

/**
 * Save museums from API results to the database
 * 
 * @param array $museums Array of museum data
 * @param mysqli $conn Database connection
 * @return array Array with success count and errors
 */
function saveMuseumsToDatabase($museums, $conn) {
    $result = [
        'success' => 0,
        'errors' => []
    ];
    
    foreach ($museums as $museum) {
        $name = $conn->real_escape_string($museum['name']);
        $category = $conn->real_escape_string($museum['category']);
        $location = $conn->real_escape_string($museum['location']);
        $address = $conn->real_escape_string($museum['address']);
        $contact = $conn->real_escape_string($museum['contact'] ?? '');
        $website = $conn->real_escape_string($museum['website']);
        $description = $conn->real_escape_string($museum['description']);
        
        // Check if museum already exists to avoid duplicates
        $checkSql = "SELECT id FROM museums WHERE name = '$name' AND location = '$location'";
        $checkResult = $conn->query($checkSql);
        
        if ($checkResult && $checkResult->num_rows > 0) {
            // Museum already exists, skip
            continue;
        }
        
        $sql = "INSERT INTO museums (name, category, location, address, contact, website, description)
                VALUES ('$name', '$category', '$location', '$address', '$contact', '$website', '$description')";
        
        if ($conn->query($sql)) {
            $result['success']++;
        } else {
            $result['errors'][] = "Error saving museum '$name': " . $conn->error;
        }
    }
    
    return $result;
}
?>
