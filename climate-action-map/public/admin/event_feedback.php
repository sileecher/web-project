<?php
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/db.php';

requireAdmin();
$pdo = getPDO();

$eventId = isset($_GET['event_id']) ? (int)$_GET['event_id'] : 0;

$eventStmt = $pdo->prepare("SELECT id, title, date_time, city FROM events WHERE id = ?");
$eventStmt->execute([$eventId]);
$event = $eventStmt->fetch();

if (!$event) {
    echo "<section class='card'><h1>Event not found</h1><p>Invalid event ID.</p></section>";
    require_once __DIR__ . '/../../includes/footer.php';
    exit;
}

$summaryStmt = $pdo->prepare("
    SELECT COUNT(*) AS total, AVG(rating) AS avg_rating
    FROM event_feedback
    WHERE event_id = ?
");
$summaryStmt->execute([$eventId]);
$summary = $summaryStmt->fetch();

$listStmt = $pdo->prepare("
    SELECT ef.*, u.name AS user_name
    FROM event_feedback ef
    JOIN users u ON u.id = ef.user_id
    WHERE ef.event_id = ?
    ORDER BY ef.created_at DESC
");
$listStmt->execute([$eventId]);
$feedbacks = $listStmt->fetchAll();
?>
<main class="page">
    <h1>Feedback for: <?= htmlspecialchars($event['title']) ?></h1>
    <p>
        <strong>Date:</strong>
        <?= htmlspecialchars(date('M d, Y H:i', strtotime($event['date_time']))) ?>
        &nbsp;|&nbsp;
        <strong>City:</strong>
        <?= htmlspecialchars($event['city']) ?>
    </p>

    <section class="stats-grid" style="margin-top:18px;">
        <div class="stat-card">
            <h3>Average rating</h3>
            <p style="font-size:1.8rem; font-weight:700;">
                <?= $summary && $summary['avg_rating'] !== null ? number_format($summary['avg_rating'], 2) . " / 5" : "N/A" ?>
            </p>
        </div>
        <div class="stat-card">
            <h3>Total feedback</h3>
            <p style="font-size:1.8rem; font-weight:700;">
                <?= (int)($summary['total'] ?? 0) ?>
            </p>
        </div>
    </section>

    <section style="margin-top:24px;">
        <h2>All feedback</h2>

        <?php if (!$feedbacks): ?>
            <p>No feedback has been submitted for this event yet.</p>
        <?php else: ?>
            <div class="table-responsive">
                <table class="admin-table">
                    <tr>
                        <th>User</th>
                        <th>Rating</th>
                        <th>Feedback</th>
                        <th>Date</th>
                    </tr>
                    <?php foreach ($feedbacks as $fb): ?>
                        <tr>
                            <td><?= htmlspecialchars($fb['user_name']) ?></td>
                            <td><?= (int)$fb['rating'] ?>/5</td>
                            <td>
                                <?php if ($fb['feedback']): ?>
                                    <?= nl2br(htmlspecialchars($fb['feedback'])) ?>
                                <?php else: ?>
                                    <em>No text feedback</em>
                                <?php endif; ?>
                            </td>
                            <td><?= htmlspecialchars($fb['created_at']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </table>
            </div>
        <?php endif; ?>
    </section>
</main>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
