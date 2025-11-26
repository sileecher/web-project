<?php
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/db.php';

$pdo = getPDO();

/* ---------------------------------------------
   TOTAL STATS
--------------------------------------------- */
$totalEvents = $pdo->query("SELECT COUNT(*) AS cnt FROM events WHERE status='approved'")
                   ->fetch()['cnt'] ?? 0;

$totalParticipants = $pdo->query("SELECT COUNT(*) AS cnt FROM event_participants")
                         ->fetch()['cnt'] ?? 0;

/* ---------------------------------------------
   FEATURED EVENTS
--------------------------------------------- */
$featured = $pdo->query("
    SELECT e.*, (e.capacity - COUNT(ep.id)) AS remaining
    FROM events e
    LEFT JOIN event_participants ep ON e.id = ep.event_id
    WHERE e.status='approved'
    GROUP BY e.id
    ORDER BY e.date_time ASC
    LIMIT 3
")->fetchAll();
?>

<section class="hero">
    <div>
        <h1>Climate Action & Participation Map</h1>

        <p>
            Discover and join local climate initiatives like tree planting, cleanup campaigns,
            workshops, and advocacy events.
        </p>

        <div class="stats">
            <div><strong><?php echo $totalEvents; ?></strong><span>Approved Events</span></div>
            <div><strong><?php echo $totalParticipants; ?></strong><span>Total Participants</span></div>
            <div><strong>1000+</strong><span>Trees Pledged</span></div>
        </div>

        <a class="btn" href="<?php echo BASE_URL; ?>/public/events.php">Browse Events</a>
    </div>

    <div class="card">
        <h3>Why participate?</h3>
        <ul>
            <li>Support local organizers and learn new skills.</li>
            <li>Protect biodiversity and reduce pollution.</li>
            <li>Meet people who care about climate action.</li>
        </ul>
    </div>
</section>


<section>
    <h2>Featured Events</h2>

    <div class="grid">
        <?php foreach ($featured as $event): ?>
            <div class="card">
                <h3><?php echo htmlspecialchars($event['title']); ?></h3>

                <p>
                    <?php echo htmlspecialchars($event['city']); ?> • 
                    <?php echo date('M d, Y H:i', strtotime($event['date_time'])); ?>
                </p>

                <p>
                    <?php echo nl2br(htmlspecialchars(substr($event['description'], 0, 120))); ?>...
                </p>

                <p>
                    <strong>Remaining slots:</strong>
                    <?php echo max(0, (int)$event['remaining']); ?>
                </p>

                <a class="btn"
                   href="<?php echo BASE_URL; ?>/public/event_detail.php?id=<?php echo $event['id']; ?>">
                    View
                </a>
            </div>
        <?php endforeach; ?>

        <?php if (empty($featured)): ?>
            <p>No events yet. Be the first to propose one!</p>
        <?php endif; ?>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
