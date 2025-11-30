<?php
header('Content-Type: application/json');

$lat = isset($_GET['lat']) ? floatval($_GET['lat']) : null;
$lng = isset($_GET['lng']) ? floatval($_GET['lng']) : null;

if (!$lat || !$lng) {
    echo json_encode(["error" => "Missing lat/lng"]);
    exit;
}

$url = "https://api.openaq.org/v2/latest?coordinates={$lat},{$lng}&radius=5000";

echo file_get_contents($url);
