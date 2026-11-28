<?php
session_start();
if (!isset($_SESSION['login'])) { header("Location: login.php"); exit; }
require 'koneksi.php';

$tgl_mulai = $_GET['tgl_mulai'] ?? '';
$tgl_selesai = $_GET['tgl_selesai'] ?? '';

$where_trx = "WHERE status = 'Diambil'";
$where_keluar = "WHERE 1=1";

if (!empty($tgl_mulai) && !empty($tgl_selesai)) {
    $where_trx .= " AND tanggal_masuk BETWEEN '$tgl_mulai' AND '$tgl_selesai'";
    $where_keluar .= " AND tanggal BETWEEN '$tgl_mulai' AND '$tgl_selesai'";
}

// 1. Total Pemasukan
$q_total = mysqli_query($koneksi, "SELECT SUM(total_harga) as total FROM transaksi $where_trx");
$total_pemasukan = mysqli_fetch_assoc($q_total)['total'] ?? 0;

// 2. Total Pengeluaran (Disesuaikan dengan kolom 'jumlah_biaya')
$q_keluar = mysqli_query($koneksi, "SELECT SUM(jumlah_biaya) as total FROM pengeluaran $where_keluar");
$total_pengeluaran = mysqli_fetch_assoc($q_keluar)['total'] ?? 0;

// 3. Laba Bersih
$laba_bersih = $total_pemasukan - $total_pengeluaran;

// Ambil data transaksi untuk tabel
$q_laporan = "SELECT transaksi.*, pelanggan.nama as nama_pelanggan, layanan.nama_layanan, layanan.jenis_satuan 
              FROM transaksi 
              JOIN pelanggan ON transaksi.pelanggan_id = pelanggan.id 
              JOIN layanan ON transaksi.layanan_id = layanan.id 
              $where_trx 
              ORDER BY transaksi.id DESC";
