<?php
require_once __DIR__ . '/../includes/auth-check.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/helpers.php';
requireRole('member');

$userId = (int) $_SESSION['user_id'];

// Currently borrowed (not returned)
$activeBorrows = $pdo->prepare(
    "SELECT br.id, b.title, b.author, b.category,
            br.borrow_date, br.due_date, br.status
     FROM   borrows br
     JOIN   books   b ON b.id = br.book_id
     WHERE  br.user_id = ?
       AND  br.status  != 'returned'
       AND  br.return_date IS NULL
     ORDER  BY br.due_date ASC"
);
$activeBorrows->execute([$userId]);
$active = $activeBorrows->fetchAll();

// Full history
$historyStmt = $pdo->prepare(
    "SELECT br.id, b.title, b.author,
            br.borrow_date, br.due_date, br.return_date, br.status
     FROM   borrows br
     JOIN   books   b ON b.id = br.book_id
     WHERE  br.user_id = ?
     ORDER  BY br.id DESC
     LIMIT  10"
);
$historyStmt->execute([$userId]);
$history = $historyStmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Studious &mdash; My Dashboard</title>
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
           class="flex items-center gap-3 px-3 py-2.5 rounded-lg bg-amber-500/10 text-amber-400 font-medium text-sm">
            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
            </svg>
            Dashboard
        </a>
        <a href="history.php"
           class="flex items-center gap-3 px-3 py-2.5 rounded-lg hover:bg-slate-800 text-slate-400 hover:text-white font-medium text-sm transition">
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
        <h1 class="text-white font-semibold text-lg">My Dashboard</h1>
        <div class="flex items-center gap-3">
            <span class="text-sm text-slate-400"><?= sanitize($_SESSION['name']) ?></span>
            <div class="w-8 h-8 rounded-full bg-amber-500 flex items-center justify-center text-[#0f172a] font-bold text-sm select-none">
                <?= strtoupper(substr($_SESSION['name'], 0, 1)) ?>
            </div>
        </div>
    </header>

    <main class="flex-1 p-6 space-y-6">

        <!-- Currently Borrowed -->
        <div>
            <h2 class="text-white font-semibold mb-4">
                Currently Borrowed
                <?php if (!empty($active)): ?>
                <span class="ml-2 text-xs font-medium bg-amber-500/10 text-amber-400 border border-amber-500/30 px-2 py-0.5 rounded-full"><?= count($active) ?></span>
                <?php endif; ?>
            </h2>

            <?php if (empty($active)): ?>
            <div class="bg-[#1e293b] rounded-xl px-6 py-10 text-center text-slate-500">
                You have no books currently borrowed.
            </div>
            <?php else: ?>
            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-4">
            <?php foreach ($active as $row):
                $status  = resolveStatus($row['status'], $row['due_date']);
                $days    = daysUntilDue($row['due_date']);
                $isOver  = ($status === 'overdue');

                if ($isOver) {
                    $dueBg    = 'bg-red-500/10 border-red-500/30';
                    $dueText  = 'text-red-400';
                    $dueLabel = abs($days) . ' ' . (abs($days) === 1 ? 'day' : 'days') . ' overdue';
                } elseif ($days <= 3) {
                    $dueBg    = 'bg-amber-500/10 border-amber-500/30';
                    $dueText  = 'text-amber-400';
                    $dueLabel = $days === 0 ? 'Due today' : "Due in {$days} " . ($days === 1 ? 'day' : 'days');
                } else {
                    $dueBg    = 'bg-green-500/10 border-green-500/30';
                    $dueText  = 'text-green-400';
                    $dueLabel = "Due in {$days} days";
                }
            ?>
            <div class="bg-[#1e293b] rounded-xl p-5 flex flex-col gap-3 border border-slate-800 hover:border-slate-700 transition">
                <!-- Category badge -->
                <div class="flex items-start justify-between gap-2">
                    <span class="text-xs font-medium bg-slate-700 text-slate-300 px-2.5 py-0.5 rounded-full">
                        <?= sanitize($row['category']) ?>
                    </span>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium border <?= $dueBg ?> <?= $dueText ?>">
                        <?= $dueLabel ?>
                    </span>
                </div>

                <!-- Title / Author -->
                <div class="flex-1">
                    <h3 class="text-white font-semibold text-sm leading-snug"><?= sanitize($row['title']) ?></h3>
                    <p class="text-slate-500 text-xs mt-0.5"><?= sanitize($row['author']) ?></p>
                </div>

                <!-- Dates -->
                <div class="grid grid-cols-2 gap-2 pt-1 border-t border-slate-800 text-xs text-slate-500">
                    <div>
                        <span class="block text-slate-600 uppercase tracking-wider text-[10px] mb-0.5">Borrowed</span>
                        <?= formatDate($row['borrow_date']) ?>
                    </div>
                    <div>
                        <span class="block text-slate-600 uppercase tracking-wider text-[10px] mb-0.5">Due</span>
                        <span class="<?= $dueText ?>"><?= formatDate($row['due_date']) ?></span>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>

        <!-- Recent History -->
        <div class="bg-[#1e293b] rounded-xl">
            <div class="flex items-center justify-between px-6 py-4 border-b border-slate-800">
                <h2 class="text-white font-semibold">Recent History</h2>
                <a href="history.php" class="text-xs text-amber-400 hover:text-amber-300 transition">View all &rarr;</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-slate-800 text-slate-500 text-xs uppercase tracking-wider">
                            <th class="px-6 py-3 text-left font-medium">Book</th>
                            <th class="px-6 py-3 text-left font-medium">Borrowed</th>
                            <th class="px-6 py-3 text-left font-medium">Due</th>
                            <th class="px-6 py-3 text-left font-medium">Returned</th>
                            <th class="px-6 py-3 text-left font-medium">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800">
                    <?php if (empty($history)): ?>
                        <tr><td colspan="5" class="px-6 py-10 text-center text-slate-500">No history yet.</td></tr>
                    <?php else: ?>
                    <?php foreach ($history as $row):
                        $status = resolveStatus($row['status'], $row['due_date'], $row['return_date']);
                    ?>
                        <tr class="hover:bg-slate-800/50 transition">
                            <td class="px-6 py-3 text-white font-medium"><?= sanitize($row['title']) ?></td>
                            <td class="px-6 py-3 text-slate-400"><?= formatDate($row['borrow_date']) ?></td>
                            <td class="px-6 py-3 text-slate-400"><?= formatDate($row['due_date']) ?></td>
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
        </div>

    </main>

    <footer class="px-6 py-4 border-t border-slate-800 text-center text-xs text-slate-600">
        &copy; 2025 Studious Library System. All rights reserved.
    </footer>
</div>
</body>
</html>
