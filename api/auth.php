<?php
/**
 * api/auth.php
 *
 * Handles POST login requests.
 * On success: creates session and redirects by role.
 * On failure: stores error in session and redirects back to login.
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Only accept POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../index.php');
    exit;
}

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/helpers.php';

$email    = trim($_POST['email']    ?? '');
$password = trim($_POST['password'] ?? '');

// Basic presence check
if ($email === '' || $password === '') {
    $_SESSION['login_error'] = 'Email and password are required.';
    header('Location: ../index.php');
    exit;
}

// Validate email format
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $_SESSION['login_error'] = 'Please enter a valid email address.';
    header('Location: ../index.php');
    exit;
}

try {
    $stmt = $pdo->prepare('SELECT id, name, email, password, role FROM users WHERE email = ? LIMIT 1');
    $stmt->execute([$email]);
    $user = $stmt->fetch();
} catch (PDOException $e) {
    $_SESSION['login_error'] = 'A database error occurred. Please try again.';
    header('Location: ../index.php');
    exit;
}

// Verify credentials
if (!$user || !password_verify($password, $user['password'])) {
    $_SESSION['login_error'] = 'Incorrect email or password.';
    header('Location: ../index.php');
    exit;
}

// Regenerate session ID to prevent fixation
session_regenerate_id(true);

// Store session data
$_SESSION['user_id'] = (int) $user['id'];
$_SESSION['name']    = $user['name'];
$_SESSION['email']   = $user['email'];
$_SESSION['role']    = $user['role'];

// Redirect by role
if ($user['role'] === 'admin') {
    header('Location: ../admin/dashboard.php');
} else {
    header('Location: ../member/dashboard.php');
}
exit;
