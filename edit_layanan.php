<?php
session_start();
if (!isset($_SESSION['login'])) { header("Location: login.php"); exit; }
require 'koneksi.php';

if (!isset($_GET['id'])) {
    header("Location: layanan.php");
    exit;
}

$id = $_GET['id'];
$q_cek = mysqli_query($koneksi, "SELECT * FROM layanan WHERE id = $id");
$data = mysqli_fetch_assoc($q_cek);

if (!$data) {
    echo "Data layanan tidak ditemukan!";
    exit;
}

// Proses Update Data
if (isset($_POST['update_layanan'])) {
    $nama_layanan = mysqli_real_escape_string($koneksi, $_POST['nama_layanan']);
    $jenis_satuan = mysqli_real_escape_string($koneksi, $_POST['jenis_satuan']);
    $harga = (int)$_POST['harga_per_satuan'];

    mysqli_query($koneksi, "UPDATE layanan SET nama_layanan='$nama_layanan', jenis_satuan='$jenis_satuan', harga_per_satuan=$harga WHERE id=$id");
    header("Location: layanan.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Layanan - Resik Laundry</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style> body { font-family: 'Plus Jakarta Sans', sans-serif; } </style>
</head>
<body class="bg-slate-100/70 flex h-screen overflow-hidden">
    
    <?php include 'sidebar.php'; ?>

    <main class="flex-1 flex flex-col h-screen overflow-hidden">
        <header class="bg-white/90 backdrop-blur-md border-b border-slate-200/80 px-8 py-3.5 flex justify-between items-center sticky top-0 z-30 shadow-xs shrink-0">
            <div>
                <h2 class="text-lg font-extrabold text-slate-800 tracking-tight">Edit Paket Layanan</h2>
                <p class="text-[11px] text-slate-500 font-medium">Ubah informasi nama, satuan, atau tarif harga layanan</p>
            </div>
        </header>

        <div class="p-8 max-w-xl">
            <div class="bg-white p-8 rounded-3xl border border-slate-200/80 shadow-sm">
                <form action="" method="POST" class="space-y-5">
                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1">Nama Layanan</label>
                        <input type="text" name="nama_layanan" value="<?= $data['nama_layanan']; ?>" class="w-full px-4 py-3 text-sm border border-slate-200 rounded-2xl outline-none focus:ring-2 focus:ring-blue-500 bg-slate-50/50 font-medium" required>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1">Jenis Satuan</label>
                        <select name="jenis_satuan" class="w-full px-4 py-3 text-sm border border-slate-200 rounded-2xl bg-slate-50/50 outline-none focus:ring-2 focus:ring-blue-500 font-medium" required>
                            <option value="Kg" <?= $data['jenis_satuan'] == 'Kg' ? 'selected' : ''; ?>>Per Kilogram (Kg)</option>
                            <option value="Satuan" <?= $data['jenis_satuan'] == 'Satuan' ? 'selected' : ''; ?>>Pcs / Satuan</option>
                            <option value="Meter" <?= $data['jenis_satuan'] == 'Meter' ? 'selected' : ''; ?>>Meter (m²)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1">Harga (Rp)</label>
                        <input type="number" name="harga_per_satuan" value="<?= $data['harga_per_satuan']; ?>" class="w-full px-4 py-3 text-sm border border-slate-200 rounded-2xl outline-none focus:ring-2 focus:ring-blue-500 bg-slate-50/50 font-medium" required>
                    </div>
                    <div class="flex gap-3 pt-2">
                        <button type="submit" name="update_layanan" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-bold text-sm py-3 rounded-2xl shadow-lg shadow-blue-600/25 transition">Simpan Perubahan</button>
                        <a href="layanan.php" class="px-6 bg-slate-100 hover:bg-slate-200 text-slate-600 font-bold text-sm py-3 rounded-2xl text-center transition">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </main>
</body>
</html>