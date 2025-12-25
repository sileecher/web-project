<?php
// public/index.php

require_once __DIR__ . '/../includes/db.php';
$pdo = getPDO();

/* -------------------------
   Optional: water column var mı?
-------------------------- */
$hasWater = false;
try {
    $stmt = $pdo->query("SHOW COLUMNS FROM events LIKE 'water_saved_liters'");
    $hasWater = (bool)$stmt->fetch();
} catch (Throwable $e) {
    $hasWater = false;
}

/* -------------------------
   GLOBAL STATS (DB)
-------------------------- */
$sqlStats = "
SELECT
  (SELECT COUNT(*) FROM events WHERE status='approved') AS total_events,
  (SELECT COUNT(*) FROM users WHERE status='active') AS total_users,
  (SELECT COUNT(*) FROM event_participants) AS total_participations,
  (SELECT COALESCE(SUM(trees_planted),0) FROM events WHERE status='approved') AS trees,
  (SELECT COALESCE(SUM(area_cleaned_m2),0) FROM events WHERE status='approved') AS area
";

if ($hasWater) {
    $sqlStats .= ",
  (SELECT COALESCE(SUM(water_saved_liters),0) FROM events WHERE status='approved') AS water
";
}

$sqlStats .= " FROM (SELECT 1) AS dummy";

$stats = $pdo->query($sqlStats)->fetch(PDO::FETCH_ASSOC);

/* -------------------------
   UPCOMING EVENTS (NEXT 3) - en yakın tarihli
   capacity dolmamış olanlar
-------------------------- */
$upcomingSql = "
SELECT
  e.*,
  (e.capacity - (SELECT COUNT(*) FROM event_participants WHERE event_id = e.id)) AS remaining,
  (SELECT COUNT(*) FROM event_participants WHERE event_id = e.id) AS joined
FROM events e
WHERE e.status='approved'
  AND e.date_time >= NOW()
ORDER BY e.date_time ASC
LIMIT 3
";
$events = $pdo->query($upcomingSql)->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Climate Action & Participation Map</title>

  <!-- senin mevcut css -->
  <link rel="stylesheet" href="/web-project/climate-action-map/assets/css/style.css">

  <!-- senin mevcut js -->
  <script defer src="/web-project/climate-action-map/assets/js/main.js"></script>

  <!-- homepage override (tek kutu + temiz akış) -->
  <style>
    .home-main { display:flex; flex-direction:column; gap:56px; padding-bottom:60px; }

    .hero-clean{
      max-width: 1100px;
      margin: 28px auto 0;
      padding: 56px 64px;
      border-radius: 28px;
      background: linear-gradient(160deg, rgba(12, 40, 30, 0.78), rgba(3, 14, 10, 0.92));
      border: 1px solid rgba(77,240,207,0.28);
      box-shadow: 0 34px 90px rgba(0,0,0,0.6);
    }
    .hero-clean h1{ font-size: 3rem; line-height:1.1; margin: 0 0 14px; }
    .hero-clean .hero-desc{ max-width: 760px; font-size:1.05rem; margin-top: 10px; }

    .hero-stats{
      display:flex; flex-wrap:wrap;
      gap: 28px 46px;
      margin-top: 28px;
      padding-top: 22px;
      border-top: 1px solid rgba(77,240,207,0.16);
    }
    .stat{ min-width: 160px; }
    .stat-number{ font-size: 2.1rem; font-weight: 750; color: var(--accent); }
    .stat-label{ display:block; font-size: 0.75rem; letter-spacing:0.08em; text-transform:uppercase; color: var(--text-muted); }

    .home-section{ max-width: 1100px; margin: 0 auto; padding: 0 20px; }
    .section-title{ font-size: 1.8rem; margin-bottom: 14px; }
    .glass-info-card{ padding: 34px 38px; border-radius: 22px; }

    .upcoming-grid{
      display:grid;
      grid-template-columns: repeat(3, minmax(0,1fr));
      gap: 18px;
    }
    @media (max-width: 980px){
      .upcoming-grid{ grid-template-columns: 1fr; }
      .hero-clean{ padding: 42px 26px; }
      .hero-clean h1{ font-size: 2.4rem; }
    }

    .event-meta{ color: var(--text-muted); font-size: .92rem; margin-top: 6px; }
    .event-kpi{ margin-top: 10px; display:flex; justify-content:space-between; gap:10px; color: var(--text-muted); font-size: .88rem; }

    .btn-view{ text-decoration:none; }
  </style>
