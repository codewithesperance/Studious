<?php
/**
 * api/books.php
 *
 * Handles all book CRUD actions via POST.
 * Expected POST fields:
 *   action  — 'add' | 'edit' | 'delete'
 *
 *   add / edit:
 *     title, author, isbn, category, total_copies
 *     edit also requires: id
 *
 *   delete:
 *     id
 *
 * Returns JSON.
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

header('Content-Type: application/json');

// Must be logged in as admin
if (empty($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'admin') {
    http_response_code(403);
    echo json_encode(['success' => false, 'error' => 'Unauthorized.']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'error' => 'Method not allowed.']);
    exit;
}

require_once __DIR__ . '/../includes/db.php';

$action = trim($_POST['action'] ?? '');

// ── Helper ──────────────────────────────────────────────────────────────────
function required(string $field): string
{
    $val = trim($_POST[$field] ?? '');
    if ($val === '') {
        http_response_code(422);
        echo json_encode(['success' => false, 'error' => "Field '{$field}' is required."]);
        exit;
    }
    return $val;
}

// ── ADD ──────────────────────────────────────────────────────────────────────
if ($action === 'add') {
    $title        = required('title');
    $author       = required('author');
    $isbn         = required('isbn');
    $category     = required('category');
    $totalCopies  = (int) required('total_copies');

    if ($totalCopies < 1) {
        echo json_encode(['success' => false, 'error' => 'Total copies must be at least 1.']);
        exit;
    }

    // Check ISBN uniqueness
    try {
        $chk = $pdo->prepare('SELECT id FROM books WHERE isbn = ? LIMIT 1');
        $chk->execute([$isbn]);
        if ($chk->fetch()) {
            echo json_encode(['success' => false, 'error' => 'A book with this ISBN already exists.']);
            exit;
        }

        $stmt = $pdo->prepare(
            'INSERT INTO books (title, author, isbn, category, total_copies, available_copies)
             VALUES (?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([$title, $author, $isbn, $category, $totalCopies, $totalCopies]);
        $newId = (int) $pdo->lastInsertId();

        echo json_encode(['success' => true, 'id' => $newId, 'message' => 'Book added successfully.']);
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['success' => false, 'error' => 'Database error: ' . $e->getMessage()]);
    }
    exit;
}

// ── EDIT ─────────────────────────────────────────────────────────────────────
if ($action === 'edit') {
    $id           = (int) required('id');
    $title        = required('title');
    $author       = required('author');
    $isbn         = required('isbn');
    $category     = required('category');
    $totalCopies  = (int) required('total_copies');

    if ($totalCopies < 1) {
        echo json_encode(['success' => false, 'error' => 'Total copies must be at least 1.']);
        exit;
    }

    try {
        // Fetch current record to recalculate available_copies
        $cur = $pdo->prepare('SELECT total_copies, available_copies FROM books WHERE id = ? LIMIT 1');
        $cur->execute([$id]);
        $book = $cur->fetch();

        if (!$book) {
            echo json_encode(['success' => false, 'error' => 'Book not found.']);
            exit;
        }

        // Check ISBN uniqueness (excluding this record)
        $chk = $pdo->prepare('SELECT id FROM books WHERE isbn = ? AND id != ? LIMIT 1');
        $chk->execute([$isbn, $id]);
        if ($chk->fetch()) {
            echo json_encode(['success' => false, 'error' => 'Another book already uses this ISBN.']);
            exit;
        }

        // Recalculate available_copies:
        // borrowed = old_total - old_available
        // new_available = new_total - borrowed  (floor at 0)
        $borrowed        = $book['total_copies'] - $book['available_copies'];
        $newAvailable    = max(0, $totalCopies - $borrowed);

        $stmt = $pdo->prepare(
            'UPDATE books
             SET title = ?, author = ?, isbn = ?, category = ?,
                 total_copies = ?, available_copies = ?
             WHERE id = ?'
        );
        $stmt->execute([$title, $author, $isbn, $category, $totalCopies, $newAvailable, $id]);

        echo json_encode(['success' => true, 'message' => 'Book updated successfully.']);
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['success' => false, 'error' => 'Database error: ' . $e->getMessage()]);
    }
    exit;
}

// ── DELETE ───────────────────────────────────────────────────────────────────
if ($action === 'delete') {
    $id = (int) required('id');

    try {
        // Prevent deletion if there are active borrows
        $active = $pdo->prepare(
            "SELECT COUNT(*) FROM borrows WHERE book_id = ? AND status IN ('borrowed','overdue')"
        );
        $active->execute([$id]);
        if ((int) $active->fetchColumn() > 0) {
            echo json_encode([
                'success' => false,
                'error'   => 'Cannot delete — this book has active borrows.',
            ]);
            exit;
        }

        $stmt = $pdo->prepare('DELETE FROM books WHERE id = ?');
        $stmt->execute([$id]);

        echo json_encode(['success' => true, 'message' => 'Book deleted successfully.']);
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['success' => false, 'error' => 'Database error: ' . $e->getMessage()]);
    }
    exit;
}

// Unknown action
http_response_code(400);
echo json_encode(['success' => false, 'error' => 'Unknown action.']);
