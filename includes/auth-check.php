<?php
/**
 * auth-check.php
 *
 * Session guard. Include at the top of every protected page.
 *
 * Usage:
 *   require_once __DIR__ . '/../includes/auth-check.php';
 *   requireLogin();           // any logged-in user
 *   requireRole('admin');     // admin only
 *   requireRole('member');    // member only
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Redirect to the login page with an optional flash message.
 */
function redirectToLogin(string $message = ''): void
{
    if ($message) {
        $_SESSION['login_error'] = $message;
    }
    $root = _rootPath();
    header('Location: ' . $root . 'index.php');
    exit;
}

/**
 * Ensure a user is authenticated. Redirects to login if not.
 */
function requireLogin(): void
{
    if (empty($_SESSION['user_id'])) {
        redirectToLogin('Please sign in to continue.');
    }
}

/**
 * Ensure a user is authenticated AND has the expected role.
 *
 * @param string $role  'admin' | 'member'
 */
function requireRole(string $role): void
{
    requireLogin();

    if (($_SESSION['role'] ?? '') !== $role) {
        // Wrong role — send them to their own dashboard
        $target = ($_SESSION['role'] === 'admin') ? 'admin/dashboard.php' : 'member/dashboard.php';
        header('Location: ' . _rootPath() . $target);
        exit;
    }
}

/**
 * Derive the web root relative path from the current script location.
 * Works whether the script is in root, /admin, /member, /api, etc.
 */
function _rootPath(): string
{
    // Count how many directory levels deep we are from the project root.
    // __DIR__ of this file is always /includes, so callers are 0–2 levels away.
    // We rely on SCRIPT_FILENAME vs DOCUMENT_ROOT to be safe.
    $docRoot  = rtrim($_SERVER['DOCUMENT_ROOT'], '/\\');
    $script   = dirname($_SERVER['SCRIPT_FILENAME']);
    $relative = str_replace($docRoot, '', $script);
    $depth    = substr_count(trim($relative, '/\\'), '/') + (trim($relative, '/\\') !== '' ? 1 : 0);
    return str_repeat('../', $depth);
}
