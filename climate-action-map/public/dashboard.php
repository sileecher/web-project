<?php
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/cities.php';

requireLogin();
$pdo    = getPDO();
$user   = currentUser();
$cities = getCityList();

/* ------------------------------
   FETCH JOINED EVENTS
------------------------------ */
$joinedStmt = $pdo->prepare("
    SELECT e.*, (e.capacity - COUNT(ep2.id)) AS remaining
    FROM event_participants ep
    JOIN events e ON ep.event_id = e.id
    LEFT JOIN event_participants ep2 ON e.id = ep2.event_id
    WHERE ep.user_id=?
    GROUP BY e.id
    ORDER BY e.date_time ASC
");
$joinedStmt->execute([$user['id']]);
$joinedEvents = $joinedStmt->fetchAll();

/* ------------------------------
   PROPOSE NEW EVENT
------------------------------ */
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['propose'])) {

    $title       = trim($_POST['title'] ?? '');
    $type        = trim($_POST['type'] ?? '');
    $city        = trim($_POST['city'] ?? '');
    $address     = trim($_POST['address'] ?? '');
    $lat         = trim($_POST['latitude'] ?? '');
    $lng         = trim($_POST['longitude'] ?? '');
    $date        = trim($_POST['date_time'] ?? '');
    $capacity    = (int)($_POST['capacity'] ?? 0);
    $description = trim($_POST['description'] ?? '');

    if ($title && $type && $city && $date && $capacity > 0) {

        $stmt = $pdo->prepare("
            INSERT INTO events
            (title, type, description, city, address, latitude, longitude, date_time, capacity, created_by, status, created_at)
            VALUES (?,?,?,?,?,?,?,?,?,?, 'pending', NOW())
        ");

        $stmt->execute([
            $title, $type, $description, $city, $address,
            $lat, $lng, $date, $capacity, $user['id']
        ]);

        $message = 'Event submitted for admin approval!';

    } else {
        $message = 'Please fill required fields (title, type, city, date, capacity).';
    }
}
?>

<section>
    <h1>Welcome, <?php echo htmlspecialchars($user['name']); ?></h1>
    <p>Your city: <?php echo htmlspecialchars($user['city']); ?> | Role: <?php echo htmlspecialchars($user['role']); ?></p>

    <a class="btn" href="<?php echo BASE_URL; ?>/public/profile_edit.php">Edit Profile</a>
    <a class="btn" href="<?php echo BASE_URL; ?>/public/quiz.php">Take Climate Quiz</a>
</section>

<!-- ------------------------------
     JOINED EVENTS
------------------------------ -->
<section>
    <h2>Your Joined Events</h2>

    <div class="grid two-cols">
        <?php foreach ($joinedEvents as $e): ?>
            <div class="card">
                <h3><?php echo htmlspecialchars($e['title']); ?></h3>
                <p>
                    <?php echo htmlspecialchars($e['city']); ?> •
                    <?php echo date('M d, Y H:i', strtotime($e['date_time'])); ?>
                </p>
                <p>Remaining: <?php echo max(0, (int)$e['remaining']); ?></p>

                <a href="<?php echo BASE_URL; ?>/public/event_detail.php?id=<?php echo $e['id']; ?>">
                    View
                </a>
            </div>
        <?php endforeach; ?>

        <?php if (empty($joinedEvents)): ?>
            <p>You haven't joined any events yet.</p>
        <?php endif; ?>
    </div>
</section>

<!-- ------------------------------
     PROPOSE NEW EVENT
------------------------------ -->
<section>
    <h2>Propose a New Event</h2>

    <?php if ($message): ?>
        <div class="alert success"><?php echo htmlspecialchars($message); ?></div>
    <?php endif; ?>

    <form method="POST" class="grid two-cols">
        <input type="hidden" name="propose" value="1">

        <label>Title
            <input type="text" name="title" required>
        </label>

        <label>Type
            <select name="type" required>
                <option value="tree_planting">Tree Planting</option>
                <option value="cleanup">Cleanup</option>
                <option value="workshop">Workshop</option>
                <option value="advocacy">Advocacy</option>
            </select>
        </label>

        <label>City
            <input type="text" name="city" list="city-list" placeholder="Choose city" required>
            <datalist id="city-list">
                <?php foreach ($cities as $city): ?>
                    <option value="<?php echo htmlspecialchars($city); ?>"></option>
                <?php endforeach; ?>
            </datalist>
        </label>

        <label>Address
            <input type="text" name="address">
        </label>

        <label>Latitude
            <input type="text" name="latitude">
        </label>

        <label>Longitude
            <input type="text" name="longitude">
        </label>

        <label>Date & Time
            <input type="datetime-local" name="date_time" required>
        </label>

        <label>Capacity
            <input type="number" name="capacity" min="1" required>
        </label>

        <label class="full">Description
            <textarea name="description" rows="3"></textarea>
        </label>

        <button class="btn full" type="submit">Submit for Approval</button>
    </form>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
