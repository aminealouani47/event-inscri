<?php
include '../config/db.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$basePath = '/PhpPfm';

if (empty($_SESSION['user']) || empty($_SESSION['user']['is_admin'])) {
    header('Location: ' . $basePath . '/auth/login.php');
    exit;
}

$eventId = isset($_GET['id']) ? (int) $_GET['id'] : 0;
if ($eventId <= 0) {
    header('Location: ' . $basePath . '/admin/dashboard.php');
    exit;
}

$stmt = $pdo->prepare('SELECT id, title, description, event_date, price FROM events WHERE id = ?');
$stmt->execute([$eventId]);
$event = $stmt->fetch();

if (!$event) {
    header('Location: ' . $basePath . '/admin/dashboard.php');
    exit;
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $eventDate = trim($_POST['event_date'] ?? '');
    $price = trim($_POST['price'] ?? '');

    if ($title === '' || $eventDate === '' || $price === '') {
        $errors[] = 'Title, date, and price are required.';
    }

    if (!$errors) {
        $update = $pdo->prepare('UPDATE events SET title = ?, description = ?, event_date = ?, price = ? WHERE id = ?');
        $update->execute([$title, $description, $eventDate, $price, $eventId]);
        header('Location: ' . $basePath . '/admin/dashboard.php');
        exit;
    }
}

include '../includes/header.php';
?>
<main class="container">
    <div class="card">
        <h2>Edit event</h2>
        <?php foreach ($errors as $error) : ?>
            <div class="error"><?php echo htmlspecialchars($error); ?></div>
        <?php endforeach; ?>
        <form method="post">
            <div class="form-group">
                <label for="title">Title</label>
                <input id="title" type="text" name="title" value="<?php echo htmlspecialchars($event['title']); ?>" required>
            </div>
            <div class="form-group">
                <label for="description">Description</label>
                <textarea id="description" name="description" rows="4"><?php echo htmlspecialchars($event['description']); ?></textarea>
            </div>
            <div class="form-group">
                <label for="event_date">Date</label>
                <input id="event_date" type="date" name="event_date" value="<?php echo htmlspecialchars($event['event_date']); ?>" required>
            </div>
            <div class="form-group">
                <label for="price">Price</label>
                <input id="price" type="number" step="0.01" name="price" value="<?php echo htmlspecialchars($event['price']); ?>" required>
            </div>
            <button type="submit">Update</button>
        </form>
    </div>
</main>
<?php
include '../includes/footer.php';
?>
