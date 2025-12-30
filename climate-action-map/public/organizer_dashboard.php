<?php
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/db.php';

requireLogin();

$pdo = getPDO();
$user = currentUser();
$userId = (int)$user['id'];

$stmt = $pdo->prepare("
    SELECT 
        e.id,
        e.title,
        e.status,
        e.date_time,
        e.capacity,
        e.finished_at,
        COUNT(ep.id) AS joined_count
    FROM events e
    LEFT JOIN event_participants ep ON ep.event_id = e.id
    WHERE e.created_by = ?
    GROUP BY e.id
    ORDER BY e.created_at DESC
");
$stmt->execute([$userId]);
$events = $stmt->fetchAll();
?>

<section class="card">
    <h1>My Events</h1>

    <?php if (empty($events)): ?>
        <p>You haven't created any events yet.</p>
    <?php else: ?>
        <table class="event-table">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Date</th>
                    <th>Status</th>
                    <th>Participants</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>

            <?php foreach ($events as $e): ?>
                <?php
                    $isFinished =
                        $e['finished_at'] !== null
                        || strtotime($e['date_time']) < time();
                ?>
                <tr>
                    <td>
                        <?= htmlspecialchars($e['title']) ?>
                        <?php if ($isFinished): ?>
                            <span class="badge finished">Finished</span>
                        <?php endif; ?>
                    </td>

                    <td><?= date('M d, Y H:i', strtotime($e['date_time'])) ?></td>

                    <td>
                        <span class="status <?= htmlspecialchars($e['status']) ?>">
                            <?= ucfirst(htmlspecialchars($e['status'])) ?>
                        </span>
                    </td>

                    <td><?= (int)$e['joined_count'] ?> / <?= (int)$e['capacity'] ?></td>

                    <td>
                        <a class="btn-small"
                           href="event_detail.php?id=<?= (int)$e['id'] ?>">
                            View
                        </a>

                        <?php if (!$isFinished): ?>
                            <a class="btn-small"
                               href="edit_event.php?id=<?= (int)$e['id'] ?>">
                                Edit
                            </a>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>

            </tbody>
        </table>
    <?php endif; ?>
</section>

<style>
.event-table {
    width: 100%;
    border-collapse: collapse;
}
.event-table th,
.event-table td {
    padding: 10px;
    border-bottom: 1px solid #244;
}

.status.approved { color: #4cffb0; }
.status.pending  { color: #ffd166; }
.status.rejected { color: #ff6b6b; }

.badge.finished {
    margin-left: 6px;
    padding: 2px 8px;
    font-size: 12px;
    border-radius: 8px;
    background: #444;
    color: #fff;
}
</style>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
