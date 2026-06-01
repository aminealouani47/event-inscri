<?php
include '../config/db.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$basePath = '/PhpPfm';

$addId = isset($_GET['add']) ? (int) $_GET['add'] : 0;
if ($addId > 0) {
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }
    if (!isset($_SESSION['cart'][$addId])) {
        $_SESSION['cart'][$addId] = 0;
    }
    $_SESSION['cart'][$addId] = $_SESSION['cart'][$addId] + 1;
    header('Location: ' . $basePath . '/user/cart.php');
    exit;
}

$events = [];
$stmt = $pdo->query('SELECT id, title, description, event_date, price FROM events ORDER BY event_date ASC');
$events = $stmt->fetchAll();

include '../includes/header.php';
?>
<main class="container">
    <div class="card">
        <h2>Events</h2>
        <div class="grid">
            <?php foreach ($events as $event) : ?>
                <div class="card">
                    <h3><?php echo htmlspecialchars($event['title']); ?></h3>
                    <p><?php echo nl2br(htmlspecialchars($event['description'])); ?></p>
                    <p><strong>Date:</strong> <?php echo htmlspecialchars($event['event_date']); ?></p>
                    <p><strong>Price:</strong> <?php echo number_format((float) $event['price'], 2); ?></p>
                    <a class="btn" href="<?php echo htmlspecialchars($basePath . '/user/events.php?add=' . (int) $event['id']); ?>">Add to cart</a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</main>
<?php
include '../includes/footer.php';
?>
