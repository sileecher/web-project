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
$eventPlaceholders = [
    [
        'type' => 'Coastal Cleanup',
        'title' => 'Blue Shoreline Sweep',
        'city' => 'Izmir',
        'date_time' => date('Y-m-d H:i:s', strtotime('+5 days')),
        'capacity' => 80,
        'remaining' => 26,
        'id' => 0,
    ],
    [
        'type' => 'Tree Planting',
        'title' => 'Green Corridor Planting',
        'city' => 'Ankara',
        'date_time' => date('Y-m-d H:i:s', strtotime('+12 days')),
        'capacity' => 120,
        'remaining' => 54,
        'id' => 0,
    ],
    [
        'type' => 'River Revival',
        'title' => 'Riverbank Recovery Day',
        'city' => 'Istanbul',
        'date_time' => date('Y-m-d H:i:s', strtotime('+18 days')),
        'capacity' => 60,
        'remaining' => 19,
        'id' => 0,
    ],
];
$eventsToShow = $events;
if (count($eventsToShow) < 3) {
    foreach ($eventPlaceholders as $placeholder) {
        if (count($eventsToShow) >= 3) {
            break;
        }
        $eventsToShow[] = $placeholder;
    }
}
?>

<div class="home-wrapper">
    <section class="hero-immersive">
        <div class="hero-inner reveal-on-scroll">
            <div class="hero-copy">
                <span class="badge soft">Climate Action Map · UNESCO SDG 13</span>
                <h1>Climate Action, <br><span class="accent">Made Visible</span></h1>
                <p class="hero-desc">
                    Climate change is no longer a distant risk; it is a present crisis causing biodiversity loss, rising seas, and extreme weather.
                    Climate Action Map turns concern into action by making local climate solutions visible, trackable, and community-led.
                </p>
                <p class="hero-desc">
                    We stand for transparency, safety, and measurable impact: every event is verified, every volunteer hour is counted, and every
                    cleanup or tree planting is recorded so communities can see progress in real time.
                </p>
                <div class="hero-actions">
                    <a href="events.php" class="btn explore-btn">Explore Live Map</a>
                    <a href="create_event.php" class="btn ghost">Propose an Initiative</a>
                    <a href="#community-stories" class="btn ghost">Scroll to Reviews</a>
                </div>
                <div class="hero-highlights">
                    <div>
                        <h3>Why It Matters</h3>
                        <p>Local climate action restores ecosystems faster, protects public health, and keeps cities resilient.</p>
                    </div>
                    <div>
                        <h3>How It Works</h3>
                        <p>Discover verified events on the map, join in seconds, and log impact after every activity.</p>
                    </div>
                </div>
            </div>

            <div class="hero-side">
                <div class="impact-panel">
                    <div class="stat-box">
                        <span class="stat-num counter" data-target="<?= $stats['total_events'] ?>">0</span>
                        <span class="stat-lab">Active Events</span>
                    </div>
                    <div class="stat-box">
                        <span class="stat-num counter" data-target="<?= $stats['total_participations'] ?>">0</span>
                        <span class="stat-lab">Participants</span>
                    </div>
                    <div class="stat-box">
                        <span class="stat-num counter" data-target="<?= $stats['total_users'] ?>">0</span>
                        <span class="stat-lab">Total Members</span>
                    </div>
                    <div class="stat-box">
                        <span class="stat-num counter" data-target="<?= $stats['trees'] ?>">0</span>
                        <span class="stat-lab">Trees Planted</span>
                    </div>
                    <div class="stat-box">
                        <span class="stat-num counter" data-target="<?= $stats['area'] ?>">0</span>
                        <span class="stat-lab">m² Rivers & Coastlines Cleaned</span>
                    </div>
                </div>

                <div class="hero-side-card">
                    <h3>What Makes Us Different</h3>
                    <ul>
                        <li>Verified events and safety checks before any listing goes live.</li>
                        <li>Real-time capacity tracking so volunteers can join before spots fill.</li>
                        <li>Impact totals updated from community actions across cities.</li>
                    </ul>
                </div>
                <div class="hero-side-card secondary">
                    <h3>For Organizations</h3>
                    <p>
                        Host corporate climate days, sponsor supplies, or partner with local leaders to expand your sustainability impact.
                        Get verified reporting for stakeholders with transparent, community-backed data.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <section class="home-section reveal-on-scroll mission-section">
        <div class="section-header">
            <h2>Why Climate Action Matters</h2>
            <p>Climate change affects food security, water access, and public health. Local action is the fastest way to protect ecosystems.</p>
        </div>
        <div class="mission-grid">
            <div class="card mission-card slide-left reveal-on-scroll">
                <h3>What We Stand For</h3>
                <p>
                    Climate Action Map is a community-first platform that makes every cleanup, tree planting, and awareness session discoverable.
                    We believe the best climate solutions happen when neighbors lead, and data proves the impact.
                </p>
            </div>
            <div class="card mission-card slide-up reveal-on-scroll">
                <h3>How It Works</h3>
                <p>
                    Volunteers find events on the map, join with one click, and receive reminders. Organizers track attendance, share outcomes,
                    and inspire others with verified results.
                </p>
            </div>
            <div class="card mission-card slide-right reveal-on-scroll">
                <h3>What Organizations Can Do</h3>
                <p>
                    NGOs, schools, and companies can host climate days, sponsor supplies, or partner on cleanups to reach more people and multiply impact.
                </p>
            </div>
        </div>
    </section>

    <section class="home-section reveal-on-scroll">
        <div class="section-header">
            <h2>How the Platform Works</h2>
            <p>Fostering community participation through simple, transparent steps.</p>
        </div>
        <div class="features-grid">
            <div class="card process-card slide-left reveal-on-scroll">
                <div class="icon">📍</div>
                <h3>Map Discovery</h3>
                <p>Browse the interactive map to find climate events pinned in your city with real-time filters.</p>
            </div>
            <div class="card process-card slide-up reveal-on-scroll">
                <div class="icon">👥</div>
                <h3>Active Participation</h3>
                <p>Join cleanup or planting sessions. [cite_start]Your participation is recorded in the DB instantly[cite: 27].</p>
            </div>
            <div class="card process-card slide-right reveal-on-scroll">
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
            <?php foreach ($eventsToShow as $event): ?>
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

                    <?php if ((int)$event['id'] > 0): ?>
                        <a href="event_detail.php?id=<?= $event['id'] ?>" class="btn full">Join movement</a>
                    <?php else: ?>
                        <a href="events.php" class="btn full">View details</a>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="home-section reveal-on-scroll partners-section">
        <div class="section-header">
            <h2>Partner With Climate Action Map</h2>
            <p>Scale your impact through collaborative campaigns, verified reporting, and community storytelling.</p>
        </div>
        <div class="partners-grid">
            <div class="card partner-card slide-left reveal-on-scroll">
                <h3>Host Climate Events</h3>
                <p>Publish cleanup drives, tree planting sessions, or climate workshops that reach local volunteers quickly.</p>
            </div>
            <div class="card partner-card slide-up reveal-on-scroll">
                <h3>Support With Resources</h3>
                <p>Provide gloves, saplings, recycling bins, or transportation for volunteer teams.</p>
            </div>
            <div class="card partner-card slide-right reveal-on-scroll">
                <h3>Share Impact Reports</h3>
                <p>Upload verified results, photos, and progress metrics to inspire future initiatives.</p>
            </div>
        </div>
    </section>

    <section id="community-stories" class="home-section reveal-on-scroll">
        <div class="section-header">
            <h2>Community Reviews & Stories</h2>
            <p>Scroll through real moments from volunteers and organizers creating visible climate action.</p>
        </div>
        <div class="slider-wrapper">
            <button class="carousel-btn" id="prevBtn" aria-label="Previous story">‹</button>
            <div class="slider-viewport">
                <div class="slider-track" id="sliderTrack">
                    <div class="slide-card">
                        <h3>“From zero to 120 volunteers.”</h3>
                        <p>
                            Our coastal cleanup filled in two days. The live map and capacity counter helped us manage attendance while tracking
                            every kilogram of waste collected.
                        </p>
                    </div>
                    <div class="slide-card">
                        <h3>“We found our first tree-planting partners.”</h3>
                        <p>
                            As a school club, we used the platform to connect with a local NGO for saplings and tools. The verified event listing
                            gave families confidence to join.
                        </p>
                    </div>
                    <div class="slide-card">
                        <h3>“Our company’s climate day became a movement.”</h3>
                        <p>
                            Employee volunteers registered on the map, and we shared results afterward. The dashboard made it easy to report impact
                            to stakeholders.
                        </p>
                    </div>
                </div>
            </div>
            <button class="carousel-btn" id="nextBtn" aria-label="Next story">›</button>
        </div>
    </section>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
