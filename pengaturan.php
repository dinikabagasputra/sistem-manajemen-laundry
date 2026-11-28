<?php
session_start();
if (!isset($_SESSION['login'])) { header("Location: login.php"); exit; }
require 'koneksi.php';

$user_id_aktif = $_SESSION['user_id'] ?? 0;
$username_aktif = $_SESSION['username'] ?? '';

$q_admin = mysqli_query($koneksi, "SELECT * FROM users WHERE id = '$user_id_aktif' OR username = '$username_aktif' LIMIT 1");
$admin = mysqli_fetch_assoc($q_admin);

if (!$admin) {
    session_destroy();
    header("Location: login.php");
    exit;
}

$pesan = '';
$error = '';

if (isset($_POST['update_profil'])) {
    $nama_lengkap = mysqli_real_escape_string($koneksi, $_POST['nama_lengkap']);
    $password_baru = $_POST['password_baru'];
    
    $nama_foto = $admin['foto'];
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] === 0) {
        $ext = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
        $nama_foto = 'admin_' . time() . '.' . $ext;
        move_uploaded_file($_FILES['foto']['tmp_name'], 'uploads/' . $nama_foto);
    }

    if (!empty($password_baru)) {
        $update = "UPDATE users SET nama_lengkap='$nama_lengkap', password='$password_baru', foto='$nama_foto' WHERE id=" . $admin['id'];
    } else {
        $update = "UPDATE users SET nama_lengkap='$nama_lengkap', foto='$nama_foto' WHERE id=" . $admin['id'];
    }

    if (mysqli_query($koneksi, $update)) {
        $_SESSION['nama'] = $nama_lengkap;
        $pesan = "Pengaturan profil berhasil diperbarui!";
        $q_admin = mysqli_query($koneksi, "SELECT * FROM users WHERE id=" . $admin['id']);
        $admin = mysqli_fetch_assoc($q_admin);
    } else {
        $error = "Gagal memperbarui profil!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pengaturan Akun - Resik Laundry</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style> body { font-family: 'Plus Jakarta Sans', sans-serif; } </style>
</head>
<body class="bg-slate-900 flex h-screen overflow-hidden">
    <?php include 'sidebar.php'; ?>

    <main class="flex-1 flex flex-col overflow-y-auto bg-gradient-to-br from-slate-900 via-slate-900 to-blue-950">
        <header class="bg-slate-950/60 backdrop-blur-md border-b border-slate-800 px-8 py-4 flex justify-between items-center sticky top-0 z-20 shadow-md">
            <h2 class="text-xl font-bold text-white">Pengaturan Akun Admin</h2>
        </header>

        <div class="p-8 max-w-2xl">
            <div class="bg-slate-800/60 backdrop-blur-xl p-8 rounded-3xl border border-slate-700/80 shadow-2xl">
                <?php if ($pesan): ?>
                    <div class="bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 p-3 rounded-xl mb-4 text-sm font-medium"><?= $pesan; ?></div>
                <?php endif; ?>
                <?php if ($error): ?>
                    <div class="bg-rose-500/10 border border-rose-500/20 text-rose-400 p-3 rounded-xl mb-4 text-sm font-medium"><?= $error; ?></div>
                <?php endif; ?>

                <form action="" method="POST" enctype="multipart/form-data" class="space-y-5">
                    <div class="flex items-center gap-4 pb-4 border-b border-slate-700/60">
                        <div class="w-20 h-20 rounded-full bg-slate-900 overflow-hidden border-2 border-blue-500 flex items-center justify-center shadow-inner">
                            <?php if (!empty($admin['foto']) && file_exists('uploads/' . $admin['foto'])): ?>
                                <img src="uploads/<?= $admin['foto']; ?>" alt="Foto Profil" class="w-full h-full object-cover">
                            <?php else: ?>
                                <span class="text-2xl">👤</span>
                            <?php endif; ?>
                        </div>
                        <div>
                            <h3 class="font-bold text-white text-lg"><?= $admin['nama_lengkap']; ?></h3>
                            <p class="text-xs text-slate-400">Username: @<?= $admin['username']; ?></p>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-300 mb-1">Nama Lengkap</label>
                        <input type="text" name="nama_lengkap" minlength="3" value="<?= $admin['nama_lengkap']; ?>" class="w-full px-4 py-2.5 text-sm bg-slate-900/80 border border-slate-700 text-white rounded-xl outline-none focus:ring-2 focus:ring-blue-500" required>
                        <p class="text-[10px] text-slate-400 mt-1">Minimal 3 karakter untuk nama lengkap admin.</p>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-300 mb-1">Ganti Password Baru (Teks Biasa)</label>
                        <input type="text" name="password_baru" minlength="5" placeholder="Kosongkan jika tidak ingin mengubah password" class="w-full px-4 py-2.5 text-sm bg-slate-900/80 border border-slate-700 text-white rounded-xl outline-none focus:ring-2 focus:ring-blue-500">
                        <p class="text-[10px] text-slate-400 mt-1">Minimal 5 karakter jika ingin memperbarui sandi.</p>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-300 mb-1">Upload Foto Profil</label>
                        <input type="file" name="foto" class="w-full text-sm text-slate-400 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-blue-600/20 file:text-blue-400 hover:file:bg-blue-600/30">
                        <p class="text-[10px] text-slate-400 mt-1">Format foto yang disarankan: JPG, JPEG, atau PNG.</p>
                    </div>

                    <button type="submit" name="update_profil" class="w-full bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-500 hover:to-indigo-500 text-white font-medium text-sm py-3 rounded-xl shadow-lg shadow-blue-600/30 transition">Simpan Perubahan</button>
                </form>
            </div>
        </div>
    </main>
</body>
</html>