<?php
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/db.php';

$pdo = getPDO();

/* TOTAL STATS */
$totalEvents = $pdo->query("SELECT COUNT(*) AS cnt FROM events WHERE status='approved'")
                   ->fetch()['cnt'] ?? 0;

$totalParticipants = $pdo->query("SELECT COUNT(*) AS cnt FROM event_participants")
                         ->fetch()['cnt'] ?? 0;

/* FEATURED EVENTS */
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

<main class="home-main">
    <section class="hero hero-green">
        <div class="hero-text">
            <h1>Climate Action & Participation Map</h1>

            <p>
                Discover and join local climate initiatives like tree planting,
                cleanup campaigns, workshops, and educational events.
            </p>

            <div class="hero-actions">
                <a class="btn" href="<?php echo BASE_URL; ?>/public/events.php">
                    Browse events
                </a>

                <a class="btn ghost" href="<?php echo BASE_URL; ?>/public/create_event.php">
                    Propose an event
                </a>
            </div>

            <div class="hero-stats">
                <div>
                    <span class="stat-number"><?php echo (int)$totalEvents; ?></span>
                    <span class="stat-label">approved events</span>
                </div>
                <div>
                    <span class="stat-number"><?php echo (int)$totalParticipants; ?></span>
                    <span class="stat-label">total participants</span>
                </div>
            </div>
        </div>

        <div class="hero-side-card">
            <h2>How it works</h2>
            <ul>
                <li>Explore events on the interactive map</li>
                <li>Join activities that match your interests and city</li>
                <li>Propose your own community event</li>
                <li>Help organize local climate action</li>
            </ul>
        </div>
    </section>

    <section class="features-grid">
        <article class="card feature-card">
            <h3>Map-based discovery</h3>
            <p>See upcoming events pinned on a map with city and date filters.</p>
        </article>

        <article class="card feature-card">
            <h3>Community-driven</h3>
            <p>Organizers create events; participants can join, comment, and share feedback.</p>
        </article>

        <article class="card feature-card">
            <h3>Moderated for quality</h3>
            <p>Admins review newly created events before they appear publicly.</p>
        </article>
    </section>

    <section class="home-section">
        <div class="section-header">
            <h2>Upcoming highlighted events</h2>
            <p>Recently approved events with remaining capacity.</p>
        </div>

        <div class="grid three-cols">
            <?php foreach ($featured as $event): ?>
                <div class="card">
                    <h3><?php echo htmlspecialchars($event['title']); ?></h3>

                    <p class="meta">
                        <?php echo htmlspecialchars($event['type']); ?>
                        • <?php echo htmlspecialchars($event['city']); ?>
                        • <?php echo date('M d, Y H:i', strtotime($event['date_time'])); ?>
                    </p>

                    <p><strong>Remaining:</strong>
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
</main>


<?php require_once __DIR__ . '/../includes/footer.php'; ?>
