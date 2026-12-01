<?php
require_once 'auth_helper.php';

if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}

$user = $_SESSION['user'];
$successMessage = getFlash('success');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main class="auth-wrapper">
        <div class="auth-card">
            <header class="auth-header">
                <div class="brand-dot brand-dot-success"></div>
                <h1>Hello, <?= e($user['name']) ?></h1>
                <p>You are currently signed in.</p>
            </header>

            <?php if ($successMessage !== ''): ?>
                <div class="alert alert-success" role="status">
                    <?= e($successMessage) ?>
                </div>
            <?php endif; ?>

            <div class="account-box">
                <span class="account-label">Signed in as</span>
                <span class="account-email"><?= e($user['email']) ?></span>
            </div>

            <a href="logout.php" class="btn-secondary">Sign Out</a>
        </div>
    </main>
</body>
</html>