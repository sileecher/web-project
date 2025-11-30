<?php
require_once __DIR__ . '/../includes/db.php';

$pdo = getPDO();
$id = (int)($_GET['id'] ?? 0);

$stmt = $pdo->prepare("
    SELECT e.*,
           (e.capacity - COUNT(ep.id)) AS remaining
    FROM events e
    LEFT JOIN event_participants ep ON ep.event_id = e.id
    WHERE e.id=?
    GROUP BY e.id
");
$stmt->execute([$id]);
$e = $stmt->fetch();

if (!$e) {
    echo json_encode(["error" => "Not found"]);
    exit;
}

echo json_encode([
    "id" => $e["id"],
    "title" => $e["title"],
    "city" => $e["city"],
    "date" => date("M d, Y H:i", strtotime($e["date_time"])),
    "description" => $e["description"],
    "remaining" => max(0, (int)$e["remaining"])
]);
