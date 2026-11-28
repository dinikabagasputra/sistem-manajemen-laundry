<?php
$data_user_sb = null;
if (isset($_SESSION['user_id'])) {
    $uid_sb = $_SESSION['user_id'];
    $q_sb = mysqli_query($koneksi, "SELECT * FROM users WHERE id = '$uid_sb' LIMIT 1");
    if ($q_sb && mysqli_num_rows($q_sb) > 0) {
        $data_user_sb = mysqli_fetch_assoc($q_sb);
    }
}
if (!$data_user_sb) {
    $q_sb = mysqli_query($koneksi, "SELECT * FROM users LIMIT 1");
    if ($q_sb) { $data_user_sb = mysqli_fetch_assoc($q_sb); }
}

$current_page = basename($_SERVER['PHP_SELF']);
?>
<aside class="w-72 bg-gradient-to-b from-slate-950 via-slate-900 to-slate-950 text-slate-300 flex flex-col justify-between border-r border-slate-800/80 shrink-0 shadow-2xl z-40">
    <div>
        <!-- Logo Brand -->
        <!-- Logo Brand -->
<div class="p-5 border-b border-slate-800/60 flex items-center gap-3">
    <!-- Wadah Logo dengan tinggi tetap dan lebar fleksibel agar tidak gepeng -->
    <div class="h-9 flex items-center justify-center shrink-0">
        <img src="resiklaundry.png" alt="Logo" class="h-full w-auto object-contain">
    </div>
    <div>
        <h1 class="text-base font-extrabold text-white tracking-wide leading-tight">Resik Laundry</h1>
        <p class="text-[9px] text-slate-400 font-semibold tracking-wider uppercase">Management System</p>
    </div>
        </div>
        
        <!-- Navigasi Menu -->
        <nav class="p-4 space-y-1.5 text-sm font-medium">
            <!-- Dashboard -->
            <a href="index.php" class="flex items-center gap-3.5 py-3 px-4 rounded-2xl transition-all duration-200 <?= $current_page == 'index.php' ? 'bg-gradient-to-r from-blue-600 to-blue-500 text-white shadow-lg shadow-blue-600/30 font-semibold' : 'hover:bg-slate-800/60 hover:text-white text-slate-400'; ?>">
                <span class="text-base">📊</span> Dashboard
            </a>

            <!-- Data Master -->
            <div class="space-y-1 pt-2">
                <div class="px-4 py-1.5 text-slate-500 font-bold uppercase tracking-wider text-[10px]">
                    Data Master
                </div>
                <a href="pelanggan.php" class="flex items-center gap-3 py-2.5 px-4 rounded-xl transition-all duration-200 text-xs <?= $current_page == 'pelanggan.php' ? 'bg-blue-600/20 text-blue-400 font-bold border border-blue-500/30' : 'hover:bg-slate-800/40 hover:text-white text-slate-400'; ?>">
                    👥 Data Pelanggan
                </a>
                <a href="layanan.php" class="flex items-center gap-3 py-2.5 px-4 rounded-xl transition-all duration-200 text-xs <?= $current_page == 'layanan.php' ? 'bg-blue-600/20 text-blue-400 font-bold border border-blue-500/30' : 'hover:bg-slate-800/40 hover:text-white text-slate-400'; ?>">
                    🧺 Data Layanan
                </a>
            </div>

            <!-- Transaksi -->
            <div class="space-y-1 pt-2">
                <div class="px-4 py-1.5 text-slate-500 font-bold uppercase tracking-wider text-[10px]">
                    Transaksi
                </div>
                <a href="transaksi.php" class="flex items-center gap-3 py-2.5 px-4 rounded-xl transition-all duration-200 text-xs <?= $current_page == 'transaksi.php' ? 'bg-blue-600/20 text-blue-400 font-bold border border-blue-500/30' : 'hover:bg-slate-800/40 hover:text-white text-slate-400'; ?>">
                    🧾 Data Transaksi
                </a>
            </div>

            <!-- Laporan -->
            <div class="space-y-1 pt-2">
                <div class="px-4 py-1.5 text-slate-500 font-bold uppercase tracking-wider text-[10px]">
                    Laporan
                </div>
                <a href="laporan.php" class="flex items-center gap-3 py-2.5 px-4 rounded-xl transition-all duration-200 text-xs <?= $current_page == 'laporan.php' ? 'bg-blue-600/20 text-blue-400 font-bold border border-blue-500/30' : 'hover:bg-slate-800/40 hover:text-white text-slate-400'; ?>">
                    📈 Laporan Keuangan
                </a>
                <a href="pengeluaran.php" class="flex items-center gap-3 py-2.5 px-4 rounded-xl transition-all duration-200 text-xs <?= $current_page == 'pengeluaran.php' ? 'bg-blue-600/20 text-blue-400 font-bold border border-blue-500/30' : 'hover:bg-slate-800/40 hover:text-white text-slate-400'; ?>">
                    📉 Data Pengeluaran
                </a>
            </div>

            <!-- Pengaturan (Termasuk Profil Toko & Akun Admin) -->
            <div class="space-y-1 pt-2">
                <div class="px-4 py-1.5 text-slate-500 font-bold uppercase tracking-wider text-[10px]">
                    Pengaturan
                </div>
                <a href="profil_toko.php" class="flex items-center gap-3 py-2.5 px-4 rounded-xl transition-all duration-200 text-xs <?= $current_page == 'profil_toko.php' ? 'bg-blue-600/20 text-blue-400 font-bold border border-blue-500/30' : 'hover:bg-slate-800/40 hover:text-white text-slate-400'; ?>">
                    🏪 Profil Toko
                </a>
                <a href="pengaturan.php" class="flex items-center gap-3 py-2.5 px-4 rounded-xl transition-all duration-200 text-xs <?= $current_page == 'pengaturan.php' ? 'bg-blue-600/20 text-blue-400 font-bold border border-blue-500/30' : 'hover:bg-slate-800/40 hover:text-white text-slate-400'; ?>">
                    ⚙️ Pengaturan Akun
                </a>
            </div>
        </nav>
    </div>

    <!-- User Profile & Logout Box -->
    <div class="p-3 m-4 rounded-2xl bg-slate-900/90 border border-slate-800 flex items-center justify-between gap-2 shadow-inner">
        <div class="flex items-center gap-2.5 overflow-hidden">
            <div class="w-9 h-9 rounded-xl bg-slate-800 overflow-hidden border border-slate-700 flex items-center justify-center shrink-0 shadow-sm">
                <?php if (!empty($data_user_sb['foto']) && file_exists('uploads/' . $data_user_sb['foto'])): ?>
                    <img src="uploads/<?= $data_user_sb['foto']; ?>" alt="Foto" class="w-full h-full object-cover">
                <?php else: ?>
                    <span class="text-xs">👤</span>
                <?php endif; ?>
            </div>
            <div class="overflow-hidden">
                <p class="text-xs font-bold text-white truncate"><?= $data_user_sb['nama_lengkap'] ?? $_SESSION['nama']; ?></p>
                <p class="text-[10px] text-emerald-400 font-semibold flex items-center gap-1 mt-0.5">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span> Online
                </p>
            </div>
        </div>
        <a href="logout.php" onclick="return confirm('Yakin ingin keluar dari sistem?')" title="Keluar" class="bg-rose-500/10 hover:bg-rose-500 text-rose-400 hover:text-white px-2.5 py-2 rounded-xl transition duration-200 shrink-0 text-xs font-bold flex items-center gap-1">
            🚪 <span class="hidden xl:inline">Keluar</span>
        </a>
    </div>
</aside>