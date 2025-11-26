<?php
// Manual script to seed events from a public climate-related API or fallback examples.
require_once __DIR__ . '/../includes/db.php';

$pdo = getPDO();
$sourceUrl = 'https://api.openaq.org/v2/cities?country=TR&limit=6';
$events = [];

$response = @file_get_contents($sourceUrl);
if ($response) {
    $data = json_decode($response, true);
    foreach ($data['results'] as $index => $row) {
        $city = $row['city'] ?? 'Turkey';
        $events[] = [
            'title' => 'Clean Air Check • ' . $city,
            'city' => $city,
            'type' => 'cleanup',
            'description' => 'Community meetup to review local air quality and plan mitigation steps based on OpenAQ data.',
            'date_time' => date('Y-m-d H:i:s', strtotime('+' . ($index + 1) . ' days 10:00')),
            'latitude' => $row['coordinates']['latitude'] ?? 39.0,
            'longitude' => $row['coordinates']['longitude'] ?? 35.0,
        ];
    }
}

if (empty($events)) {
    $events = [
        [
            'title' => 'Biodiversity Walk • Ankara',
            'city' => 'Ankara',
            'type' => 'workshop',
            'description' => 'Guided nature walk collecting flora observations to share with local schools.',
            'date_time' => date('Y-m-d H:i:s', strtotime('+2 days 09:00')),
            'latitude' => 39.9334,
            'longitude' => 32.8597,
        ],
        [
            'title' => 'Shoreline Cleanup • Izmir',
            'city' => 'İzmir',
            'type' => 'cleanup',
            'description' => 'Volunteer-led trash removal along the gulf with real-time waste tracking.',
            'date_time' => date('Y-m-d H:i:s', strtotime('+3 days 10:30')),
            'latitude' => 38.4237,
            'longitude' => 27.1428,
        ],
    ];
}

$inserted = 0;
$insert = $pdo->prepare('INSERT INTO events (title, type, description, city, address, latitude, longitude, date_time, capacity, created_by, status, created_at) VALUES (?,?,?,?,?,?,?,?,?,?,"approved",NOW())');
foreach ($events as $event) {
    // Skip if a similar event already exists for the same date/time and city
    $exists = $pdo->prepare('SELECT id FROM events WHERE title=? AND city=? AND DATE(date_time)=DATE(?) LIMIT 1');
    $exists->execute([$event['title'], $event['city'], $event['date_time']]);
    if ($exists->fetch()) {
        continue;
    }
    $insert->execute([
        $event['title'],
        $event['type'],
        $event['description'],
        $event['city'],
        $event['city'] . ' center',
        $event['latitude'],
        $event['longitude'],
        $event['date_time'],
        30,
        1 // created_by admin
    ]);
    $inserted++;
}

echo "Imported {$inserted} events from API/fallback.\n";