</head>

<body>
<?php require_once __DIR__ . '/../includes/header.php'; ?>

<main class="home-main">

  <!-- HERO -->
  <section class="hero-clean reveal-on-scroll">

  <div class="hero-grid">

    <!-- SOL TARAF -->
    <div class="hero-left">
      <h1>
        Climate Action & <span class="text-accent">Community Participation</span>
      </h1>

      <p class="hero-desc">
        A verified, data-driven platform that connects people with real
        climate action events such as tree planting, cleanups and
        environmental education.
      </p>

      <div class="hero-actions">
        <a href="events.php" class="btn explore-btn">🌍 Explore Map</a>
        <a href="register.php" class="btn ghost">✍️ Sign Up</a>
      </div>
    </div>

    <!-- SAĞ TARAF (STAT KUTUSU) -->
    <div class="hero-stats-box">

      <div class="stat-row">
        🌳 <strong><?= $stats['trees'] ?></strong>
        <span>Trees Planted</span>
      </div>

      <div class="stat-row">
        🧹 <strong><?= $stats['area'] ?></strong>
        <span>m² Cleaned Area</span>
      </div>

      <div class="stat-row">
        👥 <strong><?= $stats['total_users'] ?></strong>
        <span>Active Users</span>
      </div>

      <div class="stat-row">
        📅 <strong><?= $stats['total_events'] ?></strong>
        <span>Approved Events</span>
      </div>

      <div class="stat-row">
        ✅ <strong><?= $stats['total_participations'] ?></strong>
        <span>Total Participations</span>
      </div>

    </div>

  </div>

</section>

  <!-- WHY -->
  <section class="home-section reveal-on-scroll">
    <h2 class="section-title">Why This Platform Exists</h2>
    <div class="glass-info-card">
      <p>
        Climate change requires local, measurable, and transparent action. Many community initiatives remain
        fragmented or unverifiable. This platform centralizes verified events and makes participation measurable.
      </p>
      <p style="margin-top:10px;">
        Admin approval ensures quality, while the database preserves impact metrics (trees planted, area cleaned)
        and participation records permanently.
      </p>
    </div>
  </section>

  <!-- HOW -->
  <section class="home-section reveal-on-scroll">
    <h2 class="section-title">How This Platform Works</h2>

    <div class="features-grid">
      <div class="card feature-card">
        <h3>Discover</h3>
        <p>Browse approved events by city, type and date on the platform (and map page).</p>
      </div>

      <div class="card feature-card">
        <h3>Join</h3>
        <p>Events have limited capacity. When a user participates, remaining capacity changes immediately.</p>
      </div>

      <div class="card feature-card">
        <h3>Measure</h3>
        <p>Impact values stored in the database are aggregated and shown as live statistics on the homepage.</p>
      </div>
    </div>
  </section>

  <!-- UPCOMING -->
  <section class="home-section reveal-on-scroll">
    <h2 class="section-title">Upcoming Events</h2>

    <?php if (!$events): ?>
      <p style="color: var(--text-muted);">No upcoming approved events.</p>
    <?php else: ?>
      <div class="upcoming-grid">
        <?php foreach ($events as $event): ?>
          <?php
            $remaining = (int)$event['remaining'];
            $capacity  = (int)$event['capacity'];
            $joined    = (int)$event['joined'];
            $img       = $event['image_path'] ?: '/assets/img/pic1.jpg';
          ?>
          <div class="card">
            <img class="event-img" src="<?= htmlspecialchars($img) ?>" alt="event">
            <h3><?= htmlspecialchars($event['title']) ?></h3>

            <div class="event-meta">
              <?= htmlspecialchars($event['city'] ?? '') ?> ·
              <?= date('M d, Y H:i', strtotime($event['date_time'])) ?> ·
              <?= htmlspecialchars($event['type'] ?? '') ?>
            </div>

            <div class="event-kpi">
              <span><strong>Joined:</strong> <?= $joined ?>/<?= $capacity ?></span>
              <span><strong>Remaining:</strong> <?= max(0, $remaining) ?></span>
            </div>

            <a class="btn-view" href="/web-project/climate-action-map/public/event_detail.php?id=<?= (int)$event['id'] ?>">
              View Event
            </a>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </section>

</main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>
