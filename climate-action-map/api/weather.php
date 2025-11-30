<?php
header('Content-Type: application/json');

$lat = isset($_GET['lat']) ? floatval($_GET['lat']) : null;
$lng = isset($_GET['lng']) ? floatval($_GET['lng']) : null;

if (!$lat || !$lng) {
    echo json_encode(["error" => "Missing lat/lng"]);
    exit;
}

$url = "https://api.open-meteo.com/v1/forecast?latitude={$lat}&longitude={$lng}&current_weather=true";

echo file_get_contents($url);
