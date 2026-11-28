<?php
session_start();
if (!isset($_SESSION['login'])) { header("Location: login.php"); exit; }
require 'koneksi.php';

// Ambil data toko
$q_toko = mysqli_query($koneksi, "SELECT * FROM pengaturan_toko LIMIT 1");
$toko = mysqli_fetch_assoc($q_toko);

$pesan = '';
if (isset($_POST['update_toko'])) {
    $nama_toko = mysqli_real_escape_string($koneksi, $_POST['nama_toko']);
    $alamat_toko = mysqli_real_escape_string($koneksi, $_POST['alamat_toko']);
    $no_telp = mysqli_real_escape_string($koneksi, $_POST['no_telp']);
    $pesan_nota = mysqli_real_escape_string($koneksi, $_POST['pesan_nota']);

    $update = "UPDATE pengaturan_toko SET nama_toko='$nama_toko', alamat_toko='$alamat_toko', no_telp='$no_telp', pesan_nota='$pesan_nota' WHERE id=" . $toko['id'];
    
    if (mysqli_query($koneksi, $update)) {
        $pesan = "Informasi profil toko berhasil diperbarui!";
        $q_toko = mysqli_query($koneksi, "SELECT * FROM pengaturan_toko LIMIT 1");
        $toko = mysqli_fetch_assoc($q_toko);
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pengaturan Profil Toko - Resik Laundry</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style> body { font-family: 'Plus Jakarta Sans', sans-serif; } </style>
</head>
<body class="bg-slate-900 flex h-screen overflow-hidden">
    <?php include 'sidebar.php'; ?>

    <main class="flex-1 flex flex-col overflow-y-auto bg-gradient-to-br from-slate-900 via-slate-900 to-blue-950">
        <header class="bg-slate-950/60 backdrop-blur-md border-b border-slate-800 px-8 py-4 flex justify-between items-center sticky top-0 z-20 shadow-md">
            <div>
                <h2 class="text-xl font-extrabold text-white">Pengaturan Profil & Outlet Toko</h2>
                <p class="text-xs text-slate-400 font-medium">Kelola informasi identitas laundry untuk cetak nota dan struk</p>
            </div>
        </header>

        <div class="p-8 max-w-2xl">
            <div class="bg-slate-800/60 backdrop-blur-xl p-8 rounded-3xl border border-slate-700/80 shadow-2xl">
                <?php if ($pesan): ?>
                    <div class="bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 p-3 rounded-xl mb-4 text-sm font-medium"><?= $pesan; ?></div>
                <?php endif; ?>

                <form action="" method="POST" class="space-y-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-300 mb-1">Nama Toko / Outlet</label>
                        <input type="text" name="nama_toko" minlength="3" value="<?= $toko['nama_toko'] ?? ''; ?>" class="w-full px-4 py-2.5 text-sm bg-slate-900 border border-slate-700 text-white rounded-xl outline-none focus:ring-2 focus:ring-blue-500" required>
                        <p class="text-[10px] text-slate-400 mt-1">Nama resmi yang muncul pada nota cetak.</p>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-300 mb-1">Alamat Lengkap Outlet</label>
                        <textarea name="alamat_toko" minlength="5" rows="3" class="w-full px-4 py-2.5 text-sm bg-slate-900 border border-slate-700 text-white rounded-xl outline-none focus:ring-2 focus:ring-blue-500" required><?= $toko['alamat_toko'] ?? ''; ?></textarea>
                        <p class="text-[10px] text-slate-400 mt-1">Alamat fisik lokasi usaha laundry.</p>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-300 mb-1">Nomor Telepon / WhatsApp Resmi</label>
                        <input type="text" name="no_telp" value="<?= $toko['no_telp'] ?? ''; ?>" class="w-full px-4 py-2.5 text-sm bg-slate-900 border border-slate-700 text-white rounded-xl outline-none focus:ring-2 focus:ring-blue-500" required>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-300 mb-1">Catatan / Pesan di Nota (Footer)</label>
                        <textarea name="pesan_nota" rows="2" class="w-full px-4 py-2.5 text-sm bg-slate-900 border border-slate-700 text-white rounded-xl outline-none focus:ring-2 focus:ring-blue-500" required><?= $toko['pesan_nota'] ?? ''; ?></textarea>
                        <p class="text-[10px] text-slate-400 mt-1">Ucapan terima kasih atau ketentuan pengambilan cucian.</p>
                    </div>

                    <button type="submit" name="update_toko" class="w-full bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-500 hover:to-indigo-500 text-white font-medium text-sm py-3 rounded-xl shadow-lg shadow-blue-600/30 transition">Simpan Profil Toko</button>
                </form>
            </div>
        </div>
    </main>
</body>
</html>