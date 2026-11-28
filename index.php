<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}
require 'koneksi.php';

$total_pelanggan = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM pelanggan"))['total'];
$transaksi_proses = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM transaksi WHERE status='Proses' OR status='Baru'"))['total'];
$transaksi_selesai = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM transaksi WHERE status='Selesai'"))['total'];
$total_pendapatan = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT SUM(total_harga) as total FROM transaksi WHERE status='Diambil'"))['total'] ?? 0;

$grafik_data = [];
$hari_indo = ['Sun' => 'Ming', 'Mon' => 'Sen', 'Tue' => 'Sel', 'Wed' => 'Rab', 'Thu' => 'Kam', 'Fri' => 'Jum', 'Sat' => 'Sab'];

for ($i = 6; $i >= 0; $i--) {
    $tgl = date('Y-m-d', strtotime("-$i days"));
    $nama_hari_eng = date('D', strtotime($tgl));
    $nama_hari = $hari_indo[$nama_hari_eng] ?? $nama_hari_eng;
    
    $q_chart = mysqli_query($koneksi, "SELECT SUM(total_harga) as total FROM transaksi WHERE tanggal_masuk = '$tgl' AND status = 'Diambil'");
    $d_chart = mysqli_fetch_assoc($q_chart);
    $pendapatan = $d_chart['total'] ?? 0;
    
    $grafik_data[] = [
        'tanggal' => $tgl,
        'hari' => $nama_hari,
        'pendapatan' => (int)$pendapatan
    ];
}

