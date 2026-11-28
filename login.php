<?php
session_start();
require 'koneksi.php';

if (isset($_SESSION['login'])) {
    header("Location: index.php");
    exit;
}

$error = '';

if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = $_POST['password'];

    if (empty($username) || empty($password)) {
        $error = "Username dan Password wajib diisi!";
    } else {
        $query = "SELECT * FROM users WHERE username = '$username'";
        $result = mysqli_query($koneksi, $query);

        if (mysqli_num_rows($result) === 1) {
            $row = mysqli_fetch_assoc($result);
            if ($password === $row['password']) {
                $_SESSION['login'] = true;
                $_SESSION['user_id'] = $row['id'];
                $_SESSION['nama'] = $row['nama_lengkap'];
                $_SESSION['username'] = $row['username'];
                header("Location: index.php");
                exit;
            }
        }
        $error = "Username atau Password salah!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Resik Laundry</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style> body { font-family: 'Plus Jakarta Sans', sans-serif; } </style>
</head>
<body class="bg-gradient-to-br from-slate-950 via-slate-900 to-blue-950 min-h-screen flex items-center justify-center p-6 relative overflow-hidden">

    <!-- Efek Cahaya Latar Belakang (Ambient Glow) -->
    <div class="absolute -top-32 -left-32 w-96 h-96 bg-blue-600/20 rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute -bottom-32 -right-32 w-96 h-96 bg-cyan-600/20 rounded-full blur-3xl pointer-events-none"></div>

    <!-- Kotak Card Login Modern -->
    <div class="relative w-full max-w-md bg-white/95 backdrop-blur-xl p-8 rounded-3xl shadow-2xl border border-white/20">
        
        <!-- Header Brand -->
        <div class="text-center mb-8">
            <div class="w-16 h-16 rounded-2xl bg-slate-900 overflow-hidden border border-slate-700/80 flex items-center justify-center shadow-xl mx-auto mb-3">
    <img src="resiklaundry.png" alt="Logo" class="w-full h-full object-cover">
</div>
            <h1 class="text-2xl font-extrabold text-slate-800 tracking-tight">Resik Laundry</h1>
            <p class="text-xs text-slate-400 font-medium mt-1">Sistem Informasi Manajemen Operasional</p>
        </div>

        <!-- Notifikasi Error -->
        <?php if (!empty($error)): ?>
            <div class="bg-rose-50 border border-rose-200 text-rose-600 px-4 py-3 rounded-2xl mb-5 text-xs font-bold flex items-center gap-2 shadow-sm">
                <span>⚠️</span> <?= $error; ?>
            </div>
        <?php endif; ?>

        <!-- Form Login -->
        <form action="" method="POST" class="space-y-4">
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1.5 uppercase tracking-wider">Username</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-slate-400 text-sm">👤</span>
                    <input type="text" name="username" placeholder="Masukkan username admin" class="w-full pl-11 pr-4 py-3 text-sm bg-slate-50 border border-slate-200 rounded-2xl outline-none focus:ring-2 focus:ring-blue-500 focus:bg-white transition" required>
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1.5 uppercase tracking-wider">Password</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-slate-400 text-sm">🔒</span>
                    <input type="password" name="password" placeholder="••••••••" class="w-full pl-11 pr-4 py-3 text-sm bg-slate-50 border border-slate-200 rounded-2xl outline-none focus:ring-2 focus:ring-blue-500 focus:bg-white transition" required>
                </div>
            </div>

            <button type="submit" name="login" class="w-full mt-2 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-500 hover:to-blue-600 text-white font-bold py-3.5 rounded-2xl shadow-lg shadow-blue-600/30 transition duration-200 text-sm active:scale-[0.98]">
                Masuk ke Sistem 🚀
            </button>
        </form>

        <!-- Footer Informasi Kecil -->
        <div class="text-center mt-8 pt-5 border-t border-slate-100">
            <p class="text-[11px] text-slate-400 font-medium">
                © 2026 Resik Laundry • Ujian Tengah Semester
            </p>
        </div>
    </div>
</body>
</html>