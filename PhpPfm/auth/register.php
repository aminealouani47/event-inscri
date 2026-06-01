<?php
include '../config/db.php';

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

$basePath = '/PhpPfm';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($name === '' || $email === '' || $password === '') {
        $message = 'All fields are required.';
    } else {
        $stmt = $pdo->prepare('SELECT id FROM users WHERE email = ?');
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $message = 'Email already exists.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $insert = $pdo->prepare('INSERT INTO users (name, email, password_hash, is_admin) VALUES (?, ?, ?, 0)');
            $insert->execute([$name, $email, $hash]);
            header('Location: ' . $basePath . '/auth/login.php');
            exit;
        }
    }
}

include '../includes/header.php';
?>
<main class="container">
    <div class="card">
        <h1>Create account</h1>
        <?php if ($message !== ''): ?>
            <div class="notice"><?php echo htmlspecialchars($message); ?></div>
        <?php endif; ?>
        <form method="post">
            <div class="form-group">
                <label for="name">Name</label>
                <input id="name" name="name" type="text" required>
            </div>
            <div class="form-group">
                <label for="email">Email</label>
                <input id="email" name="email" type="email" required>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input id="password" name="password" type="password" required>
            </div>
            <button class="btn" type="submit">Register</button>
        </form>
    </div>
</main>
<?php include '../includes/footer.php'; ?>
