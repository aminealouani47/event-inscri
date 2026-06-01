<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

$user = $_SESSION['user'] ?? null;
$isLoggedIn = $user !== null;
$isAdmin = $isLoggedIn && !empty($user['is_admin']);

$basePath = '/PhpPfm';
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Projet Evenements</title>
    <link rel="stylesheet" href="<?php echo htmlspecialchars($basePath . '/css/style.css'); ?>">
</head>
<body>
<header class="site-header">
    <div class="container">
        <a class="logo" href="<?php echo htmlspecialchars($basePath . '/index.php'); ?>">Projet Evenements</a>
        <nav class="nav">
            <a href="<?php echo htmlspecialchars($basePath . '/user/events.php'); ?>">Events</a>
            <a href="<?php echo htmlspecialchars($basePath . '/user/cart.php'); ?>">Cart</a>
            <a href="<?php echo htmlspecialchars($basePath . '/user/history.php'); ?>">History</a>
            <?php if ($isAdmin): ?>
                <a href="<?php echo htmlspecialchars($basePath . '/admin/dashboard.php'); ?>">Admin</a>
            <?php endif; ?>
            <?php if ($isLoggedIn): ?>
                <a href="<?php echo htmlspecialchars($basePath . '/auth/logout.php'); ?>">Logout</a>
            <?php else: ?>
                <a href="<?php echo htmlspecialchars($basePath . '/auth/login.php'); ?>">Login</a>
                <a href="<?php echo htmlspecialchars($basePath . '/auth/register.php'); ?>">Register</a>
            <?php endif; ?>
        </nav>
    </div>
</header>
