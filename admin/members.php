<?php
require_once __DIR__ . '/../includes/auth-check.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/helpers.php';
requireRole('admin');

// Fetch members with borrow count
$members = $pdo->query(
    "SELECT u.id, u.name, u.email, u.created_at,
            COUNT(b.id) AS total_borrows
     FROM   users u
     LEFT JOIN borrows b ON b.user_id = u.id
     WHERE  u.role = 'member'
     GROUP  BY u.id
     ORDER  BY u.name ASC"
)->fetchAll();

// PHP-encode member list for JS history panel
$membersJson = json_encode(array_column($members, null, 'id'));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Studious &mdash; Members</title>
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
        <a href="members.php" class="flex items-center gap-3 px-3 py-2.5 rounded-lg bg-amber-500/10 text-amber-400 font-medium text-sm">
            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            Members
        </a>
        <a href="borrows.php" class="flex items-center gap-3 px-3 py-2.5 rounded-lg hover:bg-slate-800 text-slate-400 hover:text-white font-medium text-sm transition">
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
        <h1 class="text-white font-semibold text-lg">Members</h1>
        <div class="flex items-center gap-3">
            <span class="text-sm text-slate-400"><?= sanitize($_SESSION['name']) ?></span>
            <div class="w-8 h-8 rounded-full bg-amber-500 flex items-center justify-center text-[#0f172a] font-bold text-sm select-none">
                <?= strtoupper(substr($_SESSION['name'], 0, 1)) ?>
            </div>
        </div>
    </header>

    <main class="flex-1 p-6">

        <div id="toast" class="fixed top-5 right-5 z-50 hidden px-4 py-3 rounded-lg text-sm font-medium shadow-lg"></div>

        <!-- Toolbar -->
        <div class="flex flex-col sm:flex-row gap-3 mb-5">
            <div class="relative flex-1">
                <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-500 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                <input id="searchInput" type="text" placeholder="Search by name or email…"
                       class="w-full pl-10 pr-4 py-2.5 rounded-lg bg-[#1e293b] border border-slate-700 text-white placeholder-slate-500 text-sm focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-transparent transition">
            </div>
            <button onclick="openAddModal()"
                    class="flex items-center gap-2 bg-amber-500 hover:bg-amber-600 active:bg-amber-700 text-[#0f172a] font-semibold rounded-lg px-4 py-2.5 text-sm transition whitespace-nowrap">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                Add Member
            </button>
        </div>

        <!-- Table -->
        <div class="bg-[#1e293b] rounded-xl overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-slate-800 text-slate-500 text-xs uppercase tracking-wider">
                            <th class="px-6 py-3 text-left font-medium">Name</th>
                            <th class="px-6 py-3 text-left font-medium">Email</th>
                            <th class="px-6 py-3 text-left font-medium">Date Joined</th>
                            <th class="px-6 py-3 text-center font-medium">Total Borrows</th>
                            <th class="px-6 py-3 text-right font-medium">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800">
                    <?php if (empty($members)): ?>
                        <tr id="emptyRow">
                            <td colspan="5" class="px-6 py-10 text-center text-slate-500">No members yet. Add one above.</td>
                        </tr>
                    <?php else: ?>
                    <?php foreach ($members as $m): ?>
                        <tr class="member-row hover:bg-slate-800/50 transition cursor-pointer"
                            data-search="<?= strtolower(sanitize($m['name']) . ' ' . sanitize($m['email'])) ?>"
                            onclick="openHistoryPanel(<?= (int)$m['id'] ?>)">
                            <td class="px-6 py-3">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-full bg-slate-700 flex items-center justify-center text-white font-semibold text-xs shrink-0">
                                        <?= strtoupper(substr($m['name'], 0, 1)) ?>
                                    </div>
                                    <span class="text-white font-medium"><?= sanitize($m['name']) ?></span>
                                </div>
                            </td>
                            <td class="px-6 py-3 text-slate-400"><?= sanitize($m['email']) ?></td>
                            <td class="px-6 py-3 text-slate-400"><?= formatDate($m['created_at']) ?></td>
                            <td class="px-6 py-3 text-center">
                                <span class="text-white font-semibold"><?= (int)$m['total_borrows'] ?></span>
                            </td>
                            <td class="px-6 py-3 text-right" onclick="event.stopPropagation()">
                                <button onclick="openHistoryPanel(<?= (int)$m['id'] ?>)"
                                        class="text-xs text-amber-400 hover:text-amber-300 font-medium transition">
                                    View History
                                </button>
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

