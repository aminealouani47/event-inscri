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

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare('DELETE FROM events WHERE id = ?');
    $stmt->execute([$eventId]);
    header('Location: ' . $basePath . '/admin/dashboard.php');
    exit;
}

include '../includes/header.php';
?>
<main class="container">
    <div class="card">
        <h2>Delete event</h2>
        <p>Are you sure you want to delete this event?</p>
        <form method="post">
            <button type="submit">Yes, delete</button>
            <a class="btn-secondary btn" href="<?php echo htmlspecialchars($basePath . '/admin/dashboard.php'); ?>">Cancel</a>
        </form>
    </div>
</main>
<?php
include '../includes/footer.php';
?>
