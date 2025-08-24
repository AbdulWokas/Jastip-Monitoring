<?php
$title = "Notifikasi";
include '../config/koneksi.php';
include '../includes/header.php';
include '../includes/navbar.php';
?>

<!-- Styling notifikasi stok -->
<style>
    html, body {
        margin: 0;
        padding: 0;
        background-color: #f8f9fa;
        overflow-x: hidden;
    }

    * {
        scroll-behavior: auto !important;
        transition: none !important;
    }

    /* ✅ Gunakan wrapper khusus untuk kontrol lebar dan posisi */
    .container-notif {
        max-width: 1000px; /* batas lebar agar tidak melebar ke menu */
        margin: 20px auto 60px auto; /* dikurangi dari 60px → 20px agar naik 40px */
        padding-top: 20px; /* dikurangi dari 40px → 20px supaya lebih rapat */
    }

    @media (min-width: 992px) {
        .container-notif {
            margin-left: 265px; /* sesuaikan dengan lebar sidebar/menu */
        }
    }

    .notif-card {
        border: 1px solid #dee2e6;
        border-radius: 0.5rem;
        background-color: #fff;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
    }

    .notif-card .card-header {
        background-color: #dc3545; /* merah Bootstrap */
        color: white;
        font-weight: 600;
        font-size: 1.3rem;
        padding: 0.4rem 1rem;
        border-top-left-radius: 0.5rem;
        border-top-right-radius: 0.5rem;
    }

    .table th,
    .table td {
        vertical-align: middle;
        font-size: 0.95rem;
        text-align: center;
    }

    .table thead th {
        background-color: #ffe5e5;
    }

    .table-responsive {
        overflow-x: auto;
    }
</style>

<div class="container-notif">
    <div class="notif-card">
        <div class="card-header">
            <i class="bi bi-exclamation-triangle-fill me-2"></i> Notifikasi Stok Rendah
        </div>
        <div class="card-body p-3 table-responsive">
            <table class="table table-bordered table-striped align-middle mb-0">
                <thead class="table-primary">
                    <tr>
                        <th style="width: 50px;">No</th>
                        <th>Nama Barang</th>
                        <th>Kategori</th>
                        <th>Stok Sekarang</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $query = mysqli_query($koneksi, "SELECT * FROM barang WHERE stok <= 5 ORDER BY stok ASC");
                    $no = 1;
                    while ($row = mysqli_fetch_assoc($query)) :
                    ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= htmlspecialchars($row['nama_barang']) ?></td>
                            <td><?= htmlspecialchars($row['kategori']) ?></td>
                            <td class="text-danger fw-bold"><?= $row['stok'] ?></td>
                        </tr>
                    <?php endwhile ?>
                    <?php if (mysqli_num_rows($query) === 0) : ?>
                        <tr>
                            <td colspan="4" class="text-muted">Tidak ada notifikasi stok rendah.</td>
                        </tr>
                    <?php endif ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
