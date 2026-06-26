<?php
/**
 * helpers.php
 *
 * Shared utility functions for Studious.
 */

/**
 * Sanitize a string for safe output in HTML.
 *
 * @param  mixed  $value
 * @return string
 */
function sanitize($value): string
{
    return htmlspecialchars(trim((string) $value), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Format a date string or DateTime-compatible value.
 *
 * @param  string|null $date    MySQL DATE / DATETIME string
 * @param  string      $format  PHP date() format (default: "M j, Y")
 * @return string              Formatted date, or '—' if empty/null
 */
function formatDate(?string $date, string $format = 'M j, Y'): string
{
    if (empty($date)) {
        return '—';
    }
    try {
        $dt = new DateTime($date);
        return $dt->format($format);
    } catch (Exception $e) {
        return '—';
    }
}

/**
 * Calculate overdue status for a borrow record.
 *
 * @param  string      $dueDate     MySQL DATE string (Y-m-d)
 * @param  string|null $returnDate  MySQL DATE string or null if not yet returned
 * @return bool                     True if the item is overdue
 */
function isOverdue(string $dueDate, ?string $returnDate = null): bool
{
    if ($returnDate !== null) {
        // Already returned — compare return date vs due date
        return strtotime($returnDate) > strtotime($dueDate);
    }
    // Not returned yet — compare today vs due date
    return strtotime('today') > strtotime($dueDate);
}

/**
 * Return a human-readable overdue label with days count.
 *
 * @param  string      $dueDate
 * @param  string|null $returnDate
 * @return string|null  e.g. "3 days overdue", or null if not overdue
 */
function overdueLabel(string $dueDate, ?string $returnDate = null): ?string
{
    $compareDate = $returnDate ?? date('Y-m-d');
    $diff = (int) round((strtotime($compareDate) - strtotime($dueDate)) / 86400);
    if ($diff <= 0) {
        return null;
    }
    return $diff . ' ' . ($diff === 1 ? 'day' : 'days') . ' overdue';
}

/**
 * Return the number of days until (or since) a due date.
 * Negative = overdue, positive = days remaining, 0 = due today.
 *
 * @param  string $dueDate  MySQL DATE string (Y-m-d)
 * @return int
 */
function daysUntilDue(string $dueDate): int
{
    return (int) round((strtotime($dueDate) - strtotime('today')) / 86400);
}

/**
 * Resolve the correct borrow status string.
 * Keeps the DB record truthful: marks 'borrowed' records as 'overdue' on the fly.
 *
 * @param  string      $status      Value stored in DB
 * @param  string      $dueDate
 * @param  string|null $returnDate
 * @return string
 */
function resolveStatus(string $status, string $dueDate, ?string $returnDate = null): string
{
    if ($status === 'returned') {
        return 'returned';
    }
    if ($status === 'borrowed' && isOverdue($dueDate, $returnDate)) {
        return 'overdue';
    }
    return $status;
}

/**
 * Return Tailwind CSS classes for a given borrow status badge.
 *
 * @param  string $status  'borrowed' | 'returned' | 'overdue'
 * @return string
 */
function statusBadgeClass(string $status): string
{
    return match ($status) {
        'returned' => 'bg-green-500/10 text-green-400 border border-green-500/30',
        'overdue'  => 'bg-red-500/10 text-red-400 border border-red-500/30',
        default    => 'bg-amber-500/10 text-amber-400 border border-amber-500/30',  // borrowed
    };
}

/**
 * Redirect to a URL and exit.
 *
 * @param string $url
 */
function redirect(string $url): void
{
    header('Location: ' . $url);
    exit;
}

/**
 * Set a one-time flash message in the session.
 *
 * @param string $key
 * @param string $message
 */
function setFlash(string $key, string $message): void
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    $_SESSION['flash'][$key] = $message;
}

/**
 * Retrieve and clear a flash message from the session.
 *
 * @param  string $key
 * @return string|null
 */
function getFlash(string $key): ?string
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    $message = $_SESSION['flash'][$key] ?? null;
    unset($_SESSION['flash'][$key]);
    return $message;
}
