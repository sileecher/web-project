<?php
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/cities.php';

requireLogin();
$pdo    = getPDO();
$user   = currentUser();
$cities = getCityList();

/* FETCH JOINED EVENTS */
$joinedStmt = $pdo->prepare("
    SELECT e.*, ep.answer,
           (e.capacity - COUNT(ep2.id)) AS remaining
    FROM event_participants ep
    JOIN events e ON ep.event_id = e.id
    LEFT JOIN event_participants ep2 ON e.id = ep2.event_id
    WHERE ep.user_id=?
    GROUP BY e.id
    ORDER BY e.date_time ASC
");
$joinedStmt->execute([$user['id']]);
$joinedEvents = $joinedStmt->fetchAll();

/* PROPOSE EVENT — ONLY organizer/admin can use */
$message = '';
if (
    ($_SERVER['REQUEST_METHOD'] === 'POST') &&
    isset($_POST['propose']) &&
    ($user['role'] === 'organizer' || $user['role'] === 'admin')
) {

    $title       = trim($_POST['title']);
    $type        = trim($_POST['type']);
    $city        = trim($_POST['city']);
    $address     = trim($_POST['address']);
    $date        = trim($_POST['date_time']);
    $capacity    = (int)$_POST['capacity'];
    $description = trim($_POST['description']);

    $lat = null; 
    $lng = null;

    if ($address) {
        $geoUrl = "https://api.opencagedata.com/geocode/v1/json?q=" . urlencode($address) . "&key=YOUR_OPENCAGE_KEY";
        $geoJson = @file_get_contents($geoUrl);
        $geo = $geoJson ? json_decode($geoJson, true) : null;

        if ($geo && isset($geo['results'][0]['geometry'])) {
            $lat = $geo['results'][0]['geometry']['lat'];
            $lng = $geo['results'][0]['geometry']['lng'];
        }
    }

    if ($title && $type && $city && $date && $capacity > 0) {
        $stmt = $pdo->prepare("
            INSERT INTO events
            (title, type, description, city, address, latitude, longitude, date_time, capacity, created_by, status, created_at)
            VALUES (?,?,?,?,?,?,?,?,?,?, 'pending', NOW())
        ");
        $stmt->execute([$title, $type, $description, $city, $address, $lat, $lng, $date, $capacity, $user['id']]);

        $message = 'Event submitted for admin approval!';
    } else {
        $message = 'Please fill all required fields.';
    }
}
?>

<section>
    <h1>Welcome, <?= htmlspecialchars($user['name']) ?></h1>
    <p>Your city: <?= htmlspecialchars($user['city']) ?> | Role: <?= htmlspecialchars($user['role']) ?></p>

    <a class="btn" href="<?= BASE_URL ?>/public/profile_edit.php">Edit Profile</a>
</section>

<section>
    <h2>Your Joined Events</h2>

    <div class="grid two-cols">
        <?php foreach ($joinedEvents as $e): ?>
            <div class="card">
                <h3><?= htmlspecialchars($e['title']) ?></h3>
                <p><?= htmlspecialchars($e['city']) ?> • <?= date('M d, Y H:i', strtotime($e['date_time'])) ?></p>
                <p>Remaining: <?= max(0, (int)$e['remaining']) ?></p>

                <p><strong>Your Answer:</strong> 
                    <?= $e['answer'] ? nl2br(htmlspecialchars($e['answer'])) : 'No answer yet.' ?>
                </p>

                <a href="<?= BASE_URL ?>/public/event_detail.php?id=<?= $e['id'] ?>" class="btn-view">View</a>
            </div>
        <?php endforeach; ?>

        <?php if (empty($joinedEvents)): ?>
            <p>You haven't joined any events yet.</p>
        <?php endif; ?>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
