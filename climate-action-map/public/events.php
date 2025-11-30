<?php
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/db.php';

$pdo = getPDO();

$stmt = $pdo->query("
    SELECT e.*, (e.capacity - COUNT(ep.id)) AS remaining
    FROM events e
    LEFT JOIN event_participants ep ON e.id = ep.event_id
    WHERE e.status='approved'
    GROUP BY e.id
    ORDER BY e.date_time ASC
");
$events = $stmt->fetchAll();
?>

<section>
    <h1>Events Map & List</h1>
    <p>Explore approved climate events and join before capacity runs out!</p>

    <!-- MAP -->
    <div id="map" class="map"></div>

    <!-- EVENT LIST -->
    <div class="grid two-cols">
        <?php foreach ($events as $event): ?>
            <div class="card">
                <h3><?= htmlspecialchars($event['title']) ?></h3>

                <p><?= htmlspecialchars($event['type']) ?> • <?= htmlspecialchars($event['city']) ?></p>

                <p><?= date('M d, Y H:i', strtotime($event['date_time'])) ?></p>

                <p><strong>Remaining:</strong>
                    <?= max(0, $event['remaining']) ?>/<?= $event['capacity'] ?>
                </p>

                <div class="card-actions">
                    <a class="btn"
                       href="<?= BASE_URL ?>/public/event_detail.php?id=<?= $event['id'] ?>">
                        View details
                    </a>

                    <?php if (isAdmin()): ?>
                        <a class="badge"
                           href="<?= BASE_URL ?>/public/admin/event_edit.php?id=<?= $event['id'] ?>">
                            Edit
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- MAP JS (HER ŞEYDEN SONRA YÜKLENİR) -->
<script src="<?= BASE_URL ?>/assets/js/map.js?v=100"></script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>