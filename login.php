<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/auth.php';

if (!empty($_SESSION['user_id'])) {
    header('Location: ' . BASE_URL . '/index.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ? LIMIT 1");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['user_id']    = $user['id'];
        $_SESSION['username']   = $user['username'];
        $_SESSION['full_name']  = $user['full_name'];
        $_SESSION['role']       = $user['role'];
        $_SESSION['teacher_id'] = $user['teacher_id'];
        $_SESSION['class_id']   = $user['class_id'];

        logActivity($pdo, 'Masuk ke sistem');
        header('Location: ' . BASE_URL . '/index.php');
        exit;
    } else {
        $error = 'Username atau kata sandi salah.';
    }
}

$settings = getSettings($pdo);
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk — SIJIAN</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-900 min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-md bg-white rounded-2xl shadow-xl overflow-hidden">
        <div class="bg-gradient-to-r from-slate-900 to-teal-900 px-8 py-7 text-white">
            <div class="flex items-center justify-between">
                <h1 class="text-2xl font-extrabold tracking-tight">SIJIAN</h1>
                <span class="text-xs px-2.5 py-1 rounded-full bg-white/10 text-teal-200 font-medium">Portal Ujian</span>
            </div>
            <p class="text-sm text-slate-300 mt-1"><?= e($settings['school_name']) ?></p>
        </div>

        <form method="post" class="p-8 space-y-5">
            <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">

            <?php if ($error): ?>
                <div class="p-3.5 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-sm font-medium">
                    <?= e($error) ?>
                </div>
            <?php endif; ?>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Username</label>
                <input type="text" name="username" required autofocus
                       placeholder="Masukkan username Anda"
                       class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:ring-2 focus:ring-teal-500 focus:border-teal-500 outline-none text-sm">
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Kata Sandi</label>
                <input type="password" name="password" required
                       placeholder="••••••••"
                       class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:ring-2 focus:ring-teal-500 focus:border-teal-500 outline-none text-sm">
            </div>

            <button type="submit" class="w-full py-2.5 px-4 bg-teal-600 hover:bg-teal-700 text-white font-semibold rounded-xl shadow-sm transition text-sm">
                Masuk Ruang Kerja
            </button>

            <div class="pt-4 border-t border-slate-100 text-xs text-slate-500 space-y-1">
                <p class="font-semibold text-slate-600">Akun Bawaan (Sandi: <code class="bg-slate-100 px-1.5 py-0.5 rounded">password</code>):</p>
                <p>• Admin: <code class="bg-slate-100 px-1.5 py-0.5 rounded">admin</code>  |  Panitia: <code class="bg-slate-100 px-1.5 py-0.5 rounded">panitia</code></p>
            </div>
        </form>
    </div>
</body>
</html>