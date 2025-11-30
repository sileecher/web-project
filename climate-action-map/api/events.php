<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/db.php';

$pdo = getPDO();

$stmt = $pdo->query("
    SELECT
        id, title, city, date_time,
        latitude, longitude,
        capacity,
        (capacity - (
            SELECT COUNT(*) FROM event_participants ep 
            WHERE ep.event_id = events.id
        )) AS remaining
    FROM events
    WHERE status='approved'
");

$events = $stmt->fetchAll(PDO::FETCH_ASSOC);

header('Content-Type: application/json');
echo json_encode($events);
