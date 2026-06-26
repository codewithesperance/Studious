<?php
require_once __DIR__ . '/../includes/auth-check.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/helpers.php';
requireRole('admin');

// Dropdowns
$membersList = $pdo->query(
    "SELECT id, name, email FROM users WHERE role = 'member' ORDER BY name ASC"
)->fetchAll();

$availableBooks = $pdo->query(
    'SELECT id, title, author, available_copies FROM books WHERE available_copies > 0 ORDER BY title ASC'
)->fetchAll();

// Full borrows table
$borrows = $pdo->query(
    "SELECT br.id, u.name AS member_name, b.title AS book_title,
            br.borrow_date, br.due_date, br.return_date, br.status, br.book_id
     FROM   borrows br
     JOIN   users   u ON u.id = br.user_id
     JOIN   books   b ON b.id = br.book_id
     ORDER  BY br.id DESC"
)->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Studious &mdash; Borrows</title>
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
        <a href="dashboard.php" class="flex items-center gap-3 px-3 py-2.5 rounded-lg hover:bg-slate-800 text-slate-400 hover:text-white font-medium text-sm transition">
            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
            Dashboard
        </a>
        <a href="books.php" class="flex items-center gap-3 px-3 py-2.5 rounded-lg hover:bg-slate-800 text-slate-400 hover:text-white font-medium text-sm transition">
            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
            Books
        </a>
        <a href="members.php" class="flex items-center gap-3 px-3 py-2.5 rounded-lg hover:bg-slate-800 text-slate-400 hover:text-white font-medium text-sm transition">
            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            Members
        </a>
        <a href="borrows.php" class="flex items-center gap-3 px-3 py-2.5 rounded-lg bg-amber-500/10 text-amber-400 font-medium text-sm">
            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
            Borrows
        </a>
    </nav>
    <div class="px-3 py-4 border-t border-slate-800">
        <a href="../logout.php" class="flex items-center gap-3 px-3 py-2.5 rounded-lg hover:bg-red-500/10 text-slate-400 hover:text-red-400 font-medium text-sm transition">
            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
            Logout
        </a>
    </div>
</aside>

<!-- ══════════════════════ MAIN WRAPPER ══════════════════════ -->
<div class="ml-60 flex flex-col min-h-screen flex-1">

    <header class="h-16 bg-[#0d1526] border-b border-slate-800 flex items-center justify-between px-6 sticky top-0 z-20">
        <h1 class="text-white font-semibold text-lg">Borrows</h1>
        <div class="flex items-center gap-3">
            <span class="text-sm text-slate-400"><?= sanitize($_SESSION['name']) ?></span>
            <div class="w-8 h-8 rounded-full bg-amber-500 flex items-center justify-center text-[#0f172a] font-bold text-sm select-none">
                <?= strtoupper(substr($_SESSION['name'], 0, 1)) ?>
            </div>
        </div>
    </header>

    <main class="flex-1 p-6 space-y-6">

        <div id="toast" class="fixed top-5 right-5 z-50 hidden px-4 py-3 rounded-lg text-sm font-medium shadow-lg"></div>

        <!-- Issue Book Form -->
        <div class="bg-[#1e293b] rounded-xl px-6 py-5">
            <h2 class="text-white font-semibold mb-4">Issue a Book</h2>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 items-end">

                <div>
                    <label class="block text-xs font-medium text-slate-400 mb-1.5 uppercase tracking-wider">Member</label>
                    <select id="issueUser"
                            class="w-full rounded-lg bg-[#0f172a] border border-slate-700 text-white px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-transparent transition">
                        <option value="">Select member…</option>
                        <?php foreach ($membersList as $m): ?>
                        <option value="<?= (int)$m['id'] ?>"><?= sanitize($m['name']) ?> &lt;<?= sanitize($m['email']) ?>&gt;</option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-400 mb-1.5 uppercase tracking-wider">Book</label>
                    <select id="issueBook"
                            class="w-full rounded-lg bg-[#0f172a] border border-slate-700 text-white px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-transparent transition">
                        <option value="">Select book…</option>
                        <?php foreach ($availableBooks as $b): ?>
                        <option value="<?= (int)$b['id'] ?>"><?= sanitize($b['title']) ?> (<?= (int)$b['available_copies'] ?> avail.)</option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div>
                    <button onclick="issueBook()"
                            id="issueBtn"
                            class="w-full flex items-center justify-center gap-2 bg-amber-500 hover:bg-amber-600 active:bg-amber-700 text-[#0f172a] font-semibold rounded-lg px-4 py-2.5 text-sm transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        Confirm Issue
                    </button>
                </div>

            </div>
            <div id="issueError" class="hidden mt-3 rounded-lg bg-red-500/10 border border-red-500/30 px-4 py-2.5 text-sm text-red-400"></div>
        </div>

        <!-- Borrows Table -->
        <div class="bg-[#1e293b] rounded-xl overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-800">
                <h2 class="text-white font-semibold">All Borrow Records</h2>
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
                            <th class="px-6 py-3 text-right font-medium">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800">
                    <?php if (empty($borrows)): ?>
                        <tr>
                            <td colspan="6" class="px-6 py-10 text-center text-slate-500">No borrow records yet.</td>
                        </tr>
                    <?php else: ?>
                    <?php foreach ($borrows as $row):
                        $status   = resolveStatus($row['status'], $row['due_date'], $row['return_date']);
                        $isOver   = ($status === 'overdue');
                        $rowClass = $isOver ? 'bg-red-500/5 hover:bg-red-500/10' : 'hover:bg-slate-800/50';
                    ?>
                        <tr class="transition <?= $rowClass ?>">
                            <td class="px-6 py-3 text-white font-medium"><?= sanitize($row['member_name']) ?></td>
                            <td class="px-6 py-3 text-slate-300"><?= sanitize($row['book_title']) ?></td>
                            <td class="px-6 py-3 text-slate-400"><?= formatDate($row['borrow_date']) ?></td>
                            <td class="px-6 py-3 <?= $isOver ? 'text-red-400 font-medium' : 'text-slate-400' ?>">
                                <?= formatDate($row['due_date']) ?>
                                <?php if ($isOver): ?>
                                <span class="ml-1 text-xs text-red-400/70">(overdue)</span>
                                <?php endif; ?>
                            </td>
                            <td class="px-6 py-3">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium <?= statusBadgeClass($status) ?>">
                                    <?= ucfirst($status) ?>
                                </span>
                            </td>
                            <td class="px-6 py-3 text-right">
                                <?php if ($status !== 'returned'): ?>
                                <button onclick="returnBook(<?= (int)$row['id'] ?>, '<?= sanitize($row['book_title']) ?>')"
                                        class="inline-flex items-center gap-1 text-xs text-green-400 hover:text-green-300 font-medium transition">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    Return
                                </button>
                                <?php else: ?>
                                <span class="text-xs text-slate-600 italic">Returned <?= formatDate($row['return_date']) ?></span>
                                <?php endif; ?>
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

