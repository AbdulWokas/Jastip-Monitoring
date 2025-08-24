<?php 
$title = "Dashboard"; 
session_start(); 
if (!isset($_SESSION['login'])) {     
    header("Location: auth/login.php");     
    exit; 
} 
include 'includes/header.php'; 
include 'includes/navbar.php'; 
include 'config/koneksi.php';  

// Ambil data ringkasan
$jumlah_barang = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM barang"))['total']; 
$total_penjualan = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(jumlah) AS total FROM penjualan"))['total'] ?? 0;  

// Ambil nama admin dari session
$admin_name = $_SESSION['username'] ?? 'Admin'; 
?> 

<style>
  html, body {
    background: linear-gradient(135deg, #ffffffff, #ffffffff); /* gradasi merah */
    min-height: 100vh;
    margin: 0;
    padding: 0;
    font-family: Arial, sans-serif;
  }

  .content-wrapper {
    margin-left: 235px; /* sesuai lebar sidebar */
    height: 100vh;
    padding: 20px;
    display: flex;
    flex-direction: column;
  }

  @media (max-width: 768px) {
    .content-wrapper {
      margin-left: 180px;
      padding: 15px;
    }
  }

  .dashboard-content {
    display: flex;
    flex-direction: column;
    gap: 30px;
    align-items: center;
    margin-top: 20px;
  }

  .greeting {
    font-size: 1.4rem;
    font-weight: bold;
    color: #1e3c72;
  }

  /* Card custom warna sesuai hero */
  .card-custom {
    background: linear-gradient(90deg, #1e3c72, #2a5298);
    color: #fff;
    border: none;
    border-radius: 15px;
    transition: transform .2s ease;
  }

  .card-custom:hover {
    transform: translateY(-5px);
    box-shadow: 0 6px 18px rgba(0,0,0,0.25);
  }

  .card-custom h6 {
    margin-top: 10px;
    font-weight: 500;
  }

  .card-custom h4 {
    font-weight: bold;
    font-size: 2rem;
  }
</style>

<div class="content-wrapper">
  <div class="greeting">Hi, <?= htmlspecialchars($admin_name) ?> 👋</div>

  <div class="dashboard-content">
   <!-- Hero Section -->
    <div class="hero-section py-4 text-white rounded shadow-sm text-center"
        style="background: linear-gradient(90deg, #1e3c72, #2a5298); width: 100%;">
        <h1 class="fs-3 fw-bold mb-1">Selamat Datang di Andalang Jastip Monitoring</h1>
        <small>Pantau barang & penjualan jastip kamu dengan mudah dan efisien</small>
    </div>

    <!-- Ringkasan -->
    <div class="row justify-content-center text-center g-4 w-100">
      <!-- Kartu Jumlah Barang -->
      <div class="col-md-5">
        <div class="card card-custom shadow-sm">
          <div class="card-body">
            <i class="bi bi-box-seam display-5"></i>
            <h6>Jumlah Barang</h6>
            <h4><?= $jumlah_barang ?></h4>
          </div>
        </div>
      </div>

      <!-- Kartu Total Penjualan -->
      <div class="col-md-5">
        <div class="card card-custom shadow-sm">
          <div class="card-body">
            <i class="bi bi-cart-check display-5"></i>
            <h6>Total Penjualan</h6>
            <h4><?= $total_penjualan ?></h4>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<?php include 'includes/footer.php'; ?> 
