<?php
$title = "Laporan Data Barang";
include '../config/koneksi.php';
include '../includes/header.php';
include '../includes/navbar.php';

$query = "
    SELECT p.*, b.nama_barang 
    FROM penjualan p
    JOIN barang b ON p.id_barang = b.id_barang
    ORDER BY p.tanggal DESC
";
$result = mysqli_query($koneksi, $query);
?>

<style>
  .card {
    transition: none !important;
    transform: none !important;
    animation: none !important;
  }
  .card:hover {
    transform: none !important;
  }
  .table th, .table td {
    vertical-align: middle;
    text-align: center;
  }

  /* ✅ Atur posisi & ukuran agar tidak menutupi menu */
  .container-laporan {
    max-width: 1000px;           /* batas lebar konten */
    margin-left: auto;
    margin-right: auto;
    padding-top: 40px;
    padding-bottom: 20px;
  }

  /* Jika sidebar fixed, beri jarak dari kiri */
  @media (min-width: 992px) {
    .container-laporan {
      margin-left: 265px; /* sesuaikan dengan lebar sidebar/menu */
    }
  }
  .btn-add {
    background-color: #1f618d;
    color: #fff;
    border: none;
  }

  .btn-add:hover {
    background-color: #154360;
    color: #03e021ff;
  }
</style>

<div class="container-laporan">
    <div class="d-flex justify-content-end mb-3">
        <a href="export_excel.php" class="btn btn-add shadow-sm">
          <i class="bi bi-file-earmark-excel"></i> Export Excel
        </a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0"><i class="bi bi-file-earmark-text"></i> Data Laporan Penjualan</h5>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover mb-0">
                    <thead class="table-primary text-center">
                        <tr>
                            <th>No</th>
                            <th>Nama Barang</th>
                            <th>Jumlah</th>
                            <th>Total Harga</th>
                            <th>Tanggal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no = 1;
                        while ($row = mysqli_fetch_assoc($result)) : ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= htmlspecialchars($row['nama_barang']) ?></td>
                            <td><?= $row['jumlah'] ?></td>
                            <td>Rp <?= number_format($row['total_harga'], 0, ',', '.') ?></td>
                            <td><?= date('d-m-Y', strtotime($row['tanggal'])) ?></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