<!-- ══════════════════════ ADD MEMBER MODAL ══════════════════════ -->
<div id="modalBackdrop" class="fixed inset-0 bg-black/60 z-40 hidden" onclick="closeModal()"></div>
<div id="addMemberModal" class="fixed inset-y-0 right-0 w-full max-w-md bg-[#0d1526] z-50 flex flex-col shadow-2xl translate-x-full transition-transform duration-300 ease-in-out">
    <div class="h-16 flex items-center justify-between px-6 border-b border-slate-800 shrink-0">
        <h2 class="text-white font-semibold text-base">Add Member</h2>
        <button onclick="closeModal()" class="w-8 h-8 flex items-center justify-center rounded-lg hover:bg-slate-800 text-slate-400 hover:text-white transition">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
    </div>
    <div class="flex-1 overflow-y-auto px-6 py-5">
        <form id="memberForm" class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-slate-300 mb-1.5">Name <span class="text-red-400">*</span></label>
                <input type="text" id="mName" name="name" required placeholder="Full name"
                       class="w-full rounded-lg bg-[#1e293b] border border-slate-700 text-white placeholder-slate-500 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-transparent transition">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-300 mb-1.5">Email <span class="text-red-400">*</span></label>
                <input type="email" id="mEmail" name="email" required placeholder="member@example.com"
                       class="w-full rounded-lg bg-[#1e293b] border border-slate-700 text-white placeholder-slate-500 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-transparent transition">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-300 mb-1.5">Password <span class="text-red-400">*</span></label>
                <input type="password" id="mPassword" name="password" required placeholder="Min. 6 characters"
                       class="w-full rounded-lg bg-[#1e293b] border border-slate-700 text-white placeholder-slate-500 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-transparent transition">
            </div>
            <div id="memberFormError" class="hidden rounded-lg bg-red-500/10 border border-red-500/30 px-4 py-3 text-sm text-red-400"></div>
        </form>
    </div>
    <div class="px-6 py-4 border-t border-slate-800 flex gap-3 shrink-0">
        <button onclick="closeModal()" class="flex-1 rounded-lg border border-slate-700 hover:bg-slate-800 text-slate-300 py-2.5 text-sm font-medium transition">Cancel</button>
        <button id="memberSubmitBtn" onclick="submitMember()"
                class="flex-1 rounded-lg bg-amber-500 hover:bg-amber-600 text-[#0f172a] py-2.5 text-sm font-semibold transition">
            Add Member
        </button>
    </div>
</div>

<!-- ══════════════════════ HISTORY PANEL ══════════════════════ -->
<div id="historyBackdrop" class="fixed inset-0 bg-black/60 z-40 hidden" onclick="closeHistory()"></div>
<div id="historyPanel" class="fixed inset-y-0 right-0 w-full max-w-lg bg-[#0d1526] z-50 flex flex-col shadow-2xl translate-x-full transition-transform duration-300 ease-in-out">
    <div class="h-16 flex items-center justify-between px-6 border-b border-slate-800 shrink-0">
        <div>
            <h2 id="historyName" class="text-white font-semibold text-base"></h2>
            <p id="historyEmail" class="text-xs text-slate-500"></p>
        </div>
        <button onclick="closeHistory()" class="w-8 h-8 flex items-center justify-center rounded-lg hover:bg-slate-800 text-slate-400 hover:text-white transition">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
    </div>
    <div class="flex-1 overflow-y-auto">
        <div id="historyContent" class="px-6 py-5 text-sm text-slate-400">Loading…</div>
    </div>
</div>

<script>
const MEMBERS = <?= $membersJson ?>;

// ── Search ──────────────────────────────────────────────────────────────────
document.getElementById('searchInput').addEventListener('input', function () {
    const q = this.value.toLowerCase().trim();
    let visible = 0;
    document.querySelectorAll('.member-row').forEach(row => {
        const match = row.dataset.search.includes(q);
        row.style.display = match ? '' : 'none';
        if (match) visible++;
    });
    const empty = document.getElementById('emptyRow');
    if (empty) empty.style.display = visible === 0 ? '' : 'none';
});

