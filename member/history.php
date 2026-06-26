<?php
require_once __DIR__ . '/../includes/auth-check.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/helpers.php';
requireRole('member');

$userId = (int) $_SESSION['user_id'];

// Pagination
$perPage     = 10;
$currentPage = max(1, (int) ($_GET['page'] ?? 1));
$offset      = ($currentPage - 1) * $perPage;

// Total count
$totalStmt = $pdo->prepare('SELECT COUNT(*) FROM borrows WHERE user_id = ?');
$totalStmt->execute([$userId]);
$totalRows  = (int) $totalStmt->fetchColumn();
$totalPages = max(1, (int) ceil($totalRows / $perPage));
$currentPage = min($currentPage, $totalPages);

// Status filter
$filterStatus = trim($_GET['status'] ?? '');
$allowedStatuses = ['borrowed', 'returned', 'overdue', ''];

if (!in_array($filterStatus, $allowedStatuses, true)) {
    $filterStatus = '';
}

// Paginated results
// Overdue is computed from due_date vs today rather than stored status
$sql = "SELECT br.id, b.title, b.author,
               br.borrow_date, br.due_date, br.return_date, br.status
        FROM   borrows br
        JOIN   books   b ON b.id = br.book_id
        WHERE  br.user_id = :uid
        ORDER  BY br.id DESC
        LIMIT  :limit OFFSET :offset";

$stmt = $pdo->prepare($sql);
$stmt->bindValue(':uid',    $userId,  PDO::PARAM_INT);
$stmt->bindValue(':limit',  $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset,  PDO::PARAM_INT);
$stmt->execute();
$rows = $stmt->fetchAll();

// Resolve live statuses then apply optional filter
$resolved = [];
foreach ($rows as $row) {
    $row['_status'] = resolveStatus($row['status'], $row['due_date'], $row['return_date']);
    $resolved[] = $row;
}

