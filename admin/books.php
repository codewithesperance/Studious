<?php
require_once __DIR__ . '/../includes/auth-check.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/helpers.php';
requireRole('admin');

// Fetch all books — JS handles live search/filter for instant UX
$books = $pdo->query(
    'SELECT id, title, author, isbn, category, total_copies, available_copies
     FROM books ORDER BY title ASC'
)->fetchAll();

// Distinct categories for the filter dropdown
$categories = $pdo->query(
    'SELECT DISTINCT category FROM books ORDER BY category ASC'
)->fetchAll(PDO::FETCH_COLUMN);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Studious &mdash; Books</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#0f172a] text-slate-300 min-h-screen flex">

<!-- ═══════════════════════════════ SIDEBAR ═══════════════════════════════ -->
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
        <a href="books.php"
           class="flex items-center gap-3 px-3 py-2.5 rounded-lg bg-amber-500/10 text-amber-400 font-medium text-sm">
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

    <!-- Header -->
    <header class="h-16 bg-[#0d1526] border-b border-slate-800 flex items-center justify-between px-6 sticky top-0 z-20">
        <h1 class="text-white font-semibold text-lg">Books</h1>
        <div class="flex items-center gap-3">
            <span class="text-sm text-slate-400"><?= sanitize($_SESSION['name']) ?></span>
            <div class="w-8 h-8 rounded-full bg-amber-500 flex items-center justify-center text-[#0f172a] font-bold text-sm select-none">
                <?= strtoupper(substr($_SESSION['name'], 0, 1)) ?>
            </div>
        </div>
    </header>

    <!-- Content -->
    <main class="flex-1 p-6">

        <!-- Toast notification -->
        <div id="toast"
             class="fixed top-5 right-5 z-50 hidden items-center gap-2 px-4 py-3 rounded-lg text-sm font-medium shadow-lg transition-all">
        </div>

        <!-- Toolbar -->
        <div class="flex flex-col gap-3 mb-5">
            <!-- Row 1: Search + Add -->
            <div class="flex flex-col sm:flex-row gap-3">
                <div class="relative flex-1">
                    <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-500 pointer-events-none"
                         fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    <input id="searchInput" type="text" placeholder="Search by title or author…"
                           class="w-full pl-10 pr-4 py-2.5 rounded-lg bg-[#1e293b] border border-slate-700 text-white
                                  placeholder-slate-500 text-sm focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-transparent transition">
                </div>
                <button onclick="openAddModal()"
                        class="flex items-center gap-2 bg-amber-500 hover:bg-amber-600 active:bg-amber-700 text-[#0f172a]
                               font-semibold rounded-lg px-4 py-2.5 text-sm transition whitespace-nowrap">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                    </svg>
                    Add Book
                </button>
            </div>
            <!-- Row 2: Category + Availability filters -->
            <div class="flex flex-wrap items-center gap-2">
                <span class="text-xs text-slate-500 font-medium">Filter:</span>
                <select id="categoryFilter"
                        class="rounded-lg bg-[#1e293b] border border-slate-700 text-slate-300 text-sm px-3 py-1.5
                               focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-transparent transition">
                    <option value="">All Categories</option>
                    <?php foreach ($categories as $cat): ?>
                    <option value="<?= sanitize($cat) ?>"><?= sanitize($cat) ?></option>
                    <?php endforeach; ?>
                </select>
                <select id="availabilityFilter"
                        class="rounded-lg bg-[#1e293b] border border-slate-700 text-slate-300 text-sm px-3 py-1.5
                               focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-transparent transition">
                    <option value="">All Availability</option>
                    <option value="available">Available</option>
                    <option value="unavailable">Fully Borrowed</option>
                </select>
                <button onclick="clearFilters()"
                        id="clearFiltersBtn"
                        class="hidden text-xs text-amber-400 hover:text-amber-300 transition px-2 py-1.5">
                    Clear filters
                </button>
                <span id="filterCount" class="ml-auto text-xs text-slate-600"></span>
            </div>
        </div>

        <!-- Table -->
        <div class="bg-[#1e293b] rounded-xl overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm" id="booksTable">
                    <thead>
                        <tr class="border-b border-slate-800 text-slate-500 text-xs uppercase tracking-wider">
                            <th class="px-6 py-3 text-left font-medium">Title</th>
                            <th class="px-6 py-3 text-left font-medium">Author</th>
                            <th class="px-6 py-3 text-left font-medium">Category</th>
                            <th class="px-6 py-3 text-center font-medium">Available / Total</th>
                            <th class="px-6 py-3 text-right font-medium">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800" id="booksBody">
                    <?php if (empty($books)): ?>
                        <tr id="emptyRow">
                            <td colspan="5" class="px-6 py-10 text-center text-slate-500">No books found. Add one above.</td>
                        </tr>
                    <?php else: ?>
                    <?php foreach ($books as $book): ?>
                        <tr class="book-row hover:bg-slate-800/50 transition"
                            data-search="<?= strtolower(sanitize($book['title']) . ' ' . sanitize($book['author'])) ?>"
                            data-category="<?= strtolower(sanitize($book['category'])) ?>"
                            data-available="<?= (int)$book['available_copies'] > 0 ? 'available' : 'unavailable' ?>">
                            <td class="px-6 py-3 text-white font-medium"><?= sanitize($book['title']) ?></td>
                            <td class="px-6 py-3 text-slate-300"><?= sanitize($book['author']) ?></td>
                            <td class="px-6 py-3">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-slate-700 text-slate-300">
                                    <?= sanitize($book['category']) ?>
                                </span>
                            </td>
                            <td class="px-6 py-3 text-center">
                                <span class="<?= $book['available_copies'] === 0 ? 'text-red-400' : 'text-green-400' ?> font-semibold">
                                    <?= (int)$book['available_copies'] ?>
                                </span>
                                <span class="text-slate-500"> / <?= (int)$book['total_copies'] ?></span>
                            </td>
                            <td class="px-6 py-3 text-right">
                                <button onclick="openEditModal(<?= htmlspecialchars(json_encode($book), ENT_QUOTES) ?>)"
                                        class="inline-flex items-center gap-1 text-xs text-amber-400 hover:text-amber-300 font-medium transition mr-3">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                    </svg>
                                    Edit
                                </button>
                                <button onclick="deleteBook(<?= (int)$book['id'] ?>, '<?= sanitize($book['title']) ?>')"
                                        class="inline-flex items-center gap-1 text-xs text-red-400 hover:text-red-300 font-medium transition">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                    </svg>
                                    Delete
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

    <!-- Footer -->
    <footer class="px-6 py-4 border-t border-slate-800 text-center text-xs text-slate-600">
        &copy; 2025 Studious Library System. All rights reserved.
    </footer>
