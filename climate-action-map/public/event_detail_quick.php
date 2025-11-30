<?php
require_once __DIR__.'/../includes/db.php';
$pdo = getPDO();

$id = (int)($_GET['id'] ?? 0);

$stmt = $pdo->prepare("SELECT * FROM events WHERE id=?");
$stmt->execute([$id]);
$e = $stmt->fetch();

if (!$e) { echo "Event not found"; exit; }
?>

<h2><?= htmlspecialchars($e['title']) ?></h2>
<p><strong>Type:</strong> <?= htmlspecialchars($e['type']) ?></p>
<p><strong>City:</strong> <?= htmlspecialchars($e['city']) ?></p>
<p><strong>Date:</strong> <?= date('M d, Y H:i', strtotime($e['date_time'])) ?></p>

<p><?= nl2br(htmlspecialchars($e['description'])) ?></p>

<a href="/public/event_detail.php?id=<?= $e['id'] ?>" class="btn">
    Go to full page →
</a>
