<?php
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/cities.php';

requireLogin();
$pdo = getPDO();
$user = currentUser();
$cities = getCityList();

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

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
    <h1>Create a New Event</h1>

    <?php if ($message): ?>
        <div class="alert success"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <form method="POST" class="grid two-cols">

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
            <input type="text" name="city" list="city-list" required>
            <datalist id="city-list">
                <?php foreach ($cities as $city): ?>
                    <option value="<?= htmlspecialchars($city) ?>"></option>
                <?php endforeach; ?>
            </datalist>
        </label>

        <label>Address
            <input type="text" name="address">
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

        <button type="submit" class="create-event-btn">Submit for Approval</button>
    </form>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

<style>

.create-event-btn {
    grid-column: 1 / -1 !important;
    justify-self: start;       
    width: auto !important;
}

.create-event-btn {
    display: inline-block;
    margin-top: 1px;
    padding: 10px 22px;
    background: #41e3c2;
    color: #000;
    font-size: 15px;
    border-radius: 12px;
    box-shadow: 0 0 8px rgba(0,255,200,0.15);
    cursor: pointer;
    transition: 0.2s ease;
    width: auto !important;       /* Büyük buton genişliğini kırar */
    height: auto !important;      /* Yükseklik büyümesini engeller */
}

.create-event-btn:hover {
    background: #2edbb5;
    box-shadow: 0 0 12px rgba(0,255,200,0.25);
}

.create-event-btn:active {
    transform: scale(0.96);
}


</style>