<script>
function issueBook() {
    const userId = document.getElementById('issueUser').value;
    const bookId = document.getElementById('issueBook').value;
    const errEl  = document.getElementById('issueError');
    const btn    = document.getElementById('issueBtn');

    errEl.classList.add('hidden');

    if (!userId || !bookId) {
        errEl.textContent = 'Please select both a member and a book.';
        errEl.classList.remove('hidden');
        return;
    }

    btn.disabled = true;
    btn.textContent = 'Processing…';

    const fd = new FormData();
    fd.append('action',  'issue');
    fd.append('user_id', userId);
    fd.append('book_id', bookId);

    fetch('../api/borrows.php', { method: 'POST', body: fd })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                showToast(data.message, 'success');
                setTimeout(() => location.reload(), 1000);
            } else {
                errEl.textContent = data.error || 'Could not issue book.';
                errEl.classList.remove('hidden');
                btn.disabled = false;
                btn.textContent = 'Confirm Issue';
            }
        })
        .catch(() => {
            errEl.textContent = 'Network error. Please try again.';
            errEl.classList.remove('hidden');
            btn.disabled = false;
            btn.textContent = 'Confirm Issue';
        });
}

function returnBook(borrowId, title) {
    if (!confirm(`Mark "${title}" as returned?`)) return;

    const fd = new FormData();
    fd.append('action',    'return');
    fd.append('borrow_id', borrowId);

    fetch('../api/borrows.php', { method: 'POST', body: fd })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                showToast(data.message, 'success');
                setTimeout(() => location.reload(), 900);
            } else {
                showToast(data.error || 'Could not process return.', 'error');
            }
        })
        .catch(() => showToast('Network error. Please try again.', 'error'));
}

function showToast(message, type = 'success') {
    const t = document.getElementById('toast');
    t.textContent = message;
    t.className = [
        'fixed top-5 right-5 z-50 px-4 py-3 rounded-lg text-sm font-medium shadow-lg',
        type === 'success'
            ? 'bg-green-500/10 border border-green-500/30 text-green-400'
            : 'bg-red-500/10 border border-red-500/30 text-red-400'
    ].join(' ');
    t.classList.remove('hidden');
    setTimeout(() => t.classList.add('hidden'), 3000);
}
</script>
</body>
</html>