$max_pendapatan = 1;
foreach ($grafik_data as $d) {
    if ($d['pendapatan'] > $max_pendapatan) {
        $max_pendapatan = $d['pendapatan'];
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Resik Laundry</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style> body { font-family: 'Plus Jakarta Sans', sans-serif; } </style>
</head>
<body class="bg-slate-900 flex h-screen overflow-hidden">

    <?php include 'sidebar.php'; ?>

    <main class="flex-1 flex flex-col h-screen overflow-hidden bg-gradient-to-br from-slate-900 via-slate-900 to-blue-950">
        <!-- Topbar Modern -->
        <header class="bg-slate-950/60 backdrop-blur-md border-b border-slate-800 px-8 py-3.5 flex justify-between items-center sticky top-0 z-30 shadow-md shrink-0">
            <div>
                <h2 class="text-lg font-extrabold text-white tracking-tight">Dashboard Utama</h2>
                <p class="text-[11px] text-slate-400 font-medium">Ringkasan operasional dan statistik laundry hari ini</p>
            </div>
            <div class="flex items-center gap-4">
                <div class="text-right">
                    <p class="text-xs font-bold text-slate-200"><?= $_SESSION['nama'] ?? 'Admin'; ?></p>
                    <p class="text-[10px] text-emerald-400 font-semibold flex items-center justify-end gap-1">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span> Active Online
                    </p>
                </div>
                <a href="pengaturan.php" class="w-10 h-10 rounded-2xl bg-slate-800 overflow-hidden border-2 border-blue-500/50 flex items-center justify-center hover:scale-105 transition shadow-md">
                    <?php 
                        $uid_hdr = $_SESSION['user_id'] ?? 1;
                        $q_hdr = mysqli_query($koneksi, "SELECT foto FROM users WHERE id = '$uid_hdr'");
                        $d_hdr = mysqli_fetch_assoc($q_hdr);
                        if (!empty($d_hdr['foto']) && file_exists('uploads/' . $d_hdr['foto'])): 
                    ?>
                        <img src="uploads/<?= $d_hdr['foto']; ?>" alt="Profil" class="w-full h-full object-cover">
                    <?php else: ?>
                        <span class="text-base">👤</span>
                    <?php endif; ?>
                </a>
            </div>
        </header>

        <!-- Content Body -->
        <div class="p-6 space-y-5 flex-1 overflow-y-auto">
            <!-- Banner Modern -->
            <div class="relative bg-gradient-to-r from-blue-600 via-indigo-600 to-blue-800 rounded-3xl px-8 py-5 text-white shadow-xl shadow-blue-900/30 overflow-hidden flex justify-between items-center border border-blue-400/20">
                <div class="absolute -right-10 -bottom-10 w-48 h-48 bg-white/10 rounded-full blur-2xl pointer-events-none"></div>
                <div class="relative z-10 max-w-2xl">
                    <span class="px-2.5 py-0.5 rounded-full bg-white/20 text-blue-50 text-[10px] font-semibold tracking-wider uppercase backdrop-blur-md">
                        ✨ Sistem Manajemen Aktif
                    </span>
                    <h3 class="text-2xl font-extrabold mt-1.5 mb-1 tracking-tight">Halo, <?= $_SESSION['nama']; ?>! 👋</h3>
                    <p class="text-blue-100 text-xs leading-relaxed font-medium">
                        Selamat datang kembali di pusat kendali Resik Laundry. Kelola data pelanggan, transaksi, laporan keuangan, dan operasional dengan presisi tinggi.
                    </p>
                </div>
                <div class="hidden lg:flex text-5xl relative z-10 p-3.5 bg-white/10 rounded-3xl backdrop-blur-md border border-white/15 shadow-inner">
                    🧺
                </div>
            </div>

            <!-- Stats Grid -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-5">
                <div class="bg-slate-800/60 backdrop-blur-xl p-6 rounded-3xl border border-slate-700/80 shadow-lg flex items-center gap-4 group">
                    <div class="w-14 h-14 rounded-2xl bg-blue-500/10 text-blue-400 flex items-center justify-center text-2xl font-bold group-hover:scale-110 transition duration-300 shadow-inner shrink-0 border border-blue-500/20">
                        👥
                    </div>
                    <div>
                        <p class="text-[11px] font-bold text-slate-400 uppercase tracking-widest">Total Pelanggan</p>
                        <h4 class="text-2xl font-extrabold text-white mt-1"><?= $total_pelanggan; ?></h4>
                    </div>
                </div>

                <div class="bg-slate-800/60 backdrop-blur-xl p-6 rounded-3xl border border-slate-700/80 shadow-lg flex items-center gap-4 group">
                    <div class="w-14 h-14 rounded-2xl bg-amber-500/10 text-amber-400 flex items-center justify-center text-2xl font-bold group-hover:scale-110 transition duration-300 shadow-inner shrink-0 border border-amber-500/20">
                        ⏳
                    </div>
                    <div>
                        <p class="text-[11px] font-bold text-slate-400 uppercase tracking-widest">Cucian Proses</p>
                        <h4 class="text-2xl font-extrabold text-white mt-1"><?= $transaksi_proses; ?></h4>
                    </div>
                </div>

                <div class="bg-slate-800/60 backdrop-blur-xl p-6 rounded-3xl border border-slate-700/80 shadow-lg flex items-center gap-4 group">
                    <div class="w-14 h-14 rounded-2xl bg-emerald-500/10 text-emerald-400 flex items-center justify-center text-2xl font-bold group-hover:scale-110 transition duration-300 shadow-inner shrink-0 border border-emerald-500/20">
                        ✨
                    </div>
                    <div>
                        <p class="text-[11px] font-bold text-slate-400 uppercase tracking-widest">Siap Diambil</p>
                        <h4 class="text-2xl font-extrabold text-white mt-1"><?= $transaksi_selesai; ?></h4>
                    </div>
                </div>

                <div class="bg-slate-800/60 backdrop-blur-xl p-6 rounded-3xl border border-slate-700/80 shadow-lg flex items-center gap-4 group">
                    <div class="w-14 h-14 rounded-2xl bg-indigo-500/10 text-indigo-400 flex items-center justify-center text-2xl font-bold group-hover:scale-110 transition duration-300 shadow-inner shrink-0 border border-indigo-500/20">
                        💵
                    </div>
                    <div>
                        <p class="text-[11px] font-bold text-slate-400 uppercase tracking-widest">Total Pendapatan</p>
                        <h4 class="text-xl font-extrabold text-white mt-1">Rp <?= number_format($total_pendapatan, 0, ',', '.'); ?></h4>
                    </div>
                </div>
            </div>

            <!-- Grafik Statistik -->
            <div class="bg-slate-800/60 backdrop-blur-xl p-6 rounded-3xl border border-slate-700/80 shadow-lg space-y-4">
                <div class="flex justify-between items-center">
                    <div>
                        <h3 class="text-base font-extrabold text-white">Statistik Pendapatan Harian</h3>
                        <p class="text-[11px] text-slate-400 font-medium">Grafik tren pemasukan dari cucian selesai & diambil (7 hari terakhir)</p>
                    </div>
                    <span class="px-3 py-1 bg-blue-500/10 text-blue-400 border border-blue-500/20 rounded-xl text-[11px] font-bold tracking-wide">
                        Real-time Data
                    </span>
                </div>

                <div class="h-40 flex items-end justify-between gap-4 pt-4 pb-1 px-2 border-b border-slate-700/60">
                    <?php foreach ($grafik_data as $data): 
                        $persentase = ($data['pendapatan'] / $max_pendapatan) * 100;
                        $tinggi_px = $persentase > 0 ? max($persentase, 8) : 6;
                    ?>
                        <div class="flex-1 flex flex-col items-center h-full justify-end group relative">
                            <div class="absolute -top-8 opacity-0 group-hover:opacity-100 transition-all duration-200 bg-slate-950 text-white text-[10px] font-bold py-1 px-2 rounded-md shadow-xl whitespace-nowrap z-20 border border-slate-800">
                                Rp <?= number_format($data['pendapatan'], 0, ',', '.'); ?>
                            </div>

                            <div style="height: <?= $tinggi_px; ?>%;" class="w-full max-w-[40px] bg-gradient-to-t from-blue-600 to-indigo-500 rounded-xl group-hover:from-blue-500 group-hover:to-cyan-400 transition-all duration-300 shadow-md shadow-blue-500/20"></div>

                            <div class="text-center mt-2">
                                <p class="text-[11px] font-bold text-slate-300"><?= $data['hari']; ?></p>
                                <p class="text-[9px] text-slate-500 font-medium"><?= date('d/m', strtotime($data['tanggal'])); ?></p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                <div class="flex justify-between items-center text-[11px] text-slate-400 font-medium px-1">
                    <span>*Arahkan kursor ke batang grafik untuk melihat detail nominal rupiah.</span>
                    <span class="font-bold text-slate-300">Total 7 Hari Terakhir</span>
                </div>
            </div>

        </div>
    </main>
</body>
</html>