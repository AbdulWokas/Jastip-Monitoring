<?php
$title = "Grafik";
session_start();
include 'config/koneksi.php';
include 'includes/header.php';
include 'includes/navbar.php';

// Grafik Penjualan
$query1 = "SELECT tanggal, SUM(total_harga) AS total FROM penjualan GROUP BY tanggal ORDER BY tanggal ASC";
$result1 = mysqli_query($koneksi, $query1);
$tanggal = [];
$total = [];
while ($row = mysqli_fetch_assoc($result1)) {
    $tanggal[] = date('d M', strtotime($row['tanggal']));
    $total[] = $row['total'];
}

// Grafik Kategori Barang
$query2 = "SELECT kategori, COUNT(*) AS jumlah FROM barang GROUP BY kategori";
$result2 = mysqli_query($koneksi, $query2);
$kategori = [];
$jumlahKategori = [];
while ($row = mysqli_fetch_assoc($result2)) {
    $kategori[] = $row['kategori'];
    $jumlahKategori[] = $row['jumlah'];
}
$totalSemuaKategori = array_sum($jumlahKategori);

// Grafik Stok Barang
$query3 = "SELECT nama_barang, stok FROM barang";
$result3 = mysqli_query($koneksi, $query3);
$namaBarang = [];
$stok = [];
while ($row = mysqli_fetch_assoc($result3)) {
    $namaBarang[] = $row['nama_barang'];
    $stok[] = $row['stok'];
}
?>

<style>
/* Agar posisi sejajar dengan halaman lain */
.content-wrapper {
    margin-left: 200px; /* Sesuaikan lebar sidebar */
    margin-top: 30px; /* Biar turun sejajar navbar */
    padding: 20px;
}

@media (max-width: 768px) {
    .content-wrapper {
        margin-left: 180px;
        margin-top: 25px;
        padding: 15px;
    }
}

.card-body canvas {
    max-width: 100%;
    height: auto;
}

.position-relative canvas {
    z-index: 1;
}

.position-absolute {
    z-index: 2;
    pointer-events: none;
}
</style>

<div class="content-wrapper">
    <div class="container-fluid px-4">
        <h3 class="text-center fw-bold mb-4">Statistical Graphs</h3>
        <div class="row justify-content-center">
            <!-- Grafik Penjualan -->
            <div class="col-md-4 mb-4">
                <div class="card shadow-sm">
                    <div class="card-body text-center">
                        <h6 class="fw-bold">Laporan Penjualan Harian</h6>
                        <small class="text-muted">Total Penjualan per Tanggal</small>
                        <canvas id="grafikPenjualan" height="230"></canvas>
                    </div>
                </div>
            </div>

            <!-- Grafik Kategori Barang -->
            <div class="col-md-4 mb-4">
                <div class="card shadow-sm">
                    <div class="card-body text-center">
                        <h6 class="fw-bold">Distribusi Kategori Barang</h6>
                        <small class="text-muted">Jumlah Barang per Kategori</small>
                        <div class="position-relative">
                            <canvas id="grafikKategori" height="230"></canvas>
                            <div class="position-absolute top-50 start-50 translate-middle text-center">
                                <i class="bi bi-lightbulb" style="font-size: 24px; color: gray;"></i><br>
                                <span style="font-size: 12px; color: #666;">Kategori</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Grafik Stok Barang -->
            <div class="col-md-4 mb-4">
                <div class="card shadow-sm">
                    <div class="card-body text-center">
                        <h6 class="fw-bold">Manajemen Stok Barang</h6>
                        <small class="text-muted">Jumlah Stok per Barang</small>
                        <canvas id="grafikStokBarang" height="230"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Chart.js dan Plugin -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2"></script>

<script>
// Grafik Penjualan
new Chart(document.getElementById('grafikPenjualan'), {
    type: 'bar',
    data: {
        labels: <?= json_encode($tanggal) ?>,
        datasets: [{
            label: 'Rp',
            data: <?= json_encode($total) ?>,
            backgroundColor: '#007bff'
        }]
    },
    options: {
        plugins: { legend: { display: false } },
        scales: {
            y: {
                beginAtZero: true,
                ticks: { callback: value => 'Rp ' + value }
            }
        }
    }
});

// Grafik Kategori Barang (Donut)
new Chart(document.getElementById('grafikKategori'), {
    type: 'doughnut',
    data: {
        labels: <?= json_encode($kategori) ?>,
        datasets: [{
            data: <?= json_encode($jumlahKategori) ?>,
            backgroundColor: [
                '#2ca089', '#f6c23e', '#e74a3b', '#6f42c1',
                '#f0ad4e', '#20c997', '#dc3545', '#ffc107'
            ],
            borderWidth: 1
        }]
    },
    options: {
        cutout: '65%',
        plugins: {
            legend: {
                position: 'bottom',
                labels: { boxWidth: 10 }
            },
            datalabels: {
                color: '#fff',
                formatter: function(value) {
                    let total = <?= $totalSemuaKategori ?>;
                    let percentage = (value / total * 100).toFixed(0);
                    return percentage + '%';
                },
                font: {
                    weight: 'bold',
                    size: 14
                }
            }
        }
    },
    plugins: [ChartDataLabels]
});

// Grafik Stok Barang
new Chart(document.getElementById('grafikStokBarang'), {
    type: 'bar',
    data: {
        labels: <?= json_encode($namaBarang) ?>,
        datasets: [{
            label: 'Stok',
            data: <?= json_encode($stok) ?>,
            backgroundColor: '#fd7e14'
        }]
    },
    options: {
        plugins: { legend: { display: false } },
        scales: {
            y: { beginAtZero: true }
        }
    }
});
</script>

<!-- Bootstrap Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

<?php include 'includes/footer.php'; ?>
