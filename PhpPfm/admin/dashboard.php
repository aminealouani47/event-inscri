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

$events = $pdo->query('SELECT id, title, event_date, price FROM events ORDER BY event_date DESC')->fetchAll();

include '../includes/header.php';
?>
<main class="container">
    <div class="card">
        <h2>Admin dashboard</h2>
        <a class="btn" href="<?php echo htmlspecialchars($basePath . '/admin/add_event.php'); ?>">Add event</a>
        <table class="table">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Date</th>
                    <th>Price</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($events as $event) : ?>
                    <tr>
                        <td><?php echo htmlspecialchars($event['title']); ?></td>
                        <td><?php echo htmlspecialchars($event['event_date']); ?></td>
                        <td><?php echo number_format((float) $event['price'], 2); ?></td>
                        <td>
                            <a class="btn-secondary btn" href="<?php echo htmlspecialchars($basePath . '/admin/edit_event.php?id=' . (int) $event['id']); ?>">Edit</a>
                            <a class="btn-secondary btn" href="<?php echo htmlspecialchars($basePath . '/admin/delete_event.php?id=' . (int) $event['id']); ?>">Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</main>
<?php
include '../includes/footer.php';
?>
