<?php
require_once 'auth_helper.php';

if (isset($_SESSION['user'])) {
    header('Location: dashboard.php');
    exit;
}

$successMessage = getFlash('success');
$errors = [];
$generalError = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    // Required & Email Format Validation
    if ($email === '') {
        $errors['email'] = 'Email address is required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Please enter a valid email address.';
    }

    // Required Password Validation
    if ($password === '') {
        $errors['password'] = 'Password is required.';
    }

    // Authenticate Credentials
    if (empty($errors)) {
        $user = findUserByEmail($email);

        if ($user && password_verify($password, $user['password'])) {
            session_regenerate_id(true);
            $_SESSION['user'] = [
                'name'  => $user['name'],
                'email' => $user['email'],
            ];
            setFlash('success', 'Login successful! Welcome back.');
            header('Location: dashboard.php');
            exit;
        }

        $generalError = 'Invalid email or password. Please try again.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main class="auth-wrapper">
        <div class="auth-card">
            <header class="auth-header">
                <div class="brand-dot"></div>
                <h1>Welcome back</h1>
                <p>Enter your credentials to access your account.</p>
            </header>

            <?php if ($successMessage !== ''): ?>
                <div class="alert alert-success" role="status">
                    <?= e($successMessage) ?>
                </div>
            <?php endif; ?>

            <?php if ($generalError !== ''): ?>
                <div class="alert alert-error" role="alert">
                    <?= e($generalError) ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="login.php" novalidate>
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        placeholder="you@example.com"
                        value="<?= e($email) ?>"
                        class="<?= isset($errors['email']) ? 'input-error' : '' ?>"
                        autocomplete="email"
                    >
                    <?php if (isset($errors['email'])): ?>
                        <span class="field-error"><?= e($errors['email']) ?></span>
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <div class="password-wrapper">
                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Enter your password"
                            class="<?= isset($errors['password']) ? 'input-error' : '' ?>"
                            autocomplete="current-password"
                        >
                        <button
                            type="button"
                            class="toggle-password"
                            data-target="password"
                            aria-label="Toggle password visibility"
                        >Show</button>
                    </div>
                    <?php if (isset($errors['password'])): ?>
                        <span class="field-error"><?= e($errors['password']) ?></span>
                    <?php endif; ?>
                </div>

                <button type="submit" class="btn-primary">Sign In</button>
            </form>

            <footer class="auth-footer">
                <p>Don't have an account? <a href="register.php">Create one</a></p>
            </footer>
        </div>
    </main>

    <script src="script.js"></script>
</body>
</html>