if ($filterStatus !== '') {
    $resolved = array_values(array_filter($resolved, fn($r) => $r['_status'] === $filterStatus));
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Studious &mdash; My History</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#0f172a] text-slate-300 min-h-screen flex">

<!-- ══════════════════════ SIDEBAR ══════════════════════ -->
<aside class="fixed inset-y-0 left-0 w-60 bg-[#0d1526] flex flex-col z-30">
    <div class="h-16 flex items-center px-6 border-b border-slate-800">
        <div class="flex items-center gap-2.5">
            <div class="w-8 h-8 rounded-lg bg-amber-500 flex items-center justify-center shrink-0">
                <svg class="w-4 h-4 text-[#0f172a]" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M4 4a2 2 0 0 1 2-2h8l6 6v12a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V4zm2 0v16h12V9h-5a1 1 0 0 1-1-1V4H6zm7 0v3h3l-3-3z"/>
                </svg>
            </div>
            <span class="text-white font-bold text-lg tracking-tight">Studious</span>
        </div>
    </div>
    <nav class="flex-1 px-3 py-5 space-y-1 overflow-y-auto">
        <a href="dashboard.php"
           class="flex items-center gap-3 px-3 py-2.5 rounded-lg hover:bg-slate-800 text-slate-400 hover:text-white font-medium text-sm transition">
            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
            </svg>
            Dashboard
        </a>
        <a href="history.php"
           class="flex items-center gap-3 px-3 py-2.5 rounded-lg bg-amber-500/10 text-amber-400 font-medium text-sm">
            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/>
            </svg>
            History
        </a>
    </nav>
    <div class="px-3 py-4 border-t border-slate-800">
        <a href="../logout.php"
           class="flex items-center gap-3 px-3 py-2.5 rounded-lg hover:bg-red-500/10 text-slate-400 hover:text-red-400 font-medium text-sm transition">
            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
            </svg>
            Logout
        </a>
    </div>
</aside>

<!-- ══════════════════════ MAIN WRAPPER ══════════════════════ -->
<div class="ml-60 flex flex-col min-h-screen flex-1">

    <header class="h-16 bg-[#0d1526] border-b border-slate-800 flex items-center justify-between px-6 sticky top-0 z-20">
        <h1 class="text-white font-semibold text-lg">Borrowing History</h1>
        <div class="flex items-center gap-3">
            <span class="text-sm text-slate-400"><?= sanitize($_SESSION['name']) ?></span>
            <div class="w-8 h-8 rounded-full bg-amber-500 flex items-center justify-center text-[#0f172a] font-bold text-sm select-none">
                <?= strtoupper(substr($_SESSION['name'], 0, 1)) ?>
            </div>
        </div>
    </header>

    <main class="flex-1 p-6 space-y-5">

        <!-- Filter bar -->
        <div class="flex flex-wrap items-center gap-2">
            <?php
            $statuses = ['' => 'All', 'borrowed' => 'Borrowed', 'overdue' => 'Overdue', 'returned' => 'Returned'];
            foreach ($statuses as $val => $label):
                $active = ($filterStatus === $val);
                $cls = $active
                    ? 'bg-amber-500 text-[#0f172a] font-semibold'
                    : 'bg-[#1e293b] border border-slate-700 text-slate-400 hover:text-white hover:border-slate-600';
            ?>
            <a href="?status=<?= urlencode($val) ?>&page=1"
               class="px-3 py-1.5 rounded-lg text-sm transition <?= $cls ?>">
                <?= $label ?>
            </a>
            <?php endforeach; ?>
            <span class="ml-auto text-xs text-slate-600"><?= $totalRows ?> total records</span>
        </div>

        <!-- Table -->
        <div class="bg-[#1e293b] rounded-xl overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-slate-800 text-slate-500 text-xs uppercase tracking-wider">
                            <th class="px-6 py-3 text-left font-medium">Book Title</th>
                            <th class="px-6 py-3 text-left font-medium">Author</th>
                            <th class="px-6 py-3 text-left font-medium">Borrow Date</th>
                            <th class="px-6 py-3 text-left font-medium">Due Date</th>
                            <th class="px-6 py-3 text-left font-medium">Return Date</th>
                            <th class="px-6 py-3 text-left font-medium">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800">
                    <?php if (empty($resolved)): ?>
                        <tr>
                            <td colspan="6" class="px-6 py-10 text-center text-slate-500">
                                <?= $filterStatus ? 'No records match this filter.' : 'No borrow history yet.' ?>
                            </td>
                        </tr>
                    <?php else: ?>
                    <?php foreach ($resolved as $row):
                        $status = $row['_status'];
                        $isOver = ($status === 'overdue');
                    ?>
                        <tr class="<?= $isOver ? 'bg-red-500/5 hover:bg-red-500/10' : 'hover:bg-slate-800/50' ?> transition">
                            <td class="px-6 py-3 text-white font-medium"><?= sanitize($row['title']) ?></td>
                            <td class="px-6 py-3 text-slate-400"><?= sanitize($row['author']) ?></td>
                            <td class="px-6 py-3 text-slate-400"><?= formatDate($row['borrow_date']) ?></td>
                            <td class="px-6 py-3 <?= $isOver ? 'text-red-400 font-medium' : 'text-slate-400' ?>"><?= formatDate($row['due_date']) ?></td>
                            <td class="px-6 py-3 text-slate-400"><?= formatDate($row['return_date']) ?></td>
                            <td class="px-6 py-3">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium <?= statusBadgeClass($status) ?>">
                                    <?= ucfirst($status) ?>
                                </span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <?php if ($totalPages > 1): ?>
            <div class="px-6 py-4 border-t border-slate-800 flex items-center justify-between text-sm">
                <span class="text-slate-500">
                    Page <?= $currentPage ?> of <?= $totalPages ?>
                </span>
                <div class="flex gap-2">
                    <?php if ($currentPage > 1): ?>
                    <a href="?status=<?= urlencode($filterStatus) ?>&page=<?= $currentPage - 1 ?>"
                       class="px-3 py-1.5 rounded-lg bg-[#0f172a] border border-slate-700 text-slate-400 hover:text-white hover:border-slate-600 transition text-xs">
                        &larr; Prev
                    </a>
                    <?php endif; ?>
                    <?php if ($currentPage < $totalPages): ?>
                    <a href="?status=<?= urlencode($filterStatus) ?>&page=<?= $currentPage + 1 ?>"
                       class="px-3 py-1.5 rounded-lg bg-[#0f172a] border border-slate-700 text-slate-400 hover:text-white hover:border-slate-600 transition text-xs">
                        Next &rarr;
                    </a>
                    <?php endif; ?>
                </div>
            </div>
            <?php endif; ?>
        </div>

    </main>

    <footer class="px-6 py-4 border-t border-slate-800 text-center text-xs text-slate-600">
        &copy; 2025 Studious Library System. All rights reserved.
    </footer>
</div>
</body>
</html>
