<?php
include '../config/db.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$basePath = '/PhpPfm';

$removeId = isset($_GET['remove']) ? (int) $_GET['remove'] : 0;
if ($removeId > 0) {
    if (isset($_SESSION['cart'][$removeId])) {
        unset($_SESSION['cart'][$removeId]);
    }
    header('Location: ' . $basePath . '/user/cart.php');
    exit;
}

$cart = $_SESSION['cart'] ?? [];
$events = [];
$eventsById = [];

if ($cart) {
    $ids = array_keys($cart);
    $placeholders = implode(',', array_fill(0, count($ids), '?'));
    $stmt = $pdo->prepare("SELECT id, title, price, event_date FROM events WHERE id IN ($placeholders)");
    $stmt->execute($ids);
    $events = $stmt->fetchAll();

    foreach ($events as $event) {
        $eventsById[$event['id']] = $event;
    }
}

include '../includes/header.php';
?>
<main class="container">
    <div class="card">
        <h2>Your cart</h2>
        <?php if (!$cart) : ?>
            <p>Your cart is empty.</p>
        <?php else : ?>
            <table class="table">
                <thead>
                    <tr>
                        <th>Event</th>
                        <th>Date</th>
                        <th>Price</th>
                        <th>Qty</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($cart as $eventId => $qty) : ?>
                        <?php $event = $eventsById[$eventId] ?? null; ?>
                        <?php if ($event) : ?>
                            <tr>
                                <td><?php echo htmlspecialchars($event['title']); ?></td>
                                <td><?php echo htmlspecialchars($event['event_date']); ?></td>
                                <td><?php echo number_format((float) $event['price'], 2); ?></td>
                                <td><?php echo (int) $qty; ?></td>
                                <td><a class="btn-secondary btn" href="<?php echo htmlspecialchars($basePath . '/user/cart.php?remove=' . (int) $eventId); ?>">Remove</a></td>
                            </tr>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <a class="btn" href="<?php echo htmlspecialchars($basePath . '/user/confirm.php'); ?>">Confirm registration</a>
        <?php endif; ?>
    </div>
</main>
<?php
include '../includes/footer.php';
?>
