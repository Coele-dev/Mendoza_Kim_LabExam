<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

define('USERS_FILE', __DIR__ . '/users.json');

/**
 * Escape output to safely render user input in HTML.
 */
function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

/**
 * Store a one-time flash message in the session.
 */
function setFlash(string $key, string $message): void
{
    $_SESSION['flash'][$key] = $message;
}

/**
 * Retrieve and clear a one-time flash message.
 */
function getFlash(string $key): string
{
    $message = $_SESSION['flash'][$key] ?? '';
    unset($_SESSION['flash'][$key]);
    return $message;
}

/**
 * Load all registered users from users.json.
 */
function getUsers(): array
{
    if (!file_exists(USERS_FILE)) {
        file_put_contents(USERS_FILE, json_encode([], JSON_PRETTY_PRINT), LOCK_EX);
        return [];
    }

    $content = file_get_contents(USERS_FILE);
    $users = json_decode($content ?: '[]', true);
    return is_array($users) ? $users : [];
}

/**
 * Look up a user by email (case-insensitive).
 */
function findUserByEmail(string $email): ?array
{
    foreach (getUsers() as $user) {
        if (strcasecmp($user['email'], $email) === 0) {
            return $user;
        }
    }
    return null;
}

/**
 * Save a new user with a hashed password.
 */
function saveUser(string $name, string $email, string $plainPassword): bool
{
    $users = getUsers();
    $users[] = [
        'id'         => uniqid('usr_', true),
        'name'       => $name,
        'email'      => strtolower($email),
        'password'   => password_hash($plainPassword, PASSWORD_DEFAULT),
        'created_at' => date('Y-m-d H:i:s'),
    ];

    $encoded = json_encode($users, JSON_PRETTY_PRINT);
    return file_put_contents(USERS_FILE, $encoded, LOCK_EX) !== false;
}