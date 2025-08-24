<?php
// barang/export_excel.php
include '../config/koneksi.php';

header("Content-type: application/vnd-ms-excel");
header("Content-Disposition: attachment; filename=laporan_penjualan.xls");

echo "<h3>Data Laporan Penjualan</h3>";

echo "<table border='1'>
    <thead>
        <tr>
            <th>No</th>
            <th>Nama Barang</th>
            <th>Jumlah</th>
            <th>Total Harga</th>
            <th>Tanggal</th>
        </tr>
    </thead>
    <tbody>";

$no = 1;
$query = mysqli_query($koneksi, "
    SELECT p.jumlah, p.total_harga, p.tanggal, b.nama_barang 
    FROM penjualan p 
    JOIN barang b ON p.id_barang = b.id_barang 
    ORDER BY p.tanggal DESC
");

while ($data = mysqli_fetch_array($query)) {
    echo "<tr>
        <td>" . $no++ . "</td>
        <td>" . $data['nama_barang'] . "</td>
        <td>" . $data['jumlah'] . "</td>
        <td>Rp " . number_format($data['total_harga'], 0, ',', '.') . "</td>
        <td>" . date('d-m-Y', strtotime($data['tanggal'])) . "</td>
    </tr>";
}

echo "</tbody></table>";
?>
