<?php
$title = "Tambah Penjualan";
include '../config/koneksi.php';
include '../includes/header.php';
include '../includes/navbar.php';

$alertScript = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_barang = $_POST['id_barang'];
    $jumlah = $_POST['jumlah'];
    $tanggal = $_POST['tanggal'];

    $barang = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM barang WHERE id_barang = $id_barang"));
    $total_harga = $barang['harga'] * $jumlah;

    $insert = mysqli_query($koneksi, "INSERT INTO penjualan (id_barang, jumlah, total_harga, tanggal) VALUES ('$id_barang', '$jumlah', '$total_harga', '$tanggal')");

    if ($insert) {
        mysqli_query($koneksi, "UPDATE barang SET stok = stok - $jumlah WHERE id_barang = $id_barang");

        if (isset($_SESSION['username'])) {
            catat_log($koneksi, $_SESSION['username'], "Menjual barang: {$barang['nama_barang']} x $jumlah");
        }

        $alertScript = "
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    icon: 'success',
                    title: '<small>Berhasil!</small>',
                    text: 'Penjualan berhasil ditambahkan.',
                    timer: 2400,
                    showConfirmButton: false,
                    width: '300px',
                    customClass: {
                        popup: 'swal2-small-popup',
                        title: 'swal2-small-title',
                        htmlContainer: 'swal2-small-text'
                    }
                });
                setTimeout(() => {
                    window.location.href = 'index.php';
                }, 1800);
            });
        </script>";
    } else {
        $alertScript = "
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    icon: 'error',
                    title: '<small>Gagal!</small>',
                    text: 'Gagal menambahkan penjualan.',
                    timer: 2600,
                    showConfirmButton: false,
                    width: '300px',
                    customClass: {
                        popup: 'swal2-small-popup',
                        title: 'swal2-small-title',
                        htmlContainer: 'swal2-small-text'
                    }
                });
            });
        </script>";
    }
}
?>

<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<style>
    .swal2-small-popup {
        font-size: 0.60rem !important;
        padding: 1.2rem 1.2rem !important;
    }

    .swal2-small-title {
        font-size: 1.1rem !important;
    }

    .swal2-small-text {
        font-size: 0.85rem !important;
    }
</style>

<!-- Styling halaman agar sama seperti halaman index penjualan -->
<style>
body {
    background-color: #f8f9fa;
}

.content-wrapper {
    margin-left: 200px; /* Sesuaikan lebar sidebar */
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

.card-form {
    width: 100%;
    max-width: 1000px;
}

.card {
    border-radius: 0.5rem !important;
}
.card-header {
    border-top-left-radius: 0.5rem !important;
    border-top-right-radius: 0.5rem !important;
}
.form-label {
    font-weight: 500;
}
</style>

<?= $alertScript ?>

<div class="content-wrapper">
    <div class="card shadow rounded-4 card-form">
        <div class="card-header bg-success text-white rounded-top-4">
            <h4 class="mb-0"><i class="bi bi-cart-plus"></i> Tambah Penjualan</h4>
        </div>
        <div class="card-body">
            <form method="POST">
                <div class="mb-3">
                    <label for="id_barang" class="form-label">Nama Barang</label>
                    <select name="id_barang" class="form-select" required>
                        <option value="">-- Pilih Barang --</option>
                        <?php
                        $barang = mysqli_query($koneksi, "SELECT * FROM barang");
                        while ($row = mysqli_fetch_assoc($barang)) :
                        ?>
                            <option value="<?= $row['id_barang'] ?>"><?= $row['nama_barang'] ?></option>
                        <?php endwhile ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="jumlah" class="form-label">Jumlah</label>
                    <input type="number" name="jumlah" class="form-control" placeholder="Masukkan jumlah" required>
                </div>
                <div class="mb-3">
                    <label for="tanggal" class="form-label">Tanggal</label>
                    <input type="date" name="tanggal" class="form-control" required>
                </div>
                <div class="content-between mt-4">
                    <a href="index.php" class="btn btn-success"><i class="bi bi-arrow-left"></i> Kembali</a>
                    <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
