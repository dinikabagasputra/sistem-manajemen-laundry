<?php
session_start();
if (!isset($_SESSION['login'])) { header("Location: login.php"); exit; }
require 'koneksi.php';

$id_transaksi = $_GET['id'] ?? 0;

// Ambil data profil toko secara dinamis dari database
$q_toko = mysqli_query($koneksi, "SELECT * FROM pengaturan_toko LIMIT 1");
$toko = mysqli_fetch_assoc($q_toko);

// Ambil data transaksi
$query = "SELECT transaksi.*, pelanggan.nama as nama_pelanggan, pelanggan.no_hp, layanan.nama_layanan, layanan.jenis_satuan, layanan.harga_per_satuan 
          FROM transaksi 
          JOIN pelanggan ON transaksi.pelanggan_id = pelanggan.id 
          JOIN layanan ON transaksi.layanan_id = layanan.id 
          WHERE transaksi.id = $id_transaksi";
$result = mysqli_query($koneksi, $query);
$trx = mysqli_fetch_assoc($result);

if (!$trx) {
    echo "Data transaksi tidak ditemukan!";
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Struk Nota - <?= $trx['kode_transaksi']; ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style> 
        body { font-family: 'Plus Jakarta Sans', sans-serif; } 
        @media print {
            body { background: white !important; }
            .no-print { display: none !important; }
            .print-card { box-shadow: none !important; border: none !important; }
        }
    </style>
</head>
<body class="bg-slate-900 flex items-center justify-center min-h-screen p-6">

    <div class="w-full max-w-md bg-white p-8 rounded-3xl shadow-2xl border border-slate-200 print-card space-y-6">
        
        <!-- Header Nota (Dinamik dari Tabel pengaturan_toko) -->
        <div class="text-center border-b border-slate-100 pb-5">
            <div class="w-14 h-14 rounded-2xl bg-slate-100 overflow-hidden border border-slate-200 flex items-center justify-center mx-auto mb-3 shadow-sm">
    <img src="resiklaundry.png" alt="Logo" class="w-full h-full object-cover">
</div>
            <h1 class="text-lg font-extrabold text-slate-800 tracking-wide"><?= $toko['nama_toko'] ?? 'Resik Laundry'; ?></h1>
            <p class="text-xs text-slate-500 mt-0.5"><?= $toko['alamat_toko'] ?? ''; ?></p>
            <p class="text-xs text-slate-500 mt-0.5">Telp/WA: <?= $toko['no_telp'] ?? ''; ?></p>
        </div>

        <!-- Informasi Transaksi -->
        <div class="space-y-2 text-xs text-slate-600 border-b border-slate-100 pb-4">
            <div class="flex justify-between">
                <span class="text-slate-400 font-medium">Kode TRX:</span>
                <span class="font-bold text-slate-800"><?= $trx['kode_transaksi']; ?></span>
            </div>
            <div class="flex justify-between">
                <span class="text-slate-400 font-medium">Tanggal Masuk:</span>
                <span class="font-semibold text-slate-700"><?= $trx['tanggal_masuk']; ?></span>
            </div>
            <div class="flex justify-between">
                <span class="text-slate-400 font-medium">Pelanggan:</span>
                <span class="font-bold text-slate-800"><?= $trx['nama_pelanggan']; ?></span>
            </div>
            <div class="flex justify-between">
                <span class="text-slate-400 font-medium">No. HP:</span>
                <span class="font-semibold text-slate-700"><?= $trx['no_hp']; ?></span>
            </div>
        </div>

        <!-- Detail Rincian Layanan -->
        <div class="space-y-3 text-xs border-b border-slate-100 pb-4">
            <div class="flex justify-between text-slate-400 font-bold uppercase tracking-wider text-[10px]">
                <span>Layanan</span>
                <span>Subtotal</span>
            </div>
            <div class="flex justify-between items-start">
                <div>
                    <p class="font-bold text-slate-800"><?= $trx['nama_layanan']; ?></p>
                    <p class="text-[11px] text-slate-400"><?= $trx['jumlah'] . ' ' . $trx['jenis_satuan']; ?> × Rp <?= number_format($trx['harga_per_satuan'], 0, ',', '.'); ?></p>
                </div>
                <span class="font-bold text-slate-800">Rp <?= number_format($trx['total_harga'], 0, ',', '.'); ?></span>
            </div>
        </div>

        <!-- Total Pembayaran -->
        <div class="space-y-2 text-xs border-b border-slate-100 pb-4">
            <div class="flex justify-between text-sm">
                <span class="font-extrabold text-slate-800">TOTAL PEMBAYARAN:</span>
                <span class="font-extrabold text-blue-600">Rp <?= number_format($trx['total_harga'], 0, ',', '.'); ?></span>
            </div>
            <div class="flex justify-between items-center">
                <span class="text-slate-400 font-medium">Status Pembayaran:</span>
                <?php if($trx['status_pembayaran'] == 'Lunas'): ?>
                    <span class="px-2.5 py-0.5 text-[10px] font-extrabold rounded-full bg-emerald-100 text-emerald-700">LUNAS</span>
                <?php else: ?>
                    <span class="px-2.5 py-0.5 text-[10px] font-extrabold rounded-full bg-rose-100 text-rose-700">BELUM LUNAS</span>
                <?php endif; ?>
            </div>
        </div>

        <!-- Status Cucian -->
        <div class="text-center py-1">
            <span class="inline-block px-3 py-1 text-[11px] font-bold rounded-xl bg-slate-100 text-slate-600">
                Status Cucian: <?= $trx['status']; ?>
            </span>
        </div>

        <!-- Footer / Pesan Nota (Dinamik dari Database) -->
        <div class="text-center text-[11px] text-slate-400 space-y-1 pt-2">
            <p><?= $toko['pesan_nota'] ?? 'Terima kasih telah mempercayakan cucian Anda!'; ?></p>
        </div>

        <!-- Tombol Aksi (Hilang Saat Diprint) -->
        <div class="flex gap-3 pt-2 no-print">
            <button onclick="window.print()" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs py-3 rounded-2xl shadow-lg shadow-blue-600/30 transition flex items-center justify-center gap-2">
                🖨️ Cetak Nota
            </button>
            <a href="transaksi.php" class="flex-1 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs py-3 rounded-2xl transition flex items-center justify-center text-center">
                Kembali
            </a>
        </div>
    </div>
</body>
</html>