<?php
session_start();
if (!isset($_SESSION['login'])) { header("Location: login.php"); exit; }
require 'koneksi.php';

if (isset($_POST['simpan_transaksi'])) {
    $kode = "TRX-" . date('YmdHis');
    $pelanggan_id = $_POST['pelanggan_id'];
    $layanan_id = $_POST['layanan_id'];
    $jumlah = (float)$_POST['jumlah'];
    $status_pembayaran = $_POST['status_pembayaran'];
    $tgl_masuk = date('Y-m-d');

    $q_layanan = mysqli_query($koneksi, "SELECT harga_per_satuan FROM layanan WHERE id=$layanan_id");
    $data_layanan = mysqli_fetch_assoc($q_layanan);
    $total_harga = $jumlah * $data_layanan['harga_per_satuan'];

    mysqli_query($koneksi, "INSERT INTO transaksi (kode_transaksi, pelanggan_id, layanan_id, jumlah, total_harga, status, status_pembayaran, tanggal_masuk) 
                            VALUES ('$kode', $pelanggan_id, $layanan_id, $jumlah, $total_harga, 'Baru', '$status_pembayaran', '$tgl_masuk')");
    header("Location: transaksi.php");
    exit;
}

if (isset($_POST['update_status'])) {
    $id_transaksi = $_POST['id_transaksi'];
    $status_baru = $_POST['status'];
    $bayar_baru = $_POST['status_pembayaran'];
    $tgl_selesai = ($status_baru == 'Selesai' || $status_baru == 'Diambil') ? date('Y-m-d') : NULL;

    if ($tgl_selesai) {
        mysqli_query($koneksi, "UPDATE transaksi SET status='$status_baru', status_pembayaran='$bayar_baru', tanggal_selesai='$tgl_selesai' WHERE id=$id_transaksi");
    } else {
        mysqli_query($koneksi, "UPDATE transaksi SET status='$status_baru', status_pembayaran='$bayar_baru' WHERE id=$id_transaksi");
    }
    header("Location: transaksi.php");
    exit;
}

$pelanggan_opt = mysqli_query($koneksi, "SELECT * FROM pelanggan ORDER BY nama ASC");
$layanan_opt = mysqli_query($koneksi, "SELECT * FROM layanan ORDER BY nama_layanan ASC");

$keyword = $_GET['cari'] ?? '';
$filter_status = $_GET['status_filter'] ?? '';

$where = "WHERE 1=1";
if (!empty($keyword)) {
    $where .= " AND (transaksi.kode_transaksi LIKE '%$keyword%' OR pelanggan.nama LIKE '%$keyword%')";
}
if (!empty($filter_status)) {
    $where .= " AND transaksi.status = '$filter_status'";
}

$q_transaksi = "SELECT transaksi.*, pelanggan.nama as nama_pelanggan, pelanggan.no_hp, layanan.nama_layanan, layanan.jenis_satuan 
               FROM transaksi 
               JOIN pelanggan ON transaksi.pelanggan_id = pelanggan.id 
               JOIN layanan ON transaksi.layanan_id = layanan.id 
               $where 
               ORDER BY transaksi.id DESC";
$transaksi_list = mysqli_query($koneksi, $q_transaksi);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaksi & Status - Resik Laundry</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style> body { font-family: 'Plus Jakarta Sans', sans-serif; } </style>
</head>
<body class="bg-slate-900 flex h-screen overflow-hidden">
    
    <?php include 'sidebar.php'; ?>

    <main class="flex-1 flex flex-col h-screen overflow-hidden bg-gradient-to-br from-slate-900 via-slate-900 to-blue-950">
        <header class="bg-slate-950/60 backdrop-blur-md border-b border-slate-800 px-8 py-3.5 flex justify-between items-center sticky top-0 z-30 shadow-md shrink-0">
            <div>
                <h2 class="text-lg font-extrabold text-white tracking-tight">Transaksi & Status Cucian</h2>
                <p class="text-[11px] text-slate-400 font-medium">Input pesanan baru, perbarui status, dan kirim pengingat WhatsApp</p>
            </div>
        </header>

        <div class="p-6 space-y-6 flex-1 overflow-y-auto">
            <div class="bg-slate-800/60 backdrop-blur-xl p-6 rounded-3xl border border-slate-700/80 shadow-2xl">
                <h3 class="text-base font-extrabold text-white mb-4">Buat Transaksi Baru</h3>
                <form action="" method="POST" class="grid grid-cols-1 md:grid-cols-5 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-300 mb-1">Pelanggan</label>
                        <select name="pelanggan_id" class="w-full px-3 py-2.5 text-xs bg-slate-900/80 border border-slate-700 text-white rounded-xl outline-none focus:ring-2 focus:ring-blue-500" required>
                            <option value="">-- Pilih Pelanggan --</option>
                            <?php while ($p = mysqli_fetch_assoc($pelanggan_opt)): ?>
                                <option value="<?= $p['id']; ?>"><?= $p['nama']; ?></option>
                            <?php endwhile; ?>
                        </select>
                        <p class="text-[10px] text-slate-400 mt-1">Pilih nama pelanggan terdaftar.</p>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-300 mb-1">Pilih Layanan</label>
                        <select name="layanan_id" class="w-full px-3 py-2.5 text-xs bg-slate-900/80 border border-slate-700 text-white rounded-xl outline-none focus:ring-2 focus:ring-blue-500" required>
                            <option value="">-- Pilih Layanan --</option>
                            <?php while ($l = mysqli_fetch_assoc($layanan_opt)): ?>
                                <option value="<?= $l['id']; ?>"><?= $l['nama_layanan']; ?> (Rp <?= number_format($l['harga_per_satuan'], 0, ',', '.'); ?>/<?= $l['jenis_satuan']; ?>)</option>
                            <?php endwhile; ?>
                        </select>
                        <p class="text-[10px] text-slate-400 mt-1">Pilih paket layanan cuci.</p>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-300 mb-1">Jumlah (Kg/Pcs)</label>
                        <input type="number" step="0.1" min="0.1" name="jumlah" placeholder="Contoh: 3.5" class="w-full px-3 py-2.5 text-xs bg-slate-900/80 border border-slate-700 text-white rounded-xl outline-none focus:ring-2 focus:ring-blue-500" required>
                        <p class="text-[10px] text-slate-400 mt-1">Masukkan berat atau kuantiti valid.</p>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-300 mb-1">Status Pembayaran</label>
                        <select name="status_pembayaran" class="w-full px-3 py-2.5 text-xs bg-slate-900/80 border border-slate-700 text-white rounded-xl outline-none focus:ring-2 focus:ring-blue-500" required>
                            <option value="Belum Lunas">Belum Lunas</option>
                            <option value="Lunas">Lunas</option>
                        </select>
                        <p class="text-[10px] text-slate-400 mt-1">Pilih status pembayaran awal.</p>
                    </div>
                    <div class="flex items-end">
                        <button type="submit" name="simpan_transaksi" class="w-full bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-500 hover:to-indigo-500 text-white text-xs font-bold py-3 rounded-xl shadow-md shadow-blue-600/30 transition">Proses Transaksi</button>
                    </div>
                </form>
            </div>

            <div class="bg-slate-800/60 backdrop-blur-xl p-6 rounded-3xl border border-slate-700/80 shadow-2xl space-y-4">
                <form action="" method="GET" class="flex flex-wrap gap-3 items-center justify-between">
                    <div class="flex gap-2 flex-1 max-w-md">
                        <input type="text" name="cari" value="<?= $keyword; ?>" placeholder="Cari kode TRX atau nama pelanggan..." class="px-4 py-2 text-xs bg-slate-900/80 border border-slate-700 text-white rounded-xl flex-1 outline-none focus:ring-2 focus:ring-blue-500">
                        <button type="submit" class="bg-blue-600 hover:bg-blue-500 text-white text-xs font-bold px-4 py-2 rounded-xl transition">Cari</button>
                    </div>
                    <div class="flex items-center gap-2">
                        <label class="text-xs font-bold text-slate-300">Filter Status:</label>
                        <select name="status_filter" onchange="this.form.submit()" class="px-3 py-2 text-xs bg-slate-900/80 border border-slate-700 text-white rounded-xl outline-none">
                            <option value="">Semua Status</option>
                            <option value="Baru" <?= $filter_status == 'Baru' ? 'selected' : ''; ?>>Baru</option>
                            <option value="Proses" <?= $filter_status == 'Proses' ? 'selected' : ''; ?>>Proses</option>
                            <option value="Selesai" <?= $filter_status == 'Selesai' ? 'selected' : ''; ?>>Selesai</option>
                            <option value="Diambil" <?= $filter_status == 'Diambil' ? 'selected' : ''; ?>>Diambil</option>
                        </select>
                        <?php if(!empty($keyword) || !empty($filter_status)): ?>
                            <a href="transaksi.php" class="text-xs text-blue-400 hover:underline font-bold ml-1">Reset</a>
                        <?php endif; ?>
                    </div>
                </form>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-slate-700 text-slate-400 text-[11px] uppercase tracking-wider">
                                <th class="py-3 px-4 font-bold">Kode TRX</th>
                                <th class="py-3 px-4 font-bold">Pelanggan</th>
                                <th class="py-3 px-4 font-bold">Layanan & Qty</th>
                                <th class="py-3 px-4 font-bold">Total Biaya</th>
                                <th class="py-3 px-4 font-bold">Pembayaran</th>
                                <th class="py-3 px-4 font-bold">Status Cucian</th>
                                <th class="py-3 px-4 font-bold text-center">Aksi / Update</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-700/50 text-xs text-slate-300">
    <?php if(mysqli_num_rows($transaksi_list) > 0): ?>
        <?php while ($row = mysqli_fetch_assoc($transaksi_list)): 
            // Menentukan warna latar baris berdasarkan status (Baru diset merah)
            $row_bg = match($row['status']) {
                'Baru' => 'bg-rose-950/30 hover:bg-rose-900/40 border-l-4 border-rose-500', // Latar merah khusus untuk status Baru
                'Proses' => 'bg-amber-950/20 hover:bg-amber-900/30',
                'Selesai' => 'bg-emerald-950/20 hover:bg-emerald-900/30',
                'Diambil' => 'bg-blue-950/20 hover:bg-blue-900/30',
                default => 'hover:bg-slate-700/30'
            };
        ?>
        <tr class="<?= $row_bg; ?> transition">
            <td class="py-3.5 px-4 font-bold text-blue-400"><?= $row['kode_transaksi']; ?></td>
            <td class="py-3.5 px-4 font-bold text-white"><?= $row['nama_pelanggan']; ?></td>
            <td class="py-3.5 px-4"><?= $row['nama_layanan']; ?> <br><span class="text-slate-400">(<?= $row['jumlah']; ?> <?= $row['jenis_satuan']; ?>)</span></td>
            <td class="py-3.5 px-4 font-bold text-white">Rp <?= number_format($row['total_harga'], 0, ',', '.'); ?></td>
            <td class="py-3.5 px-4">
                <?php if($row['status_pembayaran'] == 'Lunas'): ?>
                    <span class="px-2.5 py-1 text-[10px] font-bold rounded-full bg-emerald-500/10 text-emerald-400 border border-emerald-500/20">Lunas</span>
                <?php else: ?>
                    <span class="px-2.5 py-1 text-[10px] font-bold rounded-full bg-rose-500/10 text-rose-400 border border-rose-500/20">Belum Lunas</span>
                <?php endif; ?>
            </td>
            <td class="py-3.5 px-4">
                <?php 
                    // Badge status dengan warna merah (rose) khusus untuk 'Baru'
                    $badge = [
                        'Baru' => 'bg-rose-500/20 text-rose-400 border border-rose-500/30 animate-pulse',
                        'Proses' => 'bg-amber-500/10 text-amber-400 border border-amber-500/20',
                        'Selesai' => 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/20',
                        'Diambil' => 'bg-blue-500/10 text-blue-400 border border-blue-500/20'
                    ];
                ?>
                <span class="px-3 py-1 text-[10px] font-bold rounded-full <?= $badge[$row['status']] ?? 'bg-slate-700 text-slate-300'; ?>">
                    <?= $row['status']; ?>
                </span>
            </td>
            <td class="py-3.5 px-4 text-center">
                <form action="" method="POST" class="inline-flex gap-1.5 items-center">
                    <input type="hidden" name="id_transaksi" value="<?= $row['id']; ?>">
                    <select name="status" class="text-xs px-2 py-1 bg-slate-900 border border-slate-700 text-white rounded-lg outline-none">
                        <option value="Baru" <?= $row['status'] == 'Baru' ? 'selected' : ''; ?>>Baru</option>
                        <option value="Proses" <?= $row['status'] == 'Proses' ? 'selected' : ''; ?>>Proses</option>
                        <option value="Selesai" <?= $row['status'] == 'Selesai' ? 'selected' : ''; ?>>Selesai</option>
                        <option value="Diambil" <?= $row['status'] == 'Diambil' ? 'selected' : ''; ?>>Diambil</option>
                    </select>
                    <select name="status_pembayaran" class="text-xs px-2 py-1 bg-slate-900 border border-slate-700 text-white rounded-lg outline-none">
                        <option value="Belum Lunas" <?= $row['status_pembayaran'] == 'Belum Lunas' ? 'selected' : ''; ?>>Belum Lunas</option>
                        <option value="Lunas" <?= $row['status_pembayaran'] == 'Lunas' ? 'selected' : ''; ?>>Lunas</option>
                    </select>
                    <button type="submit" name="update_status" class="bg-blue-600 hover:bg-blue-500 text-white px-2.5 py-1 rounded-lg text-xs font-bold transition">Update</button>
                </form>
                
                <div class="mt-1.5 flex justify-center gap-1.5">
                    <a href="cetak_nota.php?id=<?= $row['id']; ?>" target="_blank" class="bg-blue-500/10 hover:bg-blue-500/20 text-blue-400 border border-blue-500/20 px-2.5 py-1 rounded-lg text-[11px] font-bold transition">
                        🖨️ Nota
                    </a>
                    <?php 
                        $raw_hp = $row['no_hp'] ?? '';
                        $hp = preg_replace('/^0/', '62', preg_replace('/[^0-9]/', '', $raw_hp));
                        $pesan_wa = "Halo Kak *" . $row['nama_pelanggan'] . "*, cucian Anda dengan kode *" . $row['kode_transaksi'] . "* statusnya saat ini: *" . $row['status'] . "*. Total tagihan: Rp " . number_format($row['total_harga'], 0, ',', '.') . " (" . $row['status_pembayaran'] . "). Terima kasih di Resik Laundry!";
                    ?>
                    <a href="https://wa.me/<?= $hp; ?>?text=<?= urlencode($pesan_wa); ?>" target="_blank" class="bg-emerald-500/10 hover:bg-emerald-500/20 text-emerald-400 border border-emerald-500/20 px-2.5 py-1 rounded-lg text-[11px] font-bold transition">
                        💬 WhatsApp
                    </a>
                </div>
            </td>
        </tr>
        <?php endwhile; ?>
    <?php else: ?>
        <tr>
            <td colspan="7" class="py-6 text-center text-slate-400 text-xs font-medium">Tidak ada data transaksi yang ditemukan.</td>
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