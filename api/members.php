<?php
/**
 * api/members.php
 *
 * POST actions: add
 *   add: name, email, password → hashes password, inserts member user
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

require_once __DIR__ . '/../includes/db.php';

// ── GET: member borrow history ────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $action = trim($_GET['action'] ?? '');
    if ($action === 'history') {
        $memberId = (int) ($_GET['id'] ?? 0);
        if ($memberId < 1) {
            echo json_encode(['success' => false, 'error' => 'Invalid member ID.']);
            exit;
        }
        try {
            $stmt = $pdo->prepare(
                "SELECT br.id, b.title AS book_title, br.borrow_date, br.due_date,
                        br.return_date, br.status
                 FROM   borrows br
                 JOIN   books   b ON b.id = br.book_id
                 WHERE  br.user_id = ?
                 ORDER  BY br.id DESC"
            );
            $stmt->execute([$memberId]);
            $borrows = $stmt->fetchAll();

            // Resolve live status
            foreach ($borrows as &$row) {
                if ($row['status'] !== 'returned' &&
                    strtotime('today') > strtotime($row['due_date']) &&
                    $row['return_date'] === null) {
                    $row['status'] = 'overdue';
                }
            }
            unset($row);

            echo json_encode(['success' => true, 'borrows' => $borrows]);
        } catch (PDOException $e) {
            http_response_code(500);
            echo json_encode(['success' => false, 'error' => 'Database error.']);
        }
        exit;
    }
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'Unknown action.']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'error' => 'Method not allowed.']);
    exit;
}

$action = trim($_POST['action'] ?? '');

function req(string $field): string
{
    $v = trim($_POST[$field] ?? '');
    if ($v === '') {
        http_response_code(422);
        echo json_encode(['success' => false, 'error' => "Field '{$field}' is required."]);
        exit;
    }
    return $v;
}

// ── ADD ───────────────────────────────────────────────────────────────────────
if ($action === 'add') {
    $name     = req('name');
    $email    = req('email');
    $password = req('password');

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['success' => false, 'error' => 'Please enter a valid email address.']);
        exit;
    }

    if (strlen($password) < 6) {
        echo json_encode(['success' => false, 'error' => 'Password must be at least 6 characters.']);
        exit;
    }

    try {
        // Unique email check
        $chk = $pdo->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
        $chk->execute([$email]);
        if ($chk->fetch()) {
            echo json_encode(['success' => false, 'error' => 'An account with this email already exists.']);
            exit;
        }

        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare(
            'INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)'
        );
        $stmt->execute([$name, $email, $hash, 'member']);
        $newId = (int) $pdo->lastInsertId();

        echo json_encode(['success' => true, 'id' => $newId, 'message' => 'Member added successfully.']);
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['success' => false, 'error' => 'Database error: ' . $e->getMessage()]);
    }
    exit;
}

http_response_code(400);
echo json_encode(['success' => false, 'error' => 'Unknown action.']);
