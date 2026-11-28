<?php
session_start();
if (!isset($_SESSION['login'])) { header("Location: login.php"); exit; }
require 'koneksi.php';

$jenis = $_GET['jenis'] ?? 'penjualan';
$tgl_mulai = $_GET['tgl_mulai'] ?? '';
$tgl_selesai = $_GET['tgl_selesai'] ?? '';

if ($jenis == 'penjualan') {
    header("Content-Type: application/vnd.ms-excel");
    header("Content-Disposition: attachment; filename=Laporan_Pendapatan_Resik_Laundry.xls");
    
    $where = "WHERE 1=1";
    if (!empty($tgl_mulai) && !empty($tgl_selesai)) {
        $where .= " AND tanggal_masuk BETWEEN '$tgl_mulai' AND '$tgl_selesai'";
    }

    $query = "SELECT transaksi.*, pelanggan.nama as nama_pelanggan, layanan.nama_layanan 
              FROM transaksi 
              JOIN pelanggan ON transaksi.pelanggan_id = pelanggan.id 
              JOIN layanan ON transaksi.layanan_id = layanan.id 
              $where 
              ORDER BY transaksi.id DESC";
    $result = mysqli_query($koneksi, $query);
    
    echo "<h2>LAPORAN PENJUALAN & PENDAPATAN RESIK LAUNDRY</h2>";
    if (!empty($tgl_mulai) && !empty($tgl_selesai)) {
        echo "<p>Periode: " . $tgl_mulai . " s/d " . $tgl_selesai . "</p>";
    }
    
    echo "<table border='1' cellpadding='5' cellspacing='0'>";
    echo "<tr style='background-color: #2563eb; color: #ffffff;'>
            <th>No</th>
            <th>Kode TRX</th>
            <th>Tanggal Masuk</th>
            <th>Nama Pelanggan</th>
            <th>Layanan</th>
            <th>Total Biaya (Rp)</th>
            <th>Status Pembayaran</th>
            <th>Status Cucian</th>
          </tr>";
    
    $no = 1;
    $total_semua = 0;
    while ($row = mysqli_fetch_assoc($result)) {
        if ($row['status'] == 'Diambil') {
            $total_semua += $row['total_harga'];
        }
        echo "<tr>";
        echo "<td align='center'>" . $no++ . "</td>";
        echo "<td>" . $row['kode_transaksi'] . "</td>";
        echo "<td align='center'>" . $row['tanggal_masuk'] . "</td>";
        echo "<td>" . $row['nama_pelanggan'] . "</td>";
        echo "<td>" . $row['nama_layanan'] . " (" . $row['jumlah'] . ")</td>";
        echo "<td align='right'>" . number_format($row['total_harga'], 0, ',', '.') . "</td>";
        echo "<td align='center'>" . $row['status_pembayaran'] . "</td>";
        echo "<td align='center'>" . $row['status'] . "</td>";
        echo "</tr>";
    }
    
    echo "<tr style='font-weight: bold; background-color: #f1f5f9;'>
            <td colspan='5' align='right'>TOTAL PENDAPATAN (STATUS DIAMBIL):</td>
            <td align='right'>Rp " . number_format($total_semua, 0, ',', '.') . "</td>
            <td colspan='2'></td>
          </tr>";
    echo "</table>";

} elseif ($jenis == 'pengeluaran') {
    header("Content-Type: application/vnd.ms-excel");
    header("Content-Disposition: attachment; filename=Laporan_Pengeluaran_Resik_Laundry.xls");
    
    $result = mysqli_query($koneksi, "SELECT * FROM pengeluaran ORDER BY tanggal DESC");
    
    echo "<h2>LAPORAN PENGELUARAN OPERASIONAL RESIK LAUNDRY</h2>";
    echo "<table border='1' cellpadding='5' cellspacing='0'>";
    echo "<tr style='background-color: #e11d48; color: #ffffff;'>
            <th>No</th>
            <th>Tanggal</th>
            <th>Keterangan</th>
            <th>Jumlah Biaya (Rp)</th>
          </tr>";
    
    $no = 1;
    $total_biaya = 0;
    while ($row = mysqli_fetch_assoc($result)) {
        $total_biaya += $row['jumlah_biaya'];
        echo "<tr>";
        echo "<td align='center'>" . $no++ . "</td>";
        echo "<td align='center'>" . $row['tanggal'] . "</td>";
        echo "<td>" . $row['keterangan'] . "</td>";
        echo "<td align='right'>" . number_format($row['jumlah_biaya'], 0, ',', '.') . "</td>";
        echo "</tr>";
    }
    
    echo "<tr style='font-weight: bold; background-color: #f1f5f9;'>
            <td colspan='3' align='right'>TOTAL PENGELUARAN:</td>
            <td align='right'>Rp " . number_format($total_biaya, 0, ',', '.') . "</td>
          </tr>";
    echo "</table>";
}
exit;
?>