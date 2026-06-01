<?php
$basePath = '/PhpPfm';

include 'includes/header.php';
?>
<main class="container">
    <div class="card">
        <h1>Welcome</h1>
        <p>Simple event management with PHP and MySQL.</p>
        <a class="btn" href="<?php echo htmlspecialchars($basePath . '/user/events.php'); ?>">Browse events</a>
    </div>
</main>
<?php include 'includes/footer.php'; ?>
