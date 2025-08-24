<?php
session_start();
$title = "Data Barang";
include '../config/koneksi.php';
include '../includes/header.php';
include '../includes/navbar.php';

$query = "SELECT * FROM barang";
$result = mysqli_query($conn, $query);
?>

<style>
  body {
    background: linear-gradient(to right, #ce0c56e7, #FF8C00, #40E0D0);
  }

  /* Area konten agar tidak menutupi menu */
  .main-content {
    margin-left: 240px; /* jarak dari sidebar */
    padding: 20px;
    margin-top: 30px;   /* jarak dari navbar */
  }

  @media (max-width: 768px) {
    .main-content {
      margin-left: 180px;
      margin-top: 70px;
      padding: 15px;
    }
  }

  .card-elegant {
    background: #ffffffab;
    border-radius: 10px;
    padding: 15px;
    border-left: 5px solid #5dade2;
    box-shadow: 0 2px 8px rgba(0,0,0,0.08);
    height: 220px;
  }

  .card-elegant:nth-child(4n+1) { border-left-color: #5dade2; }
  .card-elegant:nth-child(4n+2) { border-left-color: #f7c55f; }
  .card-elegant:nth-child(4n+3) { border-left-color: #58d68d; }
  .card-elegant:nth-child(4n+4) { border-left-color: #af7ac5; }

  .card-title {
    font-size: 1.1rem;
    font-weight: 600;
    color: #080808ff;
    margin-bottom: 0.4rem;
  }

  .badge-stok {
    font-size: 0.85rem;
    padding: 4px 9px;
    border-radius: 20px;
    font-weight: 600;
  }

  .badge-stok.habis { background-color: #e74c3c; color: white; }
  .badge-stok.tersedia { background-color: #27ae60; color: white; }

  .harga-barang {
    color: #2471a3;
    font-weight: bold;
    font-size: 0.99rem;
  }

  .btn-edit, .btn-delete {
    font-size: 0.9rem;
    padding: 4px 8px;
    border-radius: 5px;
  }

  .btn-edit {
    background-color: #f1c40f;
    border: none;
    color: #fff;
  }

  .btn-edit:hover {
    background-color: #d4ac0d;
    color: #1f618d;
  }

  .btn-delete {
    background-color: #dc3545;
    border: none;
    color: white;
  }

  .btn-delete:hover {
    background-color: #c82333;
    color: #d4ac0d;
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

  h2.text-elegant {
    color: #fff;
    font-weight: 700;
  }

  /* SweetAlert2 kecil dan elegan */
  .swal2-popup {
    font-size: 0.85rem !important;
    padding: 1.2em !important;
    width: 280px !important;
    border-radius: 10px !important;
  }

  .swal2-title {
    font-size: 1.1rem !important;
    margin-bottom: 0.5em;
  }

  .swal2-html-container {
    font-size: 0.85rem !important;
  }

  .swal2-icon {
    transform: scale(0.6);
  }

  .swal2-confirm,
  .swal2-cancel {
    font-size: 0.7rem !important;
    padding: 4px 10px !important;
    border-radius: 6px !important;
  }
</style>

<div class="main-content">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="text-elegant bi bi-box-seam"> Daftar Barang</h2>
    <a href="tambah.php" class="btn btn-add shadow-sm">
      <i class="bi bi-plus-circle me-1"></i> Tambah Barang
    </a>
  </div>

  <div class="row g-4">
    <?php while ($row = mysqli_fetch_assoc($result)) : ?>
      <div class="col-md-6 col-lg-4 col-xl-3">
        <div class="card-elegant h-100">
          <div class="d-flex flex-column justify-content-between h-100">
            <div>
              <h5 class="card-title"><?= htmlspecialchars($row['nama_barang']) ?></h5>
              <p class="mb-1">
                Stok:
                <?php if ($row['stok'] > 0) : ?>
                  <span class="badge-stok tersedia"><?= $row['stok'] ?></span>
                <?php else : ?>
                  <span class="badge-stok habis">Habis</span>
                <?php endif; ?>
              </p>
              <p class="harga-barang">
                Rp <?= number_format($row['harga'], 0, ',', '.') ?>
              </p>
            </div>
            <div class="content-between">
              <a href="edit.php?id=<?= $row['id_barang'] ?>" class="btn btn-edit btn-sm">
                <i class="bi bi-pencil-square me-1"></i> Edit
              </a>
              <button class="btn btn-delete btn-sm btn-hapus" data-id="<?= $row['id_barang'] ?>">
                <i class="bi bi-trash me-1"></i> Hapus
              </button>
            </div>
          </div>
        </div>
      </div>
    <?php endwhile; ?>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<?php if (isset($_SESSION['hapus_sukses'])): ?>
<script>
Swal.fire({
  icon:'success',
  title:'Berhasil!',
  text:'Daftar Barang Berhasil di Hapus.',
  customClass:{
    popup:'small-swal',
    icon:'small-icon',
    title:'small-title',
    confirmButton:'small-button'
  }
});
</script>
<?php unset($_SESSION['hapus_sukses']); ?>
<?php endif; ?>

<script>
document.addEventListener("DOMContentLoaded", function () {
  const tombolHapus = document.querySelectorAll(".btn-hapus");

  tombolHapus.forEach(button => {
    button.addEventListener("click", function () {
      const id = this.getAttribute("data-id");

      Swal.fire({
        title: 'Yakin hapus data?',
        html: 'Data tidak bisa dikembalikan!',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Ya, hapus!',
        cancelButtonText: 'Batal'
      }).then((result) => {
        if (result.isConfirmed) {
          window.location.href = "hapus.php?id=" + id;
        }
      });
    });
  });
});
</script>

<?php include '../includes/footer.php'; ?>
