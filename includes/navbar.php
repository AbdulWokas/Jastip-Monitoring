<?php
// navbar.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$admin_name = $_SESSION['username'] ?? 'Admin';
$current = basename($_SERVER['PHP_SELF']);
?>

<style>
  /* Sidebar putih modern */
  .sidebar {
    position: fixed;
    top: 0;
    left: 0;
    height: 100%;
    width: 220px;
    background-color: #ffffff;
    color: #6c757d;
    overflow-y: auto;
    padding-top: 20px;
    display: flex;
    flex-direction: column;
    justify-content: flex-start;
    border-right: 1px solid #dee2e6;
  }

  /* Sidebar header */
  .sidebar-header {
    text-align: center;
    padding: 15px 10px;
  }

  .sidebar-header img {
    width: 80px;
    height: 80px;
    margin-bottom: 5px;
  }

  .sidebar-header span {
    display: block;
    font-size: 14px;
    font-weight: bold;
    color: #050505;
  }

  /* Menu item */
  .sidebar .nav-link {
    display: flex;
    align-items: center;
    font-size: 15px;
    padding: 8px 15px;
    border-radius: 4px;
    color: #1c1d1d;
    margin-bottom: 4px;
    transition: all 0.2s ease-in-out;
  }

  /* Ikon dalam kotak */
  .sidebar .nav-link i {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 34px;
    height: 34px;
    border-radius: 8px;
    background-color: #f0f2f5;
    font-size: 18px;
    margin-right: 10px;
    color: #6c7175;
    transition: all 0.2s ease-in-out;
  }

  /* Aktif (sudah diklik) */
  .sidebar .nav-link.active {
    background-color: transparent;
    color: #1613ccff;
    font-weight: 500;
  }

  .sidebar .nav-link.active i {
    background-color: #1613ccff;
    color: #fff;
  }

  /* Hover hanya untuk menu yang aktif */
  .sidebar .nav-link.active:hover i {
    background-color: #1613ccff;
    color: #fff;
  }
  .sidebar .nav-link:hover {
    color: #1613ccff;
  }

    /* Khusus logout */
  .nav-link.logout {
    color: #dc3545; /* merah */
  }

  .nav-link.logout i {
    color: #dc3545;
  }

  .nav-link.logout:hover {
    color: #dc3545;
  }

  .nav-link.logout:hover i {
    background-color: #dc3545;
    color: #fff;
  }

  /* Konten utama geser ke kanan */
  .content {
    margin-left: 220px;
    padding: 20px;
  }

  @media (max-width: 768px) {
    .sidebar {
      width: 180px;
    }
    .content {
      margin-left: 180px;
    }
  }
</style>

<!-- Sidebar -->
<div class="sidebar">
  <!-- Header logo -->
  <div class="sidebar-header">
    <img src="/andalang-monitoring/assets/img/logo.png" alt="Logo">
    <span>Andalang Jastip Monitoring</span>
  </div>

  <ul class="nav nav-pills flex-column">
    <li class="nav-item">
      <a class="nav-link <?= $current == 'dashboard.php' ? 'active' : '' ?>" href="/andalang-monitoring/dashboard.php">
        <i class="bi bi-house-door"></i> Dashboard
      </a>
    </li>
    <li class="nav-item">
      <a class="nav-link <?= $current == 'index.php' && strpos($_SERVER['REQUEST_URI'], '/barang/') !== false ? 'active' : '' ?>" href="/andalang-monitoring/barang/index.php">
        <i class="bi bi-box-seam"></i> Barang
      </a>
    </li>
    <li class="nav-item">
      <a class="nav-link <?= $current == 'index.php' && strpos($_SERVER['REQUEST_URI'], '/penjualan/') !== false ? 'active' : '' ?>" href="/andalang-monitoring/penjualan/index.php">
        <i class="bi bi-cart4"></i> Penjualan
      </a>
    </li>
    <li class="nav-item">
      <a class="nav-link <?= $current == 'laporan.php' ? 'active' : '' ?>" href="/andalang-monitoring/barang/laporan.php">
        <i class="bi bi-file-earmark-text"></i> Laporan
      </a>
    </li>
    <li class="nav-item">
      <a class="nav-link <?= $current == 'grafik.php' ? 'active' : '' ?>" href="/andalang-monitoring/grafik.php">
        <i class="bi bi-bar-chart-line"></i> Grafik
      </a>
    </li>
    <li class="nav-item">
      <a class="nav-link <?= $current == 'notifikasi_stok.php' ? 'active' : '' ?>" href="/andalang-monitoring/barang/notifikasi_stok.php">
        <i class="bi bi-exclamation-triangle"></i> Notifikasi Stok
      </a>
    </li>
    <li class="nav-item">
      <a class="nav-link <?= $current == 'log_aktivitas.php' ? 'active' : '' ?>" href="/andalang-monitoring/penjualan/log_aktivitas.php">
        <i class="bi bi-clock-history"></i> Log Aktivitas
      </a>
    </li>

    <li class="nav-item">
      <a class="nav-link logout" href="/andalang-monitoring/auth/logout.php">
        <i class="bi bi-box-arrow-right"></i> Logout
      </a>
    </li>
  </ul>
</div>

<!-- Bootstrap Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
