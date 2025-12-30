<?php
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/cities.php';

requireLogin();
$pdo = getPDO();
$user = currentUser();
$cities = getCityList();

$errors = [];
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $title       = trim($_POST['title'] ?? '');
    $type        = trim($_POST['type'] ?? '');
    $city        = trim($_POST['city'] ?? '');
    $address     = trim($_POST['address'] ?? '');
    $date        = trim($_POST['date_time'] ?? '');
    $capacity    = (int)($_POST['capacity'] ?? 0);
    $description = trim($_POST['description'] ?? '');
    $lat         = trim($_POST['latitude'] ?? '');
    $lng         = trim($_POST['longitude'] ?? '');

    // Date validation
    $eventDate = strtotime($date);
    if (!$eventDate || $eventDate <= time()) {
        $errors[] = "Event date must be in the future.";
    }

    // Required fields
    if ($title === '' || $type === '' || $city === '' || $capacity <= 0) {
        $errors[] = "Please fill all required fields.";
    }

    // City whitelist check
    if (!in_array($city, $cities, true)) {
        $errors[] = "Please select a valid city from the list.";
    }

    // Lat/Lng validation
    if (!is_numeric($lat) || !is_numeric($lng)) {
        $errors[] = "Invalid map coordinates.";
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare("
            INSERT INTO events
            (title, type, description, city, address, latitude, longitude, date_time, capacity, created_by, status, created_at)
            VALUES (?,?,?,?,?,?,?,?,?,?, 'pending', NOW())
        ");
        $stmt->execute([
            $title, $type, $description, $city, $address,
            $lat, $lng, $date, $capacity, $user['id']
        ]);

        $message = "Event submitted for admin approval!";
    }
}
?>

<?php if ($errors): ?>
<div class="alert error">
    <?php foreach ($errors as $e): ?>
        <p><?= htmlspecialchars($e) ?></p>
    <?php endforeach; ?>
</div>
<?php endif; ?>

<section>
    <h1>Create a New Event</h1>

    <?php if ($message): ?>
        <div class="alert success"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <form method="POST" class="grid two-cols">

	<label>
    		Title
    		<span class="info" data-info="Short and clear event name.">ℹ️</span>
    		<input type="text" name="title" required>
	</label>

        <label>
            Type
            <span class="info" data-info="Event category."></span>
            <select name="type" required>
                <option value="tree_planting">Tree Planting</option>
                <option value="cleanup">Cleanup</option>
                <option value="workshop">Workshop</option>
                <option value="advocacy">Advocacy</option>
            </select>
        </label>

        <label>
            City
            <span class="info" data-info="Select a valid city from the list.">ℹ️</span>
            <input type="text" name="city" list="city-list" required>
            <datalist id="city-list">
                <?php foreach ($cities as $c): ?>
                    <option value="<?= htmlspecialchars($c) ?>"></option>
                <?php endforeach; ?>
            </datalist>
        </label>

        <label>
            Address
            <span class="info" data-info="Optional. Helps identify location.">ℹ️</span>
            <input type="text" name="address">
        </label>

        <label>
            Latitude
            <span class="info" data-info="Example: 39.9334">ℹ️</span>
            <input type="text" name="latitude" required>
        </label>

        <label>
            Longitude
            <span class="info" data-info="Example: 32.8597">ℹ️</span>
            <input type="text" name="longitude" required>
        </label>

        <label>
            Date & Time
            <span class="info" data-info="Must be a future date.">ℹ️</span>
            <input type="datetime-local" name="date_time" required>
        </label>

        <label>
            Capacity
            <span class="info" data-info="Maximum participants.">ℹ️</span>
            <input type="number" name="capacity" min="1" required>
        </label>

        <label class="full">
            Description
            <span class="info" data-info="Optional event details.">ℹ️</span>
            <textarea name="description" rows="3"></textarea>
        </label>

        <button type="submit" class="create-event-btn">
            Submit for Approval
        </button>
    </form>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>