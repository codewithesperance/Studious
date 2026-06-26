<?php
/**
 * api/borrows.php
 *
 * POST actions:
 *   issue  — fields: user_id, book_id
 *             Sets borrow_date = today, due_date = today + 14 days.
 *             Decrements available_copies.
 *
 *   return — fields: borrow_id
 *             Sets return_date = today, status = 'returned'.
 *             Increments available_copies.
 *
 * Returns JSON.
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

header('Content-Type: application/json');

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

// ── ISSUE ─────────────────────────────────────────────────────────────────────
if ($action === 'issue') {
    $userId = (int) ($_POST['user_id'] ?? 0);
    $bookId = (int) ($_POST['book_id'] ?? 0);

    if ($userId < 1 || $bookId < 1) {
        echo json_encode(['success' => false, 'error' => 'Please select a member and a book.']);
        exit;
    }

    try {
        $pdo->beginTransaction();

        // Lock book row and check availability
        $book = $pdo->prepare(
            'SELECT id, title, available_copies FROM books WHERE id = ? LIMIT 1 FOR UPDATE'
        );
        $book->execute([$bookId]);
        $bookRow = $book->fetch();

        if (!$bookRow) {
            $pdo->rollBack();
            echo json_encode(['success' => false, 'error' => 'Book not found.']);
            exit;
        }

        if ((int) $bookRow['available_copies'] < 1) {
            $pdo->rollBack();
            echo json_encode(['success' => false, 'error' => 'No copies available for this book.']);
            exit;
        }

        // Verify member exists
        $member = $pdo->prepare("SELECT id FROM users WHERE id = ? AND role = 'member' LIMIT 1");
        $member->execute([$userId]);
        if (!$member->fetch()) {
            $pdo->rollBack();
            echo json_encode(['success' => false, 'error' => 'Member not found.']);
            exit;
        }

        $today   = date('Y-m-d');
        $dueDate = date('Y-m-d', strtotime('+14 days'));

        // Insert borrow record
        $ins = $pdo->prepare(
            'INSERT INTO borrows (book_id, user_id, borrow_date, due_date, status)
             VALUES (?, ?, ?, ?, ?)'
        );
        $ins->execute([$bookId, $userId, $today, $dueDate, 'borrowed']);

        // Decrement available copies
        $pdo->prepare(
            'UPDATE books SET available_copies = available_copies - 1 WHERE id = ?'
        )->execute([$bookId]);

        $pdo->commit();

        echo json_encode([
            'success' => true,
            'message' => "Book issued successfully. Due date: {$dueDate}.",
        ]);
    } catch (PDOException $e) {
        $pdo->rollBack();
        http_response_code(500);
        echo json_encode(['success' => false, 'error' => 'Database error: ' . $e->getMessage()]);
    }
    exit;
}

// ── RETURN ────────────────────────────────────────────────────────────────────
if ($action === 'return') {
    $borrowId = (int) ($_POST['borrow_id'] ?? 0);

    if ($borrowId < 1) {
        echo json_encode(['success' => false, 'error' => 'Invalid borrow record.']);
        exit;
    }

    try {
        $pdo->beginTransaction();

        // Fetch borrow row (lock it)
        $borrow = $pdo->prepare(
            "SELECT id, book_id, status FROM borrows WHERE id = ? LIMIT 1 FOR UPDATE"
        );
        $borrow->execute([$borrowId]);
        $row = $borrow->fetch();

        if (!$row) {
            $pdo->rollBack();
            echo json_encode(['success' => false, 'error' => 'Borrow record not found.']);
            exit;
        }

        if ($row['status'] === 'returned') {
            $pdo->rollBack();
            echo json_encode(['success' => false, 'error' => 'This book has already been returned.']);
            exit;
        }

        $today = date('Y-m-d');

        // Mark as returned
        $pdo->prepare(
            "UPDATE borrows SET return_date = ?, status = 'returned' WHERE id = ?"
        )->execute([$today, $borrowId]);

        // Increment available copies
        $pdo->prepare(
            'UPDATE books SET available_copies = available_copies + 1 WHERE id = ?'
        )->execute([$row['book_id']]);

        $pdo->commit();

        echo json_encode(['success' => true, 'message' => 'Book returned successfully.']);
    } catch (PDOException $e) {
        $pdo->rollBack();
        http_response_code(500);
        echo json_encode(['success' => false, 'error' => 'Database error: ' . $e->getMessage()]);
    }
    exit;
}

http_response_code(400);
echo json_encode(['success' => false, 'error' => 'Unknown action.']);