</div>

<!-- ══════════════════════════════ MODAL ════════════════════════════════ -->
<!-- Backdrop -->
<div id="modalBackdrop"
     class="fixed inset-0 bg-black/60 z-40 hidden transition-opacity"
     onclick="closeModal()"></div>

<!-- Slide-in panel -->
<div id="bookModal"
     class="fixed inset-y-0 right-0 w-full max-w-md bg-[#0d1526] z-50 flex flex-col shadow-2xl
            translate-x-full transition-transform duration-300 ease-in-out">

    <!-- Modal header -->
    <div class="h-16 flex items-center justify-between px-6 border-b border-slate-800 shrink-0">
        <h2 id="modalTitle" class="text-white font-semibold text-base">Add Book</h2>
        <button onclick="closeModal()"
                class="w-8 h-8 flex items-center justify-center rounded-lg hover:bg-slate-800 text-slate-400 hover:text-white transition">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>
    </div>

    <!-- Modal body -->
    <div class="flex-1 overflow-y-auto px-6 py-5">
        <form id="bookForm" class="space-y-4" onsubmit="submitBookForm(event)">
            <input type="hidden" id="bookId" name="id">
            <input type="hidden" id="bookAction" name="action" value="add">

            <div>
                <label class="block text-sm font-medium text-slate-300 mb-1.5">Title <span class="text-red-400">*</span></label>
                <input type="text" id="bookTitle" name="title" required placeholder="e.g. Clean Code"
                       class="w-full rounded-lg bg-[#1e293b] border border-slate-700 text-white placeholder-slate-500
                              px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-transparent transition">
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-300 mb-1.5">Author <span class="text-red-400">*</span></label>
                <input type="text" id="bookAuthor" name="author" required placeholder="e.g. Robert C. Martin"
                       class="w-full rounded-lg bg-[#1e293b] border border-slate-700 text-white placeholder-slate-500
                              px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-transparent transition">
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-300 mb-1.5">ISBN <span class="text-red-400">*</span></label>
                <input type="text" id="bookIsbn" name="isbn" required placeholder="e.g. 978-0132350884"
                       class="w-full rounded-lg bg-[#1e293b] border border-slate-700 text-white placeholder-slate-500
                              px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-transparent transition">
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-300 mb-1.5">Category <span class="text-red-400">*</span></label>
                <input type="text" id="bookCategory" name="category" required placeholder="e.g. Technology, Fiction…"
                       class="w-full rounded-lg bg-[#1e293b] border border-slate-700 text-white placeholder-slate-500
                              px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-transparent transition">
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-300 mb-1.5">Total Copies <span class="text-red-400">*</span></label>
                <input type="number" id="bookCopies" name="total_copies" required min="1" value="1"
                       class="w-full rounded-lg bg-[#1e293b] border border-slate-700 text-white
                              px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-transparent transition">
            </div>

            <div id="formError" class="hidden rounded-lg bg-red-500/10 border border-red-500/30 px-4 py-3 text-sm text-red-400"></div>
        </form>
    </div>

    <!-- Modal footer -->
    <div class="px-6 py-4 border-t border-slate-800 flex gap-3 shrink-0">
        <button onclick="closeModal()"
                class="flex-1 rounded-lg border border-slate-700 bg-transparent hover:bg-slate-800 text-slate-300
                       py-2.5 text-sm font-medium transition">
            Cancel
        </button>
        <button onclick="submitBookForm(event)"
                id="submitBtn"
                class="flex-1 rounded-lg bg-amber-500 hover:bg-amber-600 active:bg-amber-700 text-[#0f172a]
                       py-2.5 text-sm font-semibold transition">
            Save Book
        </button>
    </div>
</div>

<script>
// ── Filters ─────────────────────────────────────────────────────────────────
function applyFilters() {
    const q     = document.getElementById('searchInput').value.toLowerCase().trim();
    const cat   = document.getElementById('categoryFilter').value.toLowerCase().trim();
    const avail = document.getElementById('availabilityFilter').value.trim();
    const rows  = document.querySelectorAll('.book-row');

    let visible = 0;
    rows.forEach(row => {
        const matchSearch = !q    || row.dataset.search.includes(q);
        const matchCat    = !cat  || row.dataset.category === cat;
        const matchAvail  = !avail || row.dataset.available === avail;
        const show = matchSearch && matchCat && matchAvail;
        row.style.display = show ? '' : 'none';
        if (show) visible++;
    });

    // Empty state
    let empty = document.getElementById('emptyRow');
    if (!empty) {
        // create it if rows exist but all hidden
        const tbody = document.getElementById('booksBody');
        if (visible === 0) {
            empty = document.createElement('tr');
            empty.id = 'dynamicEmpty';
            empty.innerHTML = '<td colspan="5" class="px-6 py-10 text-center text-slate-500">No books match the current filters.</td>';
            tbody.appendChild(empty);
        }
    } else {
        empty.style.display = visible === 0 ? '' : 'none';
    }
    const dynEmpty = document.getElementById('dynamicEmpty');
    if (dynEmpty) dynEmpty.style.display = visible === 0 ? '' : 'none';

    // Count + clear button
    document.getElementById('filterCount').textContent = visible + ' book' + (visible !== 1 ? 's' : '');
    const hasFilters = q || cat || avail;
    document.getElementById('clearFiltersBtn').classList.toggle('hidden', !hasFilters);
}

function clearFilters() {
    document.getElementById('searchInput').value         = '';
    document.getElementById('categoryFilter').value      = '';
    document.getElementById('availabilityFilter').value  = '';
    applyFilters();
}

