<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/db.php';

requireLogin();

$eventId = (int)($_POST['event_id'] ?? 0);
$pdo = getPDO();
$pdo->beginTransaction();

try {
    $stmt = $pdo->prepare("SELECT capacity, status FROM events WHERE id=? FOR UPDATE");
    $stmt->execute([$eventId]);
    $event = $stmt->fetch();

    if (!$event || $event['status'] !== 'approved') {
        throw new Exception('Event not available');
    }

    $countStmt = $pdo->prepare("SELECT COUNT(*) AS cnt FROM event_participants WHERE event_id=?");
    $countStmt->execute([$eventId]);
    $joined = $countStmt->fetch()['cnt'];

    if ($joined >= $event['capacity']) {
        throw new Exception('Event is full');
    }

    // Duplicate join prevention
    $existing = $pdo->prepare("SELECT id FROM event_participants WHERE event_id=? AND user_id=?");
    $existing->execute([$eventId, currentUser()['id']]);

    if ($existing->fetch()) {
        throw new Exception('Already joined');
    }

    $insert = $pdo->prepare("
        INSERT INTO event_participants (event_id, user_id, joined_at)
        VALUES (?,?,?)
    ");
    $insert->execute([$eventId, currentUser()['id'], date('Y-m-d H:i:s')]);

    $pdo->commit();

    header('Location: ' . BASE_URL . '/public/event_detail.php?id=' . $eventId . '&msg=' . urlencode('Joined successfully!'));
    exit;

} catch (Exception $e) {
    $pdo->rollBack();
    header('Location: ' . BASE_URL . '/public/event_detail.php?id=' . $eventId . '&error=' . urlencode($e->getMessage()));
    exit;
}
?>
