<?php
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/db.php';

$pdo = getPDO();

/* 1. GERÇEK ZAMANLI GENEL İSTATİSTİKLER [cite: 31] */
$stats = $pdo->query("
    SELECT 
        (SELECT COUNT(*) FROM events WHERE status='approved') as total_events,
        (SELECT COUNT(*) FROM users) as total_users,
        (SELECT COUNT(*) FROM event_participants) as total_participations,
        (SELECT COALESCE(SUM(trees_planted),0) FROM events WHERE status='approved') as trees,
        (SELECT COALESCE(SUM(area_cleaned_m2),0) FROM events WHERE status='approved') as area
    FROM (SELECT 1) AS dummy
")->fetch(PDO::FETCH_ASSOC);

/* 2. YAKLAŞAN ETKİNLİKLER (Kapasite Kısıtlaması ile) [cite: 28, 29] */
$stmt = $pdo->prepare("
    SELECT e.*, 
           (e.capacity - (SELECT COUNT(*) FROM event_participants WHERE event_id = e.id)) as remaining
    FROM events e
    WHERE e.status='approved' AND e.date_time >= NOW()
    ORDER BY e.date_time ASC LIMIT 3
");
$stmt->execute();
$events = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="home-wrapper">
    <section class="hero-immersive">
        <div class="hero-inner reveal-on-scroll">
            <span class="badge soft">UNESCO SDG 13 · Global Climate Action</span>
            <h1>Healing the Planet, <br><span class="accent">One Action at a Time</span></h1>
            <p class="hero-desc">
                Climate change is no longer a distant risk; it is a present crisis causing biodiversity loss and extreme weather. 
                Our platform stands for <strong>local empowerment</strong>—connecting you to verified community actions to restore our ecosystems.
            </p>
            <div class="hero-actions">
                <a href="events.php" class="btn explore-btn">Explore Live Map</a>
                <a href="create_event.php" class="btn ghost">Propose an Initiative</a>
            </div>

            <div class="impact-panel">
                <div class="stat-box">
                    <span class="stat-num counter" data-target="<?= $stats['total_events'] ?>">0</span>
                    <span class="stat-lab">Active Events</span>
                </div>
                <div class="stat-divider"></div>
                <div class="stat-box">
                    <span class="stat-num counter" data-target="<?= $stats['trees'] ?>">0</span>
                    <span class="stat-lab">Trees Planted</span>
                </div>
                <div class="stat-divider"></div>
                <div class="stat-box">
                    <span class="stat-num counter" data-target="<?= $stats['area'] ?>">0</span>
                    <span class="stat-lab">m² Cleaned</span>
                </div>
            </div>
        </div>
    </section>

    <section class="home-section reveal-on-scroll">
        <div class="section-header">
            <h2>How the Platform Works</h2>
            <p>Fostering community participation through simple, transparent steps.</p>
        </div>
        <div class="features-grid">
            <div class="card process-card slide-left">
                <div class="icon">📍</div>
                <h3>Map Discovery</h3>
                <p>Browse the interactive map to find climate events pinned in your city with real-time filters.</p>
            </div>
            <div class="card process-card slide-up">
                <div class="icon">👥</div>
                <h3>Active Participation</h3>
                <p>Join cleanup or planting sessions. [cite_start]Your participation is recorded in the DB instantly[cite: 27].</p>
            </div>
            <div class="card process-card slide-right">
                <div class="icon">✅</div>
                <h3>Admin Moderation</h3>
                [cite_start]<p>All user-proposed events are verified by admins to ensure quality and safety[cite: 42].</p>
            </div>
        </div>
    </section>

    <section class="home-section reveal-on-scroll">
        <div class="section-header">
            <h2>Take Action Now</h2>
            <p>Join before spots run out. [cite_start]Each participation affects resource availability in real-time[cite: 28].</p>
        </div>
        <div class="events-highlight-grid">
            <?php foreach ($events as $event): ?>
                <?php $fill = ($event['capacity'] > 0) ? (100 - ($event['remaining'] / $event['capacity'] * 100)) : 0; ?>
                <div class="card event-modern-card">
                    <div class="card-tag"><?= htmlspecialchars($event['type']) ?></div>
                    <h3><?= htmlspecialchars($event['title']) ?></h3>
                    <p class="location">📍 <?= htmlspecialchars($event['city']) ?> • <?= date('M d', strtotime($event['date_time'])) ?></p>
                    
                    <div class="capacity-bar">
                        <div class="fill" style="width: <?= $fill ?>%"></div>
                    </div>
                    <div class="capacity-info">
                        <span><strong>Remaining:</strong> <?= max(0, (int)$event['remaining']) ?> spots</span>
                        <span><?= (int)$fill ?>% Full</span>
                    </div>

                    <a href="event_detail.php?id=<?= $event['id'] ?>" class="btn full">Join movement</a>
                </div>
            <?php endforeach; ?>
        </div>
    </section>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>