document.getElementById('searchInput').addEventListener('input', applyFilters);
document.getElementById('categoryFilter').addEventListener('change', applyFilters);
document.getElementById('availabilityFilter').addEventListener('change', applyFilters);
// Init count
applyFilters();

// ── Modal helpers ───────────────────────────────────────────────────────────
function openAddModal() {
    document.getElementById('modalTitle').textContent  = 'Add Book';
    document.getElementById('submitBtn').textContent   = 'Save Book';
    document.getElementById('bookAction').value        = 'add';
    document.getElementById('bookId').value            = '';
    document.getElementById('bookForm').reset();
    document.getElementById('bookCopies').value        = '1';
    hideFormError();
    showModal();
}

function openEditModal(book) {
    document.getElementById('modalTitle').textContent  = 'Edit Book';
    document.getElementById('submitBtn').textContent   = 'Update Book';
    document.getElementById('bookAction').value        = 'edit';
    document.getElementById('bookId').value            = book.id;
    document.getElementById('bookTitle').value         = book.title;
    document.getElementById('bookAuthor').value        = book.author;
    document.getElementById('bookIsbn').value          = book.isbn;
    document.getElementById('bookCategory').value      = book.category;
    document.getElementById('bookCopies').value        = book.total_copies;
    hideFormError();
    showModal();
}

function showModal() {
    document.getElementById('modalBackdrop').classList.remove('hidden');
    requestAnimationFrame(() => {
        document.getElementById('bookModal').classList.remove('translate-x-full');
    });
}

function closeModal() {
    document.getElementById('bookModal').classList.add('translate-x-full');
    setTimeout(() => document.getElementById('modalBackdrop').classList.add('hidden'), 300);
}

function hideFormError() {
    const el = document.getElementById('formError');
    el.classList.add('hidden');
    el.textContent = '';
}

function showFormError(msg) {
    const el = document.getElementById('formError');
    el.textContent = msg;
    el.classList.remove('hidden');
}

// ── Submit (add / edit) ─────────────────────────────────────────────────────
function submitBookForm(e) {
    if (e) e.preventDefault();
    hideFormError();

    const btn = document.getElementById('submitBtn');
    const originalText = btn.textContent;
    btn.disabled = true;
    btn.textContent = 'Saving…';

    const formData = new FormData(document.getElementById('bookForm'));

    fetch('../api/books.php', { method: 'POST', body: formData })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                closeModal();
                showToast(data.message, 'success');
                setTimeout(() => location.reload(), 900);
            } else {
                showFormError(data.error || 'An error occurred.');
                btn.disabled = false;
                btn.textContent = originalText;
            }
        })
        .catch(() => {
            showFormError('Network error. Please try again.');
            btn.disabled = false;
            btn.textContent = originalText;
        });
}

// ── Delete ──────────────────────────────────────────────────────────────────
function deleteBook(id, title) {
    if (!confirm(`Delete "${title}"?\n\nThis cannot be undone.`)) return;

    const fd = new FormData();
    fd.append('action', 'delete');
    fd.append('id', id);

    fetch('../api/books.php', { method: 'POST', body: fd })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                showToast(data.message, 'success');
                setTimeout(() => location.reload(), 900);
            } else {
                showToast(data.error || 'Could not delete book.', 'error');
            }
        })
        .catch(() => showToast('Network error. Please try again.', 'error'));
}

// ── Toast ────────────────────────────────────────────────────────────────────
function showToast(message, type = 'success') {
    const toast = document.getElementById('toast');
    toast.textContent = message;
    toast.className = [
        'fixed top-5 right-5 z-50 flex items-center gap-2 px-4 py-3 rounded-lg text-sm font-medium shadow-lg transition-all',
        type === 'success'
            ? 'bg-green-500/10 border border-green-500/30 text-green-400'
            : 'bg-red-500/10 border border-red-500/30 text-red-400'
    ].join(' ');
    toast.classList.remove('hidden');
    setTimeout(() => toast.classList.add('hidden'), 3000);
}

// Close modal on Escape
document.addEventListener('keydown', e => { if (e.key === 'Escape') closeModal(); });
</script>
</body>
</html>
