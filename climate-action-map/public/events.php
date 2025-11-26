<?php
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/db.php';

$pdo = getPDO();

/* -------------------------------------------------------
   FETCH APPROVED EVENTS
------------------------------------------------------- */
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

    <div id="map" class="map"></div>

    <div class="grid two-cols">
        <?php foreach ($events as $event): ?>
            <div class="card">
                <h3><?php echo htmlspecialchars($event['title']); ?></h3>

                <p>
                    <?php echo htmlspecialchars($event['type']); ?> •
                    <?php echo htmlspecialchars($event['city']); ?>
                </p>

                <p><?php echo date('M d, Y H:i', strtotime($event['date_time'])); ?></p>

                <p>
                    <strong>Remaining:</strong>
                    <?php echo max(0, (int)$event['remaining']); ?>/<?php echo $event['capacity']; ?>
                </p>

                <?php if ((int)$event['remaining'] <= 0): ?>
                    <div class="badge danger">Full</div>
                <?php endif; ?>

                <a class="btn"
                   href="<?php echo BASE_URL; ?>/public/event_detail.php?id=<?php echo $event['id']; ?>">
                    View details
                </a>
            </div>
        <?php endforeach; ?>

        <?php if (empty($events)): ?>
            <p>No approved events yet.</p>
        <?php endif; ?>
    </div>
</section>

<script>
    const eventsData = <?php echo json_encode($events); ?>;
</script>

<script src="<?php echo BASE_URL; ?>/assets/js/map.js"></script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
