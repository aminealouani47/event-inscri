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
        $stmt = $pdo->prepare('INSERT INTO events (title, description, event_date, price) VALUES (?, ?, ?, ?)');
        $stmt->execute([$title, $description, $eventDate, $price]);
        header('Location: ' . $basePath . '/admin/dashboard.php');
        exit;
    }
}

include '../includes/header.php';
?>
<main class="container">
    <div class="card">
        <h2>Add event</h2>
        <?php foreach ($errors as $error) : ?>
            <div class="error"><?php echo htmlspecialchars($error); ?></div>
        <?php endforeach; ?>
        <form method="post">
            <div class="form-group">
                <label for="title">Title</label>
                <input id="title" type="text" name="title" value="<?php echo htmlspecialchars($title ?? ''); ?>" required>
            </div>
            <div class="form-group">
                <label for="description">Description</label>
                <textarea id="description" name="description" rows="4"><?php echo htmlspecialchars($description ?? ''); ?></textarea>
            </div>
            <div class="form-group">
                <label for="event_date">Date</label>
                <input id="event_date" type="date" name="event_date" value="<?php echo htmlspecialchars($eventDate ?? ''); ?>" required>
            </div>
            <div class="form-group">
                <label for="price">Price</label>
                <input id="price" type="number" step="0.01" name="price" value="<?php echo htmlspecialchars($price ?? ''); ?>" required>
            </div>
            <button type="submit">Save</button>
        </form>
    </div>
</main>
<?php
include '../includes/footer.php';
?>
