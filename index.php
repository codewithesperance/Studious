<?php
session_start();
// Redirect already-logged-in users
if (isset($_SESSION['user_id'])) {
    $target = $_SESSION['role'] === 'admin' ? 'admin/dashboard.php' : 'member/dashboard.php';
    header('Location: ' . $target);
    exit;
}

$error = $_SESSION['login_error'] ?? '';
unset($_SESSION['login_error']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Studious &mdash; Sign In</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        navy:  { DEFAULT: '#0f172a', 50: '#f8fafc', 100: '#1e293b', 200: '#162032', 300: '#0d1526' },
                        amber: { DEFAULT: '#f59e0b', hover: '#d97706' }
                    }
                }
            }
        }
    </script>
</head>
<body class="min-h-screen bg-[#0f172a] flex items-center justify-center px-4">

    <div class="w-full max-w-md">

        <!-- Logo / Heading -->
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-14 h-14 rounded-full bg-amber-500 mb-4 shadow-lg">
                <!-- Book icon -->
                <svg class="w-7 h-7 text-[#0f172a]" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M4 4a2 2 0 0 1 2-2h8l6 6v12a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V4zm2 0v16h12V9h-5a1 1 0 0 1-1-1V4H6zm7 0v3h3l-3-3z"/>
                </svg>
            </div>
            <h1 class="text-3xl font-bold text-white tracking-tight">Studious</h1>
            <p class="text-slate-400 mt-1 text-sm">Library Management System</p>
        </div>

        <!-- Card -->
        <div class="bg-[#1e293b] rounded-2xl shadow-2xl p-8">

            <?php if ($error): ?>
            <div class="mb-5 flex items-center gap-2 rounded-lg bg-red-500/10 border border-red-500/30 px-4 py-3 text-sm text-red-400">
                <svg class="w-4 h-4 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm-.75-11a.75.75 0 011.5 0v4a.75.75 0 01-1.5 0V7zm.75 7a1 1 0 110-2 1 1 0 010 2z" clip-rule="evenodd"/>
                </svg>
                <?= htmlspecialchars($error) ?>
            </div>
            <?php endif; ?>

            <form method="POST" action="api/auth.php" id="loginForm">

                <!-- Email -->
                <div class="mb-5">
                    <label for="email" class="block text-sm font-medium text-slate-300 mb-1.5">Email address</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        required
                        autocomplete="email"
                        placeholder="you@example.com"
                        class="w-full rounded-lg bg-[#0f172a] border border-slate-700 text-white placeholder-slate-500
                               px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-transparent
                               transition"
                    >
                </div>

                <!-- Password -->
                <div class="mb-6">
                    <label for="password" class="block text-sm font-medium text-slate-300 mb-1.5">Password</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        required
                        autocomplete="current-password"
                        placeholder="••••••••"
                        class="w-full rounded-lg bg-[#0f172a] border border-slate-700 text-white placeholder-slate-500
                               px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-transparent
                               transition"
                    >
                </div>

                <!-- Sign In -->
                <button
                    type="submit"
                    class="w-full bg-amber-500 hover:bg-amber-600 active:bg-amber-700 text-[#0f172a] font-semibold
                           rounded-lg py-2.5 text-sm transition focus:outline-none focus:ring-2 focus:ring-amber-400
                           focus:ring-offset-2 focus:ring-offset-[#1e293b]"
                >
                    Sign In
                </button>
            </form>

            <!-- Divider -->
            <div class="flex items-center gap-3 my-6">
                <hr class="flex-1 border-slate-700">
                <span class="text-xs text-slate-500 whitespace-nowrap">or try a demo account</span>
                <hr class="flex-1 border-slate-700">
            </div>

            <!-- Demo buttons -->
            <div class="grid grid-cols-2 gap-3">
                <button
                    type="button"
                    onclick="fillDemo('admin@studious.com','admin123')"
                    class="flex items-center justify-center gap-2 rounded-lg border border-slate-700 bg-[#0f172a]
                           hover:border-amber-500/60 hover:bg-[#162032] text-slate-300 hover:text-amber-400
                           py-2.5 text-sm font-medium transition focus:outline-none focus:ring-2 focus:ring-amber-500"
                >
                    <!-- Shield icon -->
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                    </svg>
                    Admin Demo
                </button>

                <button
                    type="button"
                    onclick="fillDemo('member@studious.com','member123')"
                    class="flex items-center justify-center gap-2 rounded-lg border border-slate-700 bg-[#0f172a]
                           hover:border-amber-500/60 hover:bg-[#162032] text-slate-300 hover:text-amber-400
                           py-2.5 text-sm font-medium transition focus:outline-none focus:ring-2 focus:ring-amber-500"
                >
                    <!-- User icon -->
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                    Member Demo
                </button>
            </div>

        </div>

        <p class="text-center text-slate-600 text-xs mt-6">&copy; <?= date('Y') ?> Studious</p>
    </div>

    <script>
        function fillDemo(email, password) {
            document.getElementById('email').value    = email;
            document.getElementById('password').value = password;
            document.getElementById('email').focus();
        }
    </script>
</body>
</html>
