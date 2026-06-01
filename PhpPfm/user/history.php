<?php
include '../config/db.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$basePath = '/PhpPfm';

if (empty($_SESSION['user'])) {
    header('Location: ' . $basePath . '/auth/login.php');
    exit;
}

$userId = $_SESSION['user']['id'];
$stmt = $pdo->prepare('SELECT i.created_at, i.proof_path, e.title, e.event_date FROM inscriptions i JOIN events e ON e.id = i.event_id WHERE i.user_id = ? ORDER BY i.created_at DESC');
$stmt->execute([$userId]);
$rows = $stmt->fetchAll();

include '../includes/header.php';
?>
<main class="container">
    <div class="card">
        <h2>History</h2>
        <?php if (!$rows) : ?>
            <p>No registrations yet.</p>
        <?php else : ?>
            <table class="table">
                <thead>
                    <tr>
                        <th>Event</th>
                        <th>Date</th>
                        <th>Registered at</th>
                        <th>Proof</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($rows as $row) : ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['title']); ?></td>
                            <td><?php echo htmlspecialchars($row['event_date']); ?></td>
                            <td><?php echo htmlspecialchars($row['created_at']); ?></td>
                            <td>
                                <?php if ($row['proof_path']) : ?>
                                    <a class="btn-secondary btn" href="<?php echo htmlspecialchars($basePath . '/' . $row['proof_path']); ?>" target="_blank">View</a>
                                <?php else : ?>
                                    -
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</main>
<?php
include '../includes/footer.php';
?>
