<?php
header("Content-Type: application/json");
require_once("config/db.php");

/* Validate required fields */
if (
    empty($_POST['user_id']) ||
    empty($_POST['address_line']) ||
    empty($_POST['city']) ||
    empty($_POST['pincode'])
) {
    echo json_encode([
        "status" => false,
        "message" => "Required fields are missing"
    ]);
    exit;
}

$user_id = $_POST['user_id'];
$address_line = $_POST['address_line'];
$landmark = $_POST['landmark'] ?? '';
$city = $_POST['city'];
$pincode = $_POST['pincode'];
$address_type = $_POST['address_type'] ?? 'HOME';
$is_default = $_POST['is_default'] ?? 0;

/* Build location query */
$location = urlencode("$address_line, $landmark, $city, $pincode");

/* Default Chennai coordinates */
$latitude = 13.0827;
$longitude = 80.2707;

/* OpenStreetMap Geocoding API */
$geo_url = "https://nominatim.openstreetmap.org/search?format=json&q=$location";

$opts = [
    "http" => [
        "header" => "User-Agent: GroceryConnectApp/1.0\r\n"
    ]
];

$context = stream_context_create($opts);
$response = @file_get_contents($geo_url, false, $context);

if ($response !== false) {
    $data = json_decode($response, true);

    if (!empty($data)) {
        $latitude = $data[0]['lat'];
        $longitude = $data[0]['lon'];
    }
}

try {
    /* If default address, reset others */
    if ($is_default == 1) {
        $reset = $conn->prepare(
            "UPDATE user_addresses SET is_default = 0 WHERE user_id = ?"
        );
        $reset->execute([$user_id]);
    }

    /* Insert address */
    $stmt = $conn->prepare(
        "INSERT INTO user_addresses
        (user_id, address_line, landmark, city, pincode,
         latitude, longitude, address_type, is_default)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)"
    );

    $stmt->execute([
        $user_id,
        $address_line,
        $landmark,
        $city,
        $pincode,
        $latitude,
        $longitude,
        $address_type,
        $is_default
    ]);

    echo json_encode([
        "status" => true,
        "message" => "Address added successfully",
        "latitude" => $latitude,
        "longitude" => $longitude
    ]);

} catch (Exception $e) {
    echo json_encode([
        "status" => false,
        "message" => "Failed to add address"
    ]);
}
