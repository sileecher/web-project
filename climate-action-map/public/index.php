<?php
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/db.php';

$pdo = getPDO();

/* ======================
   STATS (DB'den Eksiksiz Çekim)
====================== */
$eventCount = $pdo->query("SELECT COUNT(*) FROM events WHERE status='approved'")->fetchColumn();
$participantCount = $pdo->query("SELECT COUNT(*) FROM event_participants")->fetchColumn();
$cityCount = $pdo->query("SELECT COUNT(DISTINCT city) FROM events WHERE status='approved'")->fetchColumn();

/* ======================
   IMPACT (Ağaç ve Alan Verileri)
====================== */
$impact = $pdo->query("
    SELECT 
        COALESCE(SUM(trees_planted),0) AS trees,
        COALESCE(SUM(area_cleaned_m2),0) AS area
    FROM events
    WHERE status='approved'
")->fetch(PDO::FETCH_ASSOC);

/* ======================
   UPCOMING EVENTS (Eksiksiz Döngü ve Kalan Kontenjan)
====================== */
$stmt = $pdo->prepare("
    SELECT id, title, description, image_path, city, type, date_time, capacity,
           (capacity - (SELECT COUNT(*) FROM event_participants WHERE event_id = events.id)) as remaining
    FROM events
    WHERE status='approved' AND date_time >= NOW()
    ORDER BY date_time ASC LIMIT 3
");
$stmt->execute();
$events = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<main class="home-main">

<section class="hero-immersive">
    <div class="hero-inner reveal-on-scroll">
        <span class="badge soft">UNESCO SDG 13 · Climate Action</span>

        <h1>
            Healing the Planet,<br>
            <span class="accent">One Action at a Time</span>
        </h1>

        <p class="hero-desc">
            Climate change is no longer a distant risk — it is a present global crisis. 
            Join our map-based platform to take part in local climate initiatives.
        </p>

        <div class="hero-actions">
            <a href="events.php" class="btn explore-btn">Explore Events</a>
            <a href="create_event.php" class="btn ghost">Propose Action</a>
        </div>

        <div class="hero-stats-panel">
            <div class="stat-group">
                <div class="stat">
                    <span class="stat-number"><?= (int)$eventCount ?></span>
                    <span class="stat-label">Approved Events</span>
                </div>
                <div class="stat">
                    <span class="stat-number"><?= (int)$participantCount ?></span>
                    <span class="stat-label">Participants</span>
                </div>
                <div class="stat">
                    <span class="stat-number"><?= (int)$cityCount ?></span>
                    <span class="stat-label">Cities</span>
                </div>
            </div>
            <div class="stat-divider"></div>
            <div class="stat-group impact-stats">
                <div class="stat">
                    <span class="stat-number"><?= number_format($impact['trees']) ?></span>
                    <span class="stat-label">Trees Planted</span>
                </div>
                <div class="stat">
                    <span class="stat-number"><?= number_format($impact['area']) ?> m²</span>
                    <span class="stat-label">Area Cleaned</span>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="home-section reveal-on-scroll">
    <div class="section-header">
        <h2 class="section-title">Upcoming Events</h2>
        <p>Recently approved events with remaining capacity. [cite_start]Your action affects availability in real-time[cite: 28, 31].</p>
    </div>

    <div class="features-grid">
        <?php if (count($events) === 0): ?>
            <p>No upcoming events available yet.</p>
        <?php endif; ?>

        <?php foreach ($events as $event): ?>
            <?php 
                $img = (!empty($event['image_path']) && file_exists($_SERVER['DOCUMENT_ROOT'] . $event['image_path'])) 
                       ? $event['image_path'] : '/assets/img/pic1.jpg'; 
            ?>
            <div class="card event-card-modern">
                <img src="<?= htmlspecialchars($img) ?>" class="event-img" alt="">
                <div class="card-body">
                    <span class="type-tag"><?= htmlspecialchars($event['type']) ?></span>
                    <h3><?= htmlspecialchars($event['title']) ?></h3>
                    <p class="meta">📍 <?= htmlspecialchars($event['city']) ?> • <?= date('M d, Y', strtotime($event['date_time'])) ?></p>
                    
                    <p class="desc-short"><?= htmlspecialchars(mb_strimwidth($event['description'], 0, 80, '…')) ?></p>
                    
                    <div class="capacity-box">
                        <div class="progress-bar">
                            <div class="fill" style="width: 65%;"></div>
                        </div>
                        <span class="remaining"><strong>Remaining:</strong> <?= max(0, (int)$event['remaining']) ?></span>
                    </div>
                    
                    <a href="event_detail.php?id=<?= (int)$event['id'] ?>" class="btn-view full">View details</a>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>

</main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>