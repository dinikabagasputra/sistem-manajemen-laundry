<?php
session_start();
if (!isset($_SESSION['login'])) { header("Location: login.php"); exit; }
require 'koneksi.php';

// Proses Tambah Pengeluaran (Menggunakan kolom 'jumlah_biaya')
if (isset($_POST['simpan_pengeluaran'])) {
    $tgl = $_POST['tanggal'];
    $keterangan = mysqli_real_escape_string($koneksi, $_POST['keterangan']);
    $jumlah = (int)$_POST['jumlah'];

    mysqli_query($koneksi, "INSERT INTO pengeluaran (tanggal, keterangan, jumlah_biaya) VALUES ('$tgl', '$keterangan', $jumlah)");
    header("Location: pengeluaran.php");
    exit;
}

// Proses Hapus Pengeluaran
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($koneksi, "DELETE FROM pengeluaran WHERE id=$id");
    header("Location: pengeluaran.php");
    exit;
}

$result = mysqli_query($koneksi, "SELECT * FROM pengeluaran ORDER BY tanggal DESC, id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Pengeluaran - Resik Laundry</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style> body { font-family: 'Plus Jakarta Sans', sans-serif; } </style>
</head>
<body class="bg-slate-900 flex h-screen overflow-hidden">
    <?php include 'sidebar.php'; ?>

    <main class="flex-1 flex flex-col overflow-y-auto bg-gradient-to-br from-slate-900 via-slate-900 to-blue-950">
        <header class="bg-slate-950/60 backdrop-blur-md border-b border-slate-800 px-8 py-4 flex justify-between items-center sticky top-0 z-20 shadow-md">
            <div>
                <h2 class="text-xl font-extrabold text-white">Data Pengeluaran Operasional</h2>
                <p class="text-xs text-slate-400 font-medium">Catat dan pantau seluruh pengeluaran biaya laundry</p>
            </div>
        </header>

        <div class="p-8 grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Form Tambah Pengeluaran -->
            <div class="bg-slate-800/60 backdrop-blur-xl p-6 rounded-3xl border border-slate-700/80 shadow-2xl h-fit">
                <h3 class="text-base font-extrabold text-white mb-4">Tambah Pengeluaran</h3>
                <form action="" method="POST" class="space-y-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-300 mb-1">Tanggal</label>
                        <input type="date" name="tanggal" value="<?= date('Y-m-d'); ?>" class="w-full px-4 py-2.5 text-sm bg-slate-900 border border-slate-700 text-white rounded-2xl outline-none focus:ring-2 focus:ring-blue-500" required>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-300 mb-1">Keterangan Pengeluaran</label>
                        <textarea name="keterangan" minlength="5" rows="3" placeholder="Contoh: Beli sabun deterjen & pewangi 5L" class="w-full px-4 py-2.5 text-sm bg-slate-900 border border-slate-700 text-white rounded-2xl outline-none focus:ring-2 focus:ring-blue-500" required></textarea>
                        <p class="text-[10px] text-slate-400 mt-1">Minimal 5 karakter keterangan pengeluaran.</p>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-300 mb-1">Jumlah Biaya (Rp)</label>
                        <input type="number" name="jumlah" min="500" placeholder="50000" class="w-full px-4 py-2.5 text-sm bg-slate-900 border border-slate-700 text-white rounded-2xl outline-none focus:ring-2 focus:ring-blue-500" required>
                        <p class="text-[10px] text-slate-400 mt-1">Minimal nominal Rp 500.</p>
                    </div>
                    <button type="submit" name="simpan_pengeluaran" class="w-full bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-500 hover:to-indigo-500 text-white font-bold text-sm py-3 rounded-2xl shadow-lg shadow-blue-600/30 transition">Simpan Pengeluaran</button>
                </form>
            </div>

            <!-- Tabel Daftar Pengeluaran -->
            <div class="lg:col-span-2 bg-slate-800/60 backdrop-blur-xl p-6 rounded-3xl border border-slate-700/80 shadow-2xl">
                <h3 class="text-base font-extrabold text-white mb-4">Riwayat Pengeluaran</h3>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-slate-700 text-slate-400 text-[11px] uppercase tracking-wider">
                                <th class="py-3 px-4 font-bold">Tanggal</th>
                                <th class="py-3 px-4 font-bold">Keterangan</th>
                                <th class="py-3 px-4 font-bold">Jumlah</th>
                                <th class="py-3 px-4 font-bold text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-700/50 text-sm text-slate-300">
                            <?php if (mysqli_num_rows($result) > 0): ?>
                                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                                <tr class="hover:bg-slate-700/30 transition">
                                    <td class="py-4 px-4 font-medium text-slate-300"><?= $row['tanggal']; ?></td>
                                    <td class="py-4 px-4 font-bold text-white"><?= $row['keterangan']; ?></td>
                                    <td class="py-4 px-4 font-extrabold text-rose-400">Rp <?= number_format($row['jumlah_biaya'], 0, ',', '.'); ?></td>
                                    <td class="py-4 px-4 text-center">
                                        <a href="pengeluaran.php?hapus=<?= $row['id']; ?>" onclick="return confirm('Yakin ingin menghapus data pengeluaran ini?')" class="inline-block bg-rose-500/10 hover:bg-rose-500/20 text-rose-400 font-bold px-3 py-1.5 rounded-xl text-xs transition border border-rose-500/20">Hapus</a>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="4" class="py-8 text-center text-slate-400 text-sm">Belum ada data pengeluaran yang tercatat.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>
</body>
</html>