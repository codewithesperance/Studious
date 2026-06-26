<?php
require_once __DIR__ . '/../includes/auth-check.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/helpers.php';
requireRole('admin');

// ── Stats ────────────────────────────────────────────────────────────────────
$totalBooks     = (int) $pdo->query('SELECT COALESCE(SUM(total_copies), 0)     FROM books')->fetchColumn();
$availableBooks = (int) $pdo->query('SELECT COALESCE(SUM(available_copies), 0) FROM books')->fetchColumn();
$borrowed       = (int) $pdo->query("SELECT COUNT(*) FROM borrows WHERE status = 'borrowed'")->fetchColumn();

// Overdue: status='borrowed' in DB but due_date < today, plus explicit 'overdue' rows
$overdue = (int) $pdo->query(
    "SELECT COUNT(*) FROM borrows
     WHERE status IN ('borrowed','overdue')
       AND due_date < CURDATE()
       AND return_date IS NULL"
)->fetchColumn();

// ── Recent borrows (last 5) ───────────────────────────────────────────────────
$recentBorrows = $pdo->query(
    "SELECT br.id, u.name AS member_name, b.title AS book_title,
            br.borrow_date, br.due_date, br.return_date, br.status
     FROM   borrows br
     JOIN   users   u ON u.id = br.user_id
     JOIN   books   b ON b.id = br.book_id
     ORDER  BY br.id DESC
     LIMIT  5"
)->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Studious &mdash; Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#0f172a] text-slate-300 min-h-screen flex">

<!-- ═══════════════════════════════ SIDEBAR ═══════════════════════════════ -->
<aside class="fixed inset-y-0 left-0 w-60 bg-[#0d1526] flex flex-col z-30">

    <!-- Wordmark -->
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

    <!-- Nav -->
    <nav class="flex-1 px-3 py-5 space-y-1 overflow-y-auto">

        <a href="dashboard.php"
           class="flex items-center gap-3 px-3 py-2.5 rounded-lg bg-amber-500/10 text-amber-400 font-medium text-sm">
            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
            </svg>
            Dashboard
        </a>

        <a href="books.php"
           class="flex items-center gap-3 px-3 py-2.5 rounded-lg hover:bg-slate-800 text-slate-400 hover:text-white font-medium text-sm transition">
            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
            </svg>
            Books
        </a>

        <a href="members.php"
           class="flex items-center gap-3 px-3 py-2.5 rounded-lg hover:bg-slate-800 text-slate-400 hover:text-white font-medium text-sm transition">
            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
            </svg>
            Members
        </a>

        <a href="borrows.php"
           class="flex items-center gap-3 px-3 py-2.5 rounded-lg hover:bg-slate-800 text-slate-400 hover:text-white font-medium text-sm transition">
            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
            </svg>
            Borrows
        </a>

    </nav>

    <!-- Logout -->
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

<!-- ═══════════════════════════ MAIN WRAPPER ══════════════════════════════ -->
<div class="ml-60 flex flex-col min-h-screen flex-1">

    <!-- Top header -->
    <header class="h-16 bg-[#0d1526] border-b border-slate-800 flex items-center justify-between px-6 sticky top-0 z-20">
        <h1 class="text-white font-semibold text-lg">Dashboard</h1>
        <div class="flex items-center gap-3">
            <span class="text-sm text-slate-400"><?= sanitize($_SESSION['name']) ?></span>
            <div class="w-8 h-8 rounded-full bg-amber-500 flex items-center justify-center text-[#0f172a] font-bold text-sm select-none">
                <?= strtoupper(substr($_SESSION['name'], 0, 1)) ?>
            </div>
        </div>
    </header>

    <!-- Content -->
    <main class="flex-1 p-6 space-y-6">

        <!-- Stat cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">

            <!-- Total Books -->
            <div class="bg-[#1e293b] rounded-xl p-5 flex items-center gap-4">
                <div class="w-11 h-11 rounded-lg bg-blue-500/10 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5 text-blue-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                    </svg>
                </div>
                <div>
                    <p class="text-xs text-slate-500 uppercase tracking-wider font-medium">Total Books</p>
                    <p class="text-2xl font-bold text-white mt-0.5"><?= $totalBooks ?></p>
                </div>
            </div>

            <!-- Available -->
            <div class="bg-[#1e293b] rounded-xl p-5 flex items-center gap-4">
                <div class="w-11 h-11 rounded-lg bg-green-500/10 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5 text-green-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <div>
                    <p class="text-xs text-slate-500 uppercase tracking-wider font-medium">Available</p>
                    <p class="text-2xl font-bold text-white mt-0.5"><?= $availableBooks ?></p>
                </div>
            </div>

            <!-- Borrowed -->
            <div class="bg-[#1e293b] rounded-xl p-5 flex items-center gap-4">
                <div class="w-11 h-11 rounded-lg bg-amber-500/10 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5 text-amber-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                </div>
                <div>
                    <p class="text-xs text-slate-500 uppercase tracking-wider font-medium">Borrowed</p>
                    <p class="text-2xl font-bold text-white mt-0.5"><?= $borrowed ?></p>
                </div>
            </div>

            <!-- Overdue -->
            <div class="bg-[#1e293b] rounded-xl p-5 flex items-center gap-4">
                <div class="w-11 h-11 rounded-lg bg-red-500/10 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5 text-red-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <div>
                    <p class="text-xs text-slate-500 uppercase tracking-wider font-medium">Overdue</p>
                    <p class="text-2xl font-bold text-white mt-0.5"><?= $overdue ?></p>
                </div>
            </div>

        </div>

        <!-- Recent Borrows -->
        <div class="bg-[#1e293b] rounded-xl">
            <div class="flex items-center justify-between px-6 py-4 border-b border-slate-800">
                <h2 class="text-white font-semibold">Recent Borrows</h2>
                <a href="borrows.php" class="text-xs text-amber-400 hover:text-amber-300 transition">View all &rarr;</a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-slate-800 text-slate-500 text-xs uppercase tracking-wider">
                            <th class="px-6 py-3 text-left font-medium">Member</th>
                            <th class="px-6 py-3 text-left font-medium">Book</th>
                            <th class="px-6 py-3 text-left font-medium">Borrow Date</th>
                            <th class="px-6 py-3 text-left font-medium">Due Date</th>
                            <th class="px-6 py-3 text-left font-medium">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800">
                        <?php if (empty($recentBorrows)): ?>
                        <tr>
                            <td colspan="5" class="px-6 py-10 text-center text-slate-500">No borrow records yet.</td>
                        </tr>
                        <?php else: ?>
                        <?php foreach ($recentBorrows as $row):
                            $status = resolveStatus($row['status'], $row['due_date'], $row['return_date']);
                        ?>
                        <tr class="hover:bg-slate-800/50 transition">
                            <td class="px-6 py-3 text-white font-medium"><?= sanitize($row['member_name']) ?></td>
                            <td class="px-6 py-3 text-slate-300"><?= sanitize($row['book_title']) ?></td>
                            <td class="px-6 py-3 text-slate-400"><?= formatDate($row['borrow_date']) ?></td>
                            <td class="px-6 py-3 text-slate-400"><?= formatDate($row['due_date']) ?></td>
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

    <!-- Footer -->
    <footer class="px-6 py-4 border-t border-slate-800 text-center text-xs text-slate-600">
        &copy; 2025 Studious Library System. All rights reserved.
    </footer>

</div>
</body>
</html>
