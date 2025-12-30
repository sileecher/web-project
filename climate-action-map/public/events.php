<?php
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/db.php';

$pdo = getPDO();

/* ============================
   FETCH EVENTS
============================ */
$stmt = $pdo->query("
    SELECT 
        e.*,
        COUNT(ep.id) AS participants,
        (e.capacity - COUNT(ep.id)) AS remaining
    FROM events e
    LEFT JOIN event_participants ep ON ep.event_id = e.id
    WHERE e.status = 'approved'
    GROUP BY e.id
    ORDER BY e.date_time ASC
");
$events = $stmt->fetchAll();

/* ============================
   PREPARE JS DATA
============================ */
$eventsForJs = [];
foreach ($events as $e) {
    $eventsForJs[] = [
        'id' => (int)$e['id'],
        'trees_planted' => (int)$e['trees_planted'],
        'area_cleaned_m2' => (int)$e['area_cleaned_m2'],
        'participants' => (int)$e['participants']
    ];
}
?>

<section>
    <h1>Events Map & List</h1>
    <p>Explore approved climate events and join before capacity runs out!</p>

    <div id="map" class="map"></div>

    <!-- FILTER BAR -->
    <div class="event-filter-bar">
        <select id="eventStatus">
            <option value="all">All Events</option>
            <option value="active">Ongoing Events</option>
            <option value="finished">Finished Events</option>
        </select>

        <div class="search-wrap">
            <input type="text" id="eventSearch" placeholder="Search event...">
            <button class="search-btn">Search</button>
        </div>
    </div>

    <!-- EVENT LIST -->
    <div class="grid two-cols">
        <?php foreach ($events as $event): ?>
            <?php
                $isFinished =
                    !empty($event['finished_at']) ||
                    strtotime($event['date_time']) < time();
            ?>
            <div class="card event-card"
                 data-title="<?= strtolower($event['title']) ?>"
                 data-remaining="<?= max(0, $event['remaining']) ?>">

                <h3>
                    <?= htmlspecialchars($event['title']) ?>
                    <?php if ($isFinished): ?>
                        <span class="badge finished">Finished</span>
                    <?php endif; ?>
                </h3>

                <p><?= htmlspecialchars($event['type']) ?> • <?= htmlspecialchars($event['city']) ?></p>
                <p><?= date('M d, Y H:i', strtotime($event['date_time'])) ?></p>

                <p>
                    <strong>Remaining:</strong>
                    <?= max(0, $event['remaining']) ?>/<?= (int)$event['capacity'] ?>
                </p>

                <div class="card-actions">
                    <a class="btn"
                       href="<?= BASE_URL ?>/public/event_detail.php?id=<?= $event['id'] ?>">
                        View details
                    </a>

                    <?php if ($isFinished && $event['impact_locked']): ?>
                        <button class="summary-btn"
                                onclick="openSummary(<?= (int)$event['id'] ?>)">
                            🎉 See Summary
                        </button>
                    <?php endif; ?>

                    <?php if (isAdmin()): ?>
                        <a class="badge-admin-edit"
                           href="<?= BASE_URL ?>/public/admin/event_edit.php?id=<?= $event['id'] ?>">
                            Edit
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- ============================
     SUMMARY MODAL
============================ -->
<div id="summaryModal" class="summary-modal hidden">
    <div class="summary-box">
        <h2>🎉 Event Completed!</h2>
        <ul id="summaryContent"></ul>
        <p class="thank-you">Thank you for making the world better 🌍</p>
        <button class="close-btn" onclick="closeSummary()">Close</button>
    </div>
</div>

<!-- ============================
     STYLES
============================ -->
<style>
.event-filter-bar {
    display: flex;
    gap: 14px;
    margin: 20px 0;
    align-items: center;
}

.event-filter-bar select,
.event-filter-bar input {
    padding: 8px 12px;
    border-radius: 10px;
    border: 1px solid rgba(166,194,182,0.35);
    background: rgba(0,0,0,0.25);
    color: #fff;
}

.search-btn {
    padding: 8px 16px;
    border-radius: 10px;
    background: #41e3c2;
    border: none;
    cursor: pointer;
}

/* SUMMARY MODAL */
.summary-modal {
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,0.75);
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 9999;
}

.summary-modal.hidden {
    display: none;
}

.summary-box {
    background: #02140f;
    padding: 28px;
    border-radius: 20px;
    width: 320px;
    text-align: center;
    color: #fff;
    box-shadow: 0 0 40px rgba(0,0,0,0.6);
}

.summary-box ul {
    list-style: none;
    padding: 0;
    margin: 15px 0;
}

.summary-box li {
    margin: 8px 0;
}

.close-btn {
    margin-top: 15px;
    padding: 8px 16px;
    border-radius: 10px;
    border: none;
    background: #4df0cf;
    cursor: pointer;
}
</style>

<!-- ============================
     JS
============================ -->
<script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.6.0/dist/confetti.browser.min.js"></script>

<script>
const EVENTS_DATA = <?= json_encode($eventsForJs) ?>;

const searchInput  = document.getElementById('eventSearch');
const statusSelect = document.getElementById('eventStatus');
const searchBtn    = document.querySelector('.search-btn');
const cards        = document.querySelectorAll('.event-card');

function filterEvents() {
    const search = searchInput.value.toLowerCase();
    const status = statusSelect.value;

    cards.forEach(card => {
        const title = card.dataset.title;
        const remaining = parseInt(card.dataset.remaining, 10);

        let statusOk = true;
        if (status === 'active') statusOk = remaining > 0;
        if (status === 'finished') statusOk = remaining === 0;

        const searchOk = title.includes(search);

        card.style.display = (statusOk && searchOk) ? 'block' : 'none';
    });
}

searchBtn.addEventListener('click', filterEvents);
statusSelect.addEventListener('change', filterEvents);

function openSummary(eventId) {
    const event = EVENTS_DATA.find(e => e.id === eventId);
    if (!event) return;

    document.getElementById('summaryContent').innerHTML = `
        <li>🌳 Trees planted: ${event.trees_planted}</li>
        <li>🧹 Area cleaned: ${event.area_cleaned_m2} m²</li>
        <li>👥 Participants: ${event.participants}</li>
    `;

    // Modal aç
    document.getElementById('summaryModal').classList.remove('hidden');

    // 🎉 KONFETİ SADECE BURADA PATLAT
    confetti({
        particleCount: 160,
        spread: 100,
        startVelocity: 35,
        origin: { y: 0.65 }
    });
}

function closeSummary() {
    document.getElementById('summaryModal').classList.add('hidden');
}

</script>

<script src="<?= BASE_URL ?>/assets/js/map.js"></script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
