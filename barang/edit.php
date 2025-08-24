<?php
$title = "Update Data Barang";
session_start();
include '../config/koneksi.php';
include '../includes/header.php';

// Ambil ID barang dari parameter GET
if (!isset($_GET['id'])) {
    die("ID tidak ditemukan.");
}
$id = $_GET['id'];

$notif = ''; // untuk script JS notifikasi

// Proses update data jika form disubmit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama     = $_POST['nama_barang'];
    $stok     = $_POST['stok'];
    $harga    = str_replace(['Rp', '.', ',', ' '], '', $_POST['harga']);
    $kategori = $_POST['kategori'];

    $updateQuery = "UPDATE barang SET nama_barang='$nama', stok='$stok', harga='$harga', kategori='$kategori' WHERE id_barang='$id'";
    $updateResult = mysqli_query($koneksi, $updateQuery);

    if ($updateResult) {
        if (isset($_SESSION['username'])) {
            catat_log($koneksi, $_SESSION['username'], "Mengedit barang: $nama (ID: $id)");
        }

        // Notifikasi sukses
        $notif = "<script>
        document.addEventListener('DOMContentLoaded', function() {
            Swal.fire({
                icon: 'success',
                title: '<small>Data Diperbarui</small>',
                text: 'Data barang berhasil diupdate.',
                timer: 2000,
                width: '300px',
                showConfirmButton: false,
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
        // Notifikasi gagal
        $notif = "<script>
        document.addEventListener('DOMContentLoaded', function() {
            Swal.fire({
                icon: 'error',
                title: '<small>Gagal!</small>',
                text: 'Gagal mengupdate data.',
                timer: 2000,
                width: '300px',
                showConfirmButton: false,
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

// Ambil data barang untuk ditampilkan
$query = "SELECT * FROM barang WHERE id_barang = '$id'";
$result = mysqli_query($koneksi, $query);
$data = mysqli_fetch_assoc($result);

if (!$data) {
    die("Data barang tidak ditemukan.");
}

include '../includes/navbar.php';
?>

<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
    .swal2-small-popup {
        font-size: 0.60rem !important;
        padding: 1rem 1.2rem;
    }
    .swal2-small-title {
        font-size: 1.1rem !important;
    }
    .swal2-small-text {
        font-size: 0.85rem !important;
    }
    body {
        background-color: #f8f9fa;
        margin: 0;
        padding: 0;
        height: 100vh;
        overflow: hidden; /* hilangkan scroll */
    }

    .form-wrapper {
        position: fixed; /* buat posisinya tetap */
        top: 40px; /* jarak dari navbar */
        left: 200px; /* jarak dari sidebar */
        width: calc(100% - 200px); /* lebar sisa setelah sidebar */
        display: flex;
        justify-content: center;
        align-items: flex-start;
    }

    @media (max-width: 768px) {
        .form-wrapper {
            left: 180px;
            width: calc(100% - 180px);
            padding: 10px;
        }
    }

    .card-form {
        width: 100%;
        max-width: 1000px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        border-radius: 12px;
        background-color: #fff;
    }

    .card-header {
        border-top-left-radius: 12px;
        border-top-right-radius: 12px;
    }

    .form-control:focus, .form-select:focus {
        box-shadow: none;
        border-color: #86b7fe;
    }
</style>

<?= $notif; ?>

<div class="form-wrapper">
    <div class="card card-form">
        <div class="card-header bg-success text-white">
            <h5 class="mb-0"><i class="bi bi-pencil-square"></i> Edit Barang</h5>
        </div>
        <div class="card-body">
            <form method="POST" class="mt-3">
                <div class="mb-3">
                    <label class="form-label">Nama Barang</label>
                    <input type="text" name="nama_barang" class="form-control" value="<?= htmlspecialchars($data['nama_barang']) ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Stok</label>
                    <input type="number" name="stok" class="form-control" value="<?= $data['stok'] ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Harga</label>
                    <input type="text" id="rupiah" name="harga" class="form-control" value="Rp <?= number_format($data['harga'], 0, ',', '.') ?>" required>
                </div>
                <div class="mb-3" style="margin-bottom: 0;">
                    <label class="form-label">Kategori</label>
                    <select name="kategori" class="form-select" required>
                        <option value="">-- Pilih Kategori --</option>
                        <option value="Elektronik" <?= ($data['kategori'] == 'Elektronik') ? 'selected' : '' ?>>Elektronik</option>
                        <option value="Sembako" <?= ($data['kategori'] == 'Sembako') ? 'selected' : '' ?>>Sembako</option>
                        <option value="Pakaian" <?= ($data['kategori'] == 'Pakaian') ? 'selected' : '' ?>>Pakaian</option>
                        <option value="Peralatan" <?= ($data['kategori'] == 'Peralatan') ? 'selected' : '' ?>>Peralatan</option>
                        <option value="Lainnya" <?= ($data['kategori'] == 'Lainnya') ? 'selected' : '' ?>>Lainnya</option>
                    </select>

                    <!-- Tombol dipindahkan langsung di bawah kategori -->
                    <div style="margin-top: 10px;">
                        <a href="index.php" class="btn btn-success btn-sm">
                            <i class="bi bi-arrow-left"></i> Batal
                        </a>
                        <button type="submit" class="btn btn-primary btn-sm">
                            <i class="bi bi-save2"></i> Update
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    // Format harga otomatis
    document.getElementById('rupiah').addEventListener('input', function () {
        let input = this.value.replace(/[^\d]/g, '');
        if (input.length) {
            this.value = 'Rp ' + new Intl.NumberFormat('id-ID').format(input);
        } else {
            this.value = '';
        }
    });
</script>

<?php include '../includes/footer.php'; ?>
