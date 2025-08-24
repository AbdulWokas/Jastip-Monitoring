<?php
$title = "Tambah Data Barang";
include '../config/koneksi.php';
include '../includes/header.php';
include '../includes/navbar.php';

// Proses simpan data
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama     = $_POST['nama_barang'];
    $stok     = $_POST['stok'];
    $harga    = str_replace(['Rp', ',', '.', ' '], '', $_POST['harga']);
    $kategori = $_POST['kategori'];

    $query  = "INSERT INTO barang (nama_barang, stok, harga, kategori) VALUES ('$nama', '$stok', '$harga', '$kategori')";
    $result = mysqli_query($conn, $query);

    if ($result) {
        if (isset($_SESSION['username'])) {
            catat_log($conn, $_SESSION['username'], "Menambahkan barang: $nama");
        }

        echo "<script>
                document.addEventListener('DOMContentLoaded', function() {
                    Swal.fire({
                        icon: 'success',
                        title: '<small>Berhasil!</small>',
                        text: 'Data barang berhasil disimpan.',
                        timer: 2800,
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
                    }, 2100);
                });
            </script>";

    } else {
        echo "<script>
                document.addEventListener('DOMContentLoaded', function() {
                    Swal.fire({
                        icon: 'error',
                        title: '<small>Gagal!</small>',
                        text: 'Terjadi kesalahan saat menyimpan data.',
                        timer: 2500,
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
    body {
        background-color: #f8f9fa;
        margin: 0;
        padding: 0;
        height: 100vh;
    }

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

    .form-wrapper {
        display: flex;
        justify-content: center;
        align-items: flex-start;
        padding-top: 40px; /* diturunkan sedikit dari navbar */
        min-height: 100vh;
        margin-left: 200px; /* sama seperti dashboard */
    }

    @media (max-width: 768px) {
        .form-wrapper {
            margin-left: 180px;
            padding: 20px;
            padding-top: 60px;
        }
    }

    .card-form {
        width: 100%;
        max-width: 1000px;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
        border-radius: 20px;
    }

    .card-header {
        border-top-left-radius: 20px; 
        border-top-right-radius: 20px;
    }

    .form-control:focus, .form-select:focus {
        box-shadow: none;
        border-color: #86b7fe;
    }

    /* Tombol lebih dekat dengan kategori */
    .form-actions {
        margin-top: 15px; /* sedikit jarak dari kategori */
        display: flex;
        gap: 10px;
        justify-content: flex-start; /* tombol di sebelah kiri */
    }
</style>

<div class="form-wrapper">
    <div class="card card-form">
        <div class="card-header bg-success text-white">
            <h5 class="mb-0"><i class="bi bi-box-seam"></i> Tambah Barang</h5>
        </div>
        <div class="card-body">
            <form method="POST" class="mt-3">
                <div class="mb-3">
                    <label class="form-label">Nama Barang</label>
                    <input type="text" name="nama_barang" class="form-control" placeholder="Masukkan nama barang" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Stok</label>
                    <input type="number" name="stok" class="form-control" placeholder="Masukkan jumlah stok" min="0" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Harga Estimasi</label>
                    <input type="text" name="harga" id="harga" class="form-control" placeholder="Rp 100.000" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Kategori</label>
                    <select name="kategori" class="form-select" required>
                        <option value="">-- Pilih Kategori --</option>
                        <option value="Elektronik">Elektronik</option>
                        <option value="Sembako">Sembako</option>
                        <option value="Pakaian">Pakaian</option>
                        <option value="Peralatan">Peralatan</option>
                        <option value="Lainnya">Lainnya</option>
                    </select>
                </div>
                <div class="form-actions">
                    <a href="index.php" class="btn btn-success btn-sm">
                        <i class="bi bi-arrow-left"></i> Kembali
                    </a>
                    <button type="submit" class="btn btn-primary btn-sm">
                        <i class="bi bi-save2"></i> Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    // Format harga otomatis: Rp xxx.xxx
    document.getElementById('harga').addEventListener('input', function () {
        let input = this.value.replace(/[^\d]/g, '');
        if (input.length) {
            this.value = 'Rp ' + new Intl.NumberFormat('id-ID').format(input);
        } else {
            this.value = '';
        }
    });
</script>

<?php include '../includes/footer.php'; ?>