// ── Add Member Modal ────────────────────────────────────────────────────────
function openAddModal() {
    document.getElementById('memberForm').reset();
    document.getElementById('memberFormError').classList.add('hidden');
    document.getElementById('modalBackdrop').classList.remove('hidden');
    requestAnimationFrame(() => document.getElementById('addMemberModal').classList.remove('translate-x-full'));
}

function closeModal() {
    document.getElementById('addMemberModal').classList.add('translate-x-full');
    setTimeout(() => document.getElementById('modalBackdrop').classList.add('hidden'), 300);
}

function submitMember() {
    const btn = document.getElementById('memberSubmitBtn');
    const errEl = document.getElementById('memberFormError');
    errEl.classList.add('hidden');
    btn.disabled = true;
    btn.textContent = 'Saving…';

    const fd = new FormData(document.getElementById('memberForm'));
    fd.append('action', 'add');

    fetch('../api/members.php', { method: 'POST', body: fd })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                closeModal();
                showToast(data.message, 'success');
                setTimeout(() => location.reload(), 900);
            } else {
                errEl.textContent = data.error || 'An error occurred.';
                errEl.classList.remove('hidden');
                btn.disabled = false;
                btn.textContent = 'Add Member';
            }
        })
        .catch(() => {
            errEl.textContent = 'Network error. Please try again.';
            errEl.classList.remove('hidden');
            btn.disabled = false;
            btn.textContent = 'Add Member';
        });
}

// ── History Panel ───────────────────────────────────────────────────────────
function openHistoryPanel(memberId) {
    const member = MEMBERS[memberId];
    if (!member) return;

    document.getElementById('historyName').textContent  = member.name;
    document.getElementById('historyEmail').textContent = member.email;
    document.getElementById('historyContent').innerHTML = '<p class="text-slate-400">Loading…</p>';

    document.getElementById('historyBackdrop').classList.remove('hidden');
    requestAnimationFrame(() => document.getElementById('historyPanel').classList.remove('translate-x-full'));

    fetch(`../api/members.php?action=history&id=${memberId}`)
        .then(r => r.json())
        .then(data => {
            if (!data.success) {
                document.getElementById('historyContent').innerHTML =
                    `<p class="text-red-400">${data.error || 'Failed to load history.'}</p>`;
                return;
            }
            const rows = data.borrows;
            if (!rows.length) {
                document.getElementById('historyContent').innerHTML =
                    '<p class="text-slate-500 text-center py-8">No borrow history for this member.</p>';
                return;
            }
            let html = `<table class="w-full text-sm">
                <thead><tr class="text-slate-500 text-xs uppercase tracking-wider border-b border-slate-800">
                    <th class="pb-3 text-left font-medium">Book</th>
                    <th class="pb-3 text-left font-medium">Borrowed</th>
                    <th class="pb-3 text-left font-medium">Due</th>
                    <th class="pb-3 text-left font-medium">Status</th>
                </tr></thead><tbody class="divide-y divide-slate-800">`;
            rows.forEach(r => {
                const badgeClass = r.status === 'returned'
                    ? 'bg-green-500/10 text-green-400 border-green-500/30'
                    : r.status === 'overdue'
                        ? 'bg-red-500/10 text-red-400 border-red-500/30'
                        : 'bg-amber-500/10 text-amber-400 border-amber-500/30';
                html += `<tr class="border-b border-slate-800/50">
                    <td class="py-3 pr-4 text-white">${escHtml(r.book_title)}</td>
                    <td class="py-3 pr-4 text-slate-400">${r.borrow_date}</td>
                    <td class="py-3 pr-4 text-slate-400">${r.due_date}</td>
                    <td class="py-3">
                        <span class="inline-flex px-2 py-0.5 rounded-full text-xs font-medium border ${badgeClass}">
                            ${r.status.charAt(0).toUpperCase() + r.status.slice(1)}
                        </span>
                    </td>
                </tr>`;
            });
            html += '</tbody></table>';
            document.getElementById('historyContent').innerHTML = html;
        })
        .catch(() => {
            document.getElementById('historyContent').innerHTML =
                '<p class="text-red-400">Network error loading history.</p>';
        });
}

function closeHistory() {
    document.getElementById('historyPanel').classList.add('translate-x-full');
    setTimeout(() => document.getElementById('historyBackdrop').classList.add('hidden'), 300);
}

function escHtml(str) {
    return String(str).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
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

document.addEventListener('keydown', e => {
    if (e.key === 'Escape') { closeModal(); closeHistory(); }
});
</script>
</body>
</html>
