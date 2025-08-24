<?php
$title = "Data Penjualan";
include '../config/koneksi.php';
include '../includes/header.php';
include '../includes/navbar.php';

// Ambil data penjualan dari database
$query = "SELECT p.*, b.nama_barang FROM penjualan p 
          JOIN barang b ON p.id_barang = b.id_barang 
          ORDER BY p.tanggal DESC";
$result = mysqli_query($koneksi, $query);
?>

<!-- CSS untuk layout dan ukuran agar tidak melebar ke main menu -->
<style>
body {
    background-color: #f8f9fa;
}

/* Wrapper agar konten menyesuaikan sidebar */
.content-wrapper {
    margin-left: 240px; /* sama dengan lebar sidebar */
    padding: 20px;
    margin-top: 30px; /* jarak dari navbar */
}

@media (max-width: 768px) {
    .content-wrapper {
        margin-left: 180px; /* sidebar lebih kecil di HP */
        padding: 15px;
        margin-top: 25px;
    }
}

/* Nonaktifkan animasi card */
.card {
    transition: none !important;
    transform: none !important;
    box-shadow: none !important;
}
.card:hover {
    transform: none !important;
    box-shadow: none !important;
}
.btn-add {
    background-color: #1f618d;
    color: #fff;
    border: none;
}
.btn-add:hover {
    background-color: #154360;
    color: #f1c40f;
}

</style>

<div class="content-wrapper">
    <div class="mb-3">
        <a href="tambah.php" class="btn btn-add shadow-sm">
            <i class="bi bi-plus-circle me-1"></i> Tambah Barang
        </a>
    </div>

    <div class="card border border-2 rounded-3">
        <div class="card-header bg-success text-white fw-semibold">
            Tabel Penjualan Barang
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped align-middle">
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
                        <?php $no = 1; while ($row = mysqli_fetch_assoc($result)) : ?>
                            <tr>
                                <td class="text-center"><?= $no++ ?></td>
                                <td><?= $row['nama_barang'] ?></td>
                                <td class="text-center"><?= $row['jumlah'] ?></td>
                                <td class="text-end">Rp<?= number_format($row['total_harga'], 0, ',', '.') ?></td>
                                <td class="text-center"><?= $row['tanggal'] ?></td>
                            </tr>
                        <?php endwhile ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
