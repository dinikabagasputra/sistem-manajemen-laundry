<?php
session_start();
if (!isset($_SESSION['login'])) { header("Location: login.php"); exit; }
require 'koneksi.php';

if (isset($_POST['simpan_layanan'])) {
    $nama_layanan = mysqli_real_escape_string($koneksi, $_POST['nama_layanan']);
    $jenis_satuan = mysqli_real_escape_string($koneksi, $_POST['jenis_satuan']);
    $harga = (int)$_POST['harga_per_satuan'];

    mysqli_query($koneksi, "INSERT INTO layanan (nama_layanan, jenis_satuan, harga_per_satuan) VALUES ('$nama_layanan', '$jenis_satuan', $harga)");
    header("Location: layanan.php");
    exit;
}

if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($koneksi, "DELETE FROM layanan WHERE id=$id");
    header("Location: layanan.php");
    exit;
}

$result = mysqli_query($koneksi, "SELECT * FROM layanan ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Layanan - Resik Laundry</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style> body { font-family: 'Plus Jakarta Sans', sans-serif; } </style>
</head>
<body class="bg-slate-900 flex h-screen overflow-hidden">
    
    <?php include 'sidebar.php'; ?>

    <main class="flex-1 flex flex-col h-screen overflow-hidden bg-gradient-to-br from-slate-900 via-slate-900 to-blue-950">
        <header class="bg-slate-950/60 backdrop-blur-md border-b border-slate-800 px-8 py-3.5 flex justify-between items-center sticky top-0 z-30 shadow-md shrink-0">
            <div>
                <h2 class="text-lg font-extrabold text-white tracking-tight">Paket Layanan Laundry (Data Master)</h2>
                <p class="text-[11px] text-slate-400 font-medium">Kelola daftar harga dan jenis layanan cuci</p>
            </div>
        </header>

        <div class="p-8 space-y-6 flex-1 overflow-y-auto">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                
                <div class="bg-slate-800/60 backdrop-blur-xl p-6 rounded-3xl border border-slate-700/80 shadow-2xl h-fit">
                    <h3 class="text-base font-extrabold text-white mb-4">Tambah Paket Baru</h3>
                    <form action="" method="POST" class="space-y-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-300 mb-1">Nama Layanan</label>
                            <input type="text" name="nama_layanan" minlength="4" placeholder="Contoh: Cuci Setrika Ekspres" class="w-full px-4 py-2.5 text-sm bg-slate-900/80 border border-slate-700 text-white rounded-2xl outline-none focus:ring-2 focus:ring-blue-500" required>
                            <p class="text-[10px] text-slate-400 mt-1">Minimal 4 karakter menjelaskan jenis paket.</p>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-300 mb-1">Jenis Satuan</label>
                            <select name="jenis_satuan" class="w-full px-4 py-2.5 text-sm bg-slate-900/80 border border-slate-700 text-white rounded-2xl outline-none focus:ring-2 focus:ring-blue-500" required>
                                <option value="Kg">Per Kilogram (Kg)</option>
                                <option value="Satuan">Pcs / Satuan</option>
                                <option value="Meter">Meter (m²)</option>
                            </select>
                            <p class="text-[10px] text-slate-400 mt-1">Pilih satuan hitung tarif layanan.</p>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-300 mb-1">Harga (Rp)</label>
                            <input type="number" name="harga_per_satuan" min="1000" placeholder="7000" class="w-full px-4 py-2.5 text-sm bg-slate-900/80 border border-slate-700 text-white rounded-2xl outline-none focus:ring-2 focus:ring-blue-500" required>
                            <p class="text-[10px] text-slate-400 mt-1">Tarif minimal Rp 1.000 per satuan.</p>
                        </div>
                        <button type="submit" name="simpan_layanan" class="w-full bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-500 hover:to-indigo-500 text-white font-bold text-sm py-3 rounded-2xl shadow-lg shadow-blue-600/30 transition">Simpan Paket</button>
                    </form>
                </div>

                <div class="lg:col-span-2 bg-slate-800/60 backdrop-blur-xl p-6 rounded-3xl border border-slate-700/80 shadow-2xl">
                    <h3 class="text-base font-extrabold text-white mb-4">Daftar Paket Layanan</h3>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="border-b border-slate-700 text-slate-400 text-[11px] uppercase tracking-wider">
                                    <th class="py-3 px-4 font-bold">Nama Paket</th>
                                    <th class="py-3 px-4 font-bold">Satuan</th>
                                    <th class="py-3 px-4 font-bold">Tarif Harga</th>
                                    <th class="py-3 px-4 font-bold text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-700/50 text-sm text-slate-300">
                                <?php if (mysqli_num_rows($result) > 0): ?>
                                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                                    <tr class="hover:bg-slate-700/30 transition">
                                        <td class="py-4 px-4 font-bold text-white"><?= $row['nama_layanan']; ?></td>
                                        <td class="py-4 px-4">
                                            <span class="px-3 py-1 text-xs font-semibold rounded-full bg-slate-700 text-slate-300 border border-slate-600">
                                                <?= $row['jenis_satuan']; ?>
                                            </span>
                                        </td>
                                        <td class="py-4 px-4 font-extrabold text-blue-400">Rp <?= number_format($row['harga_per_satuan'], 0, ',', '.'); ?></td>
                                        <td class="py-4 px-4 text-center space-x-2">
                                            <a href="edit_layanan.php?id=<?= $row['id']; ?>" class="text-blue-400 font-bold hover:underline text-xs bg-blue-500/10 border border-blue-500/20 px-3 py-1.5 rounded-xl transition inline-block">Edit</a>
                                            <a href="layanan.php?hapus=<?= $row['id']; ?>" onclick="return confirm('Yakin ingin menghapus layanan ini?')" class="text-rose-400 font-bold hover:underline text-xs bg-rose-500/10 border border-rose-500/20 px-3 py-1.5 rounded-xl transition inline-block">Hapus</a>
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="4" class="py-8 text-center text-slate-400 text-sm">Belum ada data layanan / paket laundry.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>
    </main>
</body>
</html>