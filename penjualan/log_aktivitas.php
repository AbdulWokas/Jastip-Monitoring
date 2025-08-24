<?php
$title = "Aktivitas Penjualan";
include '../config/koneksi.php';
include '../includes/header.php';
include '../includes/navbar.php';
?>

<!-- Styling laporan -->
<style>
body {
    margin: 0;
    padding: 0;
    background-color: #f8f9fa;
}

/* Agar sejajar dengan halaman lain */
.content-wrapper {
    margin-left: 200px; /* sesuaikan dengan lebar sidebar */
    padding: 20px;
    margin-top: 30px;
    display: flex;
    justify-content: center;
}

@media (max-width: 768px) {
    .content-wrapper {
        margin-left: 180px;
        padding: 15px;
        margin-top: 25px;
    }
}

* {
    scroll-behavior: auto !important;
    transition: none !important;
}

.log-card {
    border: 1px solid #dee2e6;
    border-radius: 0.5rem;
    background-color: #fff;
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
    width: 100%;
    max-width: 1000px;
}

.log-card .card-header {
    background-color: #198754;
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
}

.table thead th {
    background-color: #e9f3ff;
    text-align: center;
}

.table-responsive {
    overflow-x: auto;
    text-align: center;
}
</style>

<div class="content-wrapper">
    <div class="log-card">
        <div class="card-header">
            <i class="bi bi-clock-history me-2"></i> Log Aktivitas
        </div>
        <div class="card-body p-3">
            <div class="table-responsive">
                <table class="table table-bordered table-striped align-middle mb-0">
                    <thead class="table-primary">
                        <tr>
                            <th style="width: 50px;">No</th>
                            <th style="min-width: 150px;">Pengguna</th>
                            <th>Aktivitas</th>
                            <th style="min-width: 170px;">Tanggal & Waktu</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $log = mysqli_query($koneksi, "SELECT * FROM log_aktivitas ORDER BY waktu DESC");
                        $no = 1;
                        while ($row = mysqli_fetch_assoc($log)) :
                        ?>
                            <tr>
                                <td class="text-center"><?= $no++ ?></td>
                                <td><?= htmlspecialchars($row['username']) ?></td>
                                <td><?= htmlspecialchars($row['aktivitas']) ?></td>
                                <td><?= date('d-m-Y H:i:s', strtotime($row['waktu'])) ?></td>
                            </tr>
                        <?php endwhile ?>
                        <?php if ($no === 1): ?>
                            <tr>
                                <td colspan="4" class="text-center text-muted">Belum ada aktivitas.</td>
                            </tr>
                        <?php endif ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
