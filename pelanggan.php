<?php
session_start();
if (!isset($_SESSION['login'])) { header("Location: login.php"); exit; }
require 'koneksi.php';

if (isset($_POST['simpan'])) {
    $id = $_POST['id'];
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $no_hp = mysqli_real_escape_string($koneksi, $_POST['no_hp']);
    $alamat = mysqli_real_escape_string($koneksi, $_POST['alamat']);

    if (empty($id)) {
        mysqli_query($koneksi, "INSERT INTO pelanggan (nama, no_hp, alamat) VALUES ('$nama', '$no_hp', '$alamat')");
    } else {
        mysqli_query($koneksi, "UPDATE pelanggan SET nama='$nama', no_hp='$no_hp', alamat='$alamat' WHERE id=$id");
    }
    header("Location: pelanggan.php");
    exit;
}

if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($koneksi, "DELETE FROM pelanggan WHERE id=$id");
    header("Location: pelanggan.php");
    exit;
}

$edit = ['id' => '', 'nama' => '', 'no_hp' => '', 'alamat' => ''];
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $res = mysqli_query($koneksi, "SELECT * FROM pelanggan WHERE id=$id");
    $edit = mysqli_fetch_assoc($res);
}

$keyword = $_GET['cari'] ?? '';
$query = "SELECT * FROM pelanggan WHERE nama LIKE '%$keyword%' OR no_hp LIKE '%$keyword%' ORDER BY id DESC";
$result = mysqli_query($koneksi, $query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Pelanggan - Resik Laundry</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style> body { font-family: 'Plus Jakarta Sans', sans-serif; } </style>
</head>
<!-- Latar belakang diubah menjadi slate-900 agar mewah, elegan, dan kontras dengan sidebar -->
<body class="bg-slate-900 flex h-screen overflow-hidden">

    <!-- Sidebar Navigasi -->
    <?php include 'sidebar.php'; ?>

    <!-- Content Utama -->
    <main class="flex-1 flex flex-col overflow-y-auto bg-gradient-to-br from-slate-900 via-slate-900 to-blue-950">
        <!-- Header dengan efek kaca gelap -->
        <header class="bg-slate-950/60 backdrop-blur-md border-b border-slate-800 px-8 py-4 flex justify-between items-center sticky top-0 z-20 shadow-md">
            <div>
                <h2 class="text-xl font-extrabold text-white tracking-tight">Manajemen Pelanggan</h2>
                <p class="text-xs text-slate-400 font-medium">Kelola data informasi pelanggan setia Resik Laundry</p>
            </div>
        </header>

        <div class="p-8 grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Form Card dengan gaya Glassmorphism modern -->
            <div class="bg-slate-800/60 backdrop-blur-xl p-6 rounded-3xl border border-slate-700/80 shadow-2xl h-fit">
                <div class="flex items-center gap-2.5 mb-5 pb-3 border-b border-slate-700/60">
                    <div class="w-8 h-8 rounded-xl bg-blue-500/20 text-blue-400 flex items-center justify-center font-bold text-sm">👥</div>
                    <h3 class="text-base font-extrabold text-white"><?= $edit['id'] ? 'Edit Pelanggan' : 'Tambah Pelanggan Baru'; ?></h3>
                </div>
                
                <form action="" method="POST" class="space-y-4">
                    <input type="hidden" name="id" value="<?= $edit['id']; ?>">
                    
                    <div>
                        <label class="block text-xs font-bold text-slate-300 mb-1 uppercase tracking-wider">Nama Lengkap</label>
                        <input type="text" name="nama" minlength="3" value="<?= $edit['nama']; ?>" placeholder="Contoh: Budi Santoso" class="w-full px-4 py-2.5 text-sm bg-slate-900/80 border border-slate-700 text-white rounded-2xl focus:ring-2 focus:ring-blue-500 outline-none transition" required>
                        <p class="text-[10px] text-slate-400 mt-1 font-medium">Minimal 3 karakter, berupa huruf dan spasi.</p>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-300 mb-1 uppercase tracking-wider">No. WhatsApp / HP</label>
                        <input type="tel" name="no_hp" pattern="[0-9]{10,13}" value="<?= $edit['no_hp']; ?>" placeholder="Contoh: 081234567890" class="w-full px-4 py-2.5 text-sm bg-slate-900/80 border border-slate-700 text-white rounded-2xl focus:ring-2 focus:ring-blue-500 outline-none transition" required>
                        <p class="text-[10px] text-slate-400 mt-1 font-medium">Nomor HP harus valid (10-13 digit angka).</p>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-300 mb-1 uppercase tracking-wider">Alamat</label>
                        <textarea name="alamat" minlength="10" rows="3" placeholder="Contoh: Jl. Melati No. 12, RT 01/02, Surakarta" class="w-full px-4 py-2.5 text-sm bg-slate-900/80 border border-slate-700 text-white rounded-2xl focus:ring-2 focus:ring-blue-500 outline-none transition" required><?= $edit['alamat']; ?></textarea>
                        <p class="text-[10px] text-slate-400 mt-1 font-medium">Alamat harus jelas, minimal 10 karakter.</p>
                    </div>

                    <button type="submit" name="simpan" class="w-full bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-500 hover:to-indigo-500 text-white font-bold text-sm py-3 rounded-2xl shadow-lg shadow-blue-600/30 transition">Simpan Data</button>
                    
                    <?php if($edit['id']): ?>
                        <a href="pelanggan.php" class="block text-center text-xs text-slate-400 mt-2 hover:underline font-semibold">Batal Edit</a>
                    <?php endif; ?>
                </form>
            </div>

            <!-- Table Card dengan tema gelap elegan -->
            <div class="lg:col-span-2 bg-slate-800/60 backdrop-blur-xl p-6 rounded-3xl border border-slate-700/80 shadow-2xl">
                <form action="" method="GET" class="mb-6 flex gap-3">
                    <input type="text" name="cari" value="<?= $keyword; ?>" placeholder="Cari nama atau no HP..." class="px-4 py-2.5 text-sm bg-slate-900/80 border border-slate-700 text-white rounded-2xl flex-1 outline-none focus:ring-2 focus:ring-blue-500">
                    <button type="submit" class="bg-blue-600 hover:bg-blue-500 text-white text-sm font-bold px-6 py-2.5 rounded-2xl transition shadow-md">Cari</button>
                </form>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-slate-700 text-slate-400 text-[11px] uppercase tracking-wider">
                                <th class="py-3 px-4 font-extrabold">Nama</th>
                                <th class="py-3 px-4 font-extrabold">No. HP</th>
                                <th class="py-3 px-4 font-extrabold">Alamat</th>
                                <th class="py-3 px-4 font-extrabold text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-700/50 text-sm text-slate-300">
                            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                            <tr class="hover:bg-slate-700/30 transition">
                                <td class="py-4 px-4 font-extrabold text-white"><?= $row['nama']; ?></td>
                                <td class="py-4 px-4 font-medium"><?= $row['no_hp']; ?></td>
                                <td class="py-4 px-4 text-xs font-medium text-slate-400"><?= $row['alamat']; ?></td>
                                <td class="py-4 px-4 text-center space-x-2">
                                    <a href="pelanggan.php?edit=<?= $row['id']; ?>" class="inline-block bg-blue-500/10 hover:bg-blue-500/20 text-blue-400 font-bold px-3 py-1.5 rounded-xl text-xs transition border border-blue-500/20">Edit</a>
                                    <a href="pelanggan.php?hapus=<?= $row['id']; ?>" onclick="return confirm('Hapus data pelanggan ini?')" class="inline-block bg-rose-500/10 hover:bg-rose-500/20 text-rose-400 font-bold px-3 py-1.5 rounded-xl text-xs transition border border-rose-500/20">Hapus</a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>
</body>
</html>