$result = mysqli_query($koneksi, $q_laporan);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Keuangan & Laba Bersih - Resik Laundry</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style> body { font-family: 'Plus Jakarta Sans', sans-serif; } </style>
</head>
<body class="bg-slate-900 flex h-screen overflow-hidden">
    <?php include 'sidebar.php'; ?>

    <main class="flex-1 flex flex-col overflow-y-auto bg-gradient-to-br from-slate-900 via-slate-900 to-blue-950">
        <header class="bg-slate-950/60 backdrop-blur-md border-b border-slate-800 px-8 py-4 flex justify-between items-center sticky top-0 z-20 shadow-md">
            <div>
                <h2 class="text-xl font-extrabold text-white">Laporan Keuangan & Laba Bersih</h2>
                <p class="text-xs text-slate-400 font-medium">Rekapitulasi pemasukan, pengeluaran, dan laba bersih operasional</p>
            </div>
        </header>

        <div class="p-8 space-y-6">
            <!-- Grid 3 Kartu Keuangan (Pemasukan, Pengeluaran, Laba Bersih) -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                <div class="bg-slate-800/60 backdrop-blur-xl p-6 rounded-3xl border border-slate-700/80 shadow-lg flex items-center gap-4">
                    <div class="w-14 h-14 rounded-2xl bg-emerald-500/10 text-emerald-400 flex items-center justify-center text-2xl font-bold border border-emerald-500/20 shrink-0">
                        📈
                    </div>
                    <div>
                        <p class="text-[11px] font-bold text-slate-400 uppercase tracking-widest">Total Pemasukan</p>
                        <h4 class="text-xl font-extrabold text-white mt-1">Rp <?= number_format($total_pemasukan, 0, ',', '.'); ?></h4>
                    </div>
                </div>

                <div class="bg-slate-800/60 backdrop-blur-xl p-6 rounded-3xl border border-slate-700/80 shadow-lg flex items-center gap-4">
                    <div class="w-14 h-14 rounded-2xl bg-rose-500/10 text-rose-400 flex items-center justify-center text-2xl font-bold border border-rose-500/20 shrink-0">
                        📉
                    </div>
                    <div>
                        <p class="text-[11px] font-bold text-slate-400 uppercase tracking-widest">Total Pengeluaran</p>
                        <h4 class="text-xl font-extrabold text-white mt-1">Rp <?= number_format($total_pengeluaran, 0, ',', '.'); ?></h4>
                    </div>
                </div>

                <div class="bg-gradient-to-r from-blue-600 to-indigo-600 p-6 rounded-3xl border border-blue-400/30 shadow-xl flex items-center gap-4 text-white">
                    <div class="w-14 h-14 rounded-2xl bg-white/10 text-white flex items-center justify-center text-2xl font-bold border border-white/20 shrink-0 backdrop-blur-md">
                        💎
                    </div>
                    <div>
                        <p class="text-[11px] font-bold text-blue-100 uppercase tracking-widest">Laba Bersih</p>
                        <h4 class="text-xl font-extrabold text-white mt-1">Rp <?= number_format($laba_bersih, 0, ',', '.'); ?></h4>
                    </div>
                </div>
            </div>

            <!-- Filter & Aksi -->
            <div class="bg-slate-800/60 backdrop-blur-xl p-6 rounded-3xl border border-slate-700/80 shadow-lg flex flex-wrap items-center justify-between gap-4">
                <form action="" method="GET" class="flex flex-wrap items-center gap-3">
                    <div>
                        <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1">Dari Tanggal</label>
                        <input type="date" name="tgl_mulai" value="<?= $tgl_mulai; ?>" class="px-3 py-2 text-xs bg-slate-900 border border-slate-700 text-white rounded-xl outline-none">
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1">Sampai Tanggal</label>
                        <input type="date" name="tgl_selesai" value="<?= $tgl_selesai; ?>" class="px-3 py-2 text-xs bg-slate-900 border border-slate-700 text-white rounded-xl outline-none">
                    </div>
                    <div class="flex items-end gap-2 mt-4 md:mt-0">
                        <button type="submit" class="bg-blue-600 hover:bg-blue-500 text-white font-bold text-xs px-4 py-2.5 rounded-xl transition shadow-md">Filter</button>
                        <?php if(!empty($tgl_mulai)): ?>
                            <a href="laporan.php" class="bg-slate-700 hover:bg-slate-600 text-slate-200 font-bold text-xs px-4 py-2.5 rounded-xl transition">Reset</a>
                        <?php endif; ?>
                    </div>
                </form>

                <div>
                    <a href="export_excel.php?tgl_mulai=<?= $tgl_mulai; ?>&tgl_selesai=<?= $tgl_selesai; ?>" target="_blank" class="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-xs px-4 py-2.5 rounded-xl transition shadow-md">
                        📊 Ekspor Excel
                    </a>
                </div>
            </div>

            <!-- Tabel Data Pendapatan -->
            <div class="bg-slate-800/60 backdrop-blur-xl p-6 rounded-3xl border border-slate-700/80 shadow-2xl">
                <h3 class="text-base font-extrabold text-white mb-4">Rincian Transaksi Pendapatan Selesai</h3>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-slate-700 text-slate-400 text-[11px] uppercase tracking-wider">
                                <th class="py-3 px-4 font-bold">Kode TRX</th>
                                <th class="py-3 px-4 font-bold">Tanggal Masuk</th>
                                <th class="py-3 px-4 font-bold">Pelanggan</th>
                                <th class="py-3 px-4 font-bold">Layanan</th>
                                <th class="py-3 px-4 font-bold">Total Biaya</th>
                                <th class="py-3 px-4 font-bold">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-700/50 text-xs text-slate-300">
                            <?php if(mysqli_num_rows($result) > 0): ?>
                                <?php while($row = mysqli_fetch_assoc($result)): ?>
                                <tr class="hover:bg-slate-700/30 transition">
                                    <td class="py-3.5 px-4 font-bold text-blue-400"><?= $row['kode_transaksi']; ?></td>
                                    <td class="py-3.5 px-4"><?= $row['tanggal_masuk']; ?></td>
                                    <td class="py-3.5 px-4 font-bold text-white"><?= $row['nama_pelanggan']; ?></td>
                                    <td class="py-3.5 px-4"><?= $row['nama_layanan']; ?> (<?= $row['jumlah'] . ' ' . $row['jenis_satuan']; ?>)</td>
                                    <td class="py-3.5 px-4 font-bold text-white">Rp <?= number_format($row['total_harga'], 0, ',', '.'); ?></td>
                                    <td class="py-3.5 px-4">
                                        <span class="px-2.5 py-1 text-[10px] font-bold rounded-full bg-blue-500/10 text-blue-400 border border-blue-500/20">
                                            <?= $row['status']; ?>
                                        </span>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" class="py-8 text-center text-slate-400 text-xs">Belum ada data laporan pendapatan pada periode ini.</td>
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