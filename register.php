<?php
require_once 'auth_helper.php';

if (isset($_SESSION['user'])) {
    header('Location: dashboard.php');
    exit;
}

$errors = [];
$generalError = '';
$name = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name            = trim($_POST['name'] ?? '');
    $email           = trim($_POST['email'] ?? '');
    $password        = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';

    // Full Name Validation
    if ($name === '') {
        $errors['name'] = 'Full name is required.';
    } elseif (strlen($name) < 2) {
        $errors['name'] = 'Full name must be at least 2 characters.';
    }

    // Email Validation
    if ($email === '') {
        $errors['email'] = 'Email address is required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Please enter a valid email address.';
    } elseif (findUserByEmail($email) !== null) {
        $errors['email'] = 'An account with this email already exists.';
    }

    // Password Validation
    if ($password === '') {
        $errors['password'] = 'Password is required.';
    } elseif (strlen($password) < 8) {
        $errors['password'] = 'Password must be at least 8 characters long.';
    } elseif (!preg_match('/[A-Za-z]/', $password) || !preg_match('/[0-9]/', $password)) {
        $errors['password'] = 'Password must contain at least one letter and one number.';
    }

    // Password Confirmation Validation
    if ($confirmPassword === '') {
        $errors['confirm_password'] = 'Please confirm your password.';
    } elseif ($password !== $confirmPassword) {
        $errors['confirm_password'] = 'Passwords do not match.';
    }

    // Save Account & Redirect to Login
    if (empty($errors)) {
        if (saveUser($name, $email, $password)) {
            setFlash('success', 'Account created successfully! Please sign in.');
            header('Location: login.php');
            exit;
        }

        $generalError = 'Unable to save your account. Check folder write permissions.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main class="auth-wrapper">
        <div class="auth-card">
            <header class="auth-header">
                <div class="brand-dot"></div>
                <h1>Create an account</h1>
                <p>Fill in your details below to get started.</p>
            </header>

            <?php if ($generalError !== ''): ?>
                <div class="alert alert-error" role="alert">
                    <?= e($generalError) ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="register.php" novalidate>
                <div class="form-group">
                    <label for="name">Full Name</label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        placeholder="Jane Doe"
                        value="<?= e($name) ?>"
                        class="<?= isset($errors['name']) ? 'input-error' : '' ?>"
                        autocomplete="name"
                    >
                    <?php if (isset($errors['name'])): ?>
                        <span class="field-error"><?= e($errors['name']) ?></span>
                    <?php endif; ?>
                </div>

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
                            placeholder="Min. 8 chars, letters & numbers"
                            class="<?= isset($errors['password']) ? 'input-error' : '' ?>"
                            autocomplete="new-password"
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

                <div class="form-group">
                    <label for="confirm_password">Confirm Password</label>
                    <div class="password-wrapper">
                        <input
                            type="password"
                            id="confirm_password"
                            name="confirm_password"
                            placeholder="Re-enter your password"
                            class="<?= isset($errors['confirm_password']) ? 'input-error' : '' ?>"
                            autocomplete="new-password"
                        >
                        <button
                            type="button"
                            class="toggle-password"
                            data-target="confirm_password"
                            aria-label="Toggle confirm password visibility"
                        >Show</button>
                    </div>
                    <?php if (isset($errors['confirm_password'])): ?>
                        <span class="field-error"><?= e($errors['confirm_password']) ?></span>
                    <?php endif; ?>
                </div>

                <button type="submit" class="btn-primary">Create Account</button>
            </form>

            <footer class="auth-footer">
                <p>Already have an account? <a href="login.php">Sign in</a></p>
            </footer>
        </div>
    </main>

    <script src="script.js"></script>
</body>
</html>