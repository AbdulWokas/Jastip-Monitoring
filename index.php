<?php
$title = "Landing Page";
include 'includes/header.php';

session_start();
if (isset($_SESSION['login'])) {
    header("Location: dashboard.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Monitoring Stok Barang</title>

  <!-- Bootstrap CSS & Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    html {
      scroll-behavior: smooth;
    }

    body {
      background: linear-gradient(to right, #0ABFBC, #FC354C);
    }

    /* Navbar */
    .navbar {
      background: #198754;
      box-shadow: 0 2px 8px rgba(0,0,0,0.05);
    }

    .navbar-brand {
      font-weight: bold;
      color: #fff !important;
    }

    .nav-link {
      color: #fff !important;
      font-weight: 500;
      position: relative;
      transition: color 0.3s ease;
    }

    .nav-link::after {
      content: "";
      position: absolute;
      width: 0%;
      height: 3px;
      left: 0;
      bottom: -5px;
      background: #f8bf03;
      transition: width 0.3s ease;
      border-radius: 2px;
    }

    .nav-link:hover::after {
      width: 100%;
    }

    .nav-link.active {
      color: #f8bf03 !important;
    }

    .nav-link.active::after {
      width: 100%;
    }

    /* Section style */
    .hero,
    .features,
    .contact {
      min-height: 100vh;
      display: flex;
      align-items: center;
    }

    .hero {
      background: linear-gradient(to right, #0ABFBC, #FC354C);
      color: white;
      padding: 100px 20px;
      text-align: center;
    }

    .hero img {
      width: 160px;
      margin-bottom: 20px;
      margin-top: -40px;
      animation: fadeInDown 1s ease-out;
    }

    @keyframes fadeInDown {
      0% { opacity: 0; transform: translateY(-40px); }
      100% { opacity: 1; transform: translateY(0); }
    }

    .hero h1 {
      font-size: 3rem;
      font-weight: bold;
    }

    .hero p {
      font-size: 1.2rem;
      margin-bottom: 30px;
    }

    .btn-login {
      font-weight: 600;
      font-size: 1rem;
      padding: 12px 30px;
      border-radius: 50px;
      background-color: white;
      color: #2575fc;
      transition: all 0.3s ease;
    }

    .btn-login:hover {
      background-color: #e9ecef;
      color: #6a11cb;
    }

    .features {
      background: linear-gradient(135deg, #1e8fff, #b22222);
      padding: 60px 20px;
    }

    .feature-box {
      text-align: center;
      padding: 30px;
      border-radius: 12px;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
      background: rgba(255, 255, 255, 0.1);
      backdrop-filter: blur(10px);
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
      color: #e9ecef;
    }

    .feature-box:hover {
      transform: translateY(-12px) scale(1.03);
      box-shadow: 0 8px 25px rgba(0, 0, 0, 0.3);
    }

    .feature-box i {
      font-size: 2.5rem;
      color: #ffffff;
      margin-bottom: 15px;
    }

    /* Contact Section */
    #kontak {
      background: linear-gradient(135deg, #1e8fff, #b22222);
      padding: 60px 20px;
    }

    .kontak-card {
      background: rgba(255, 255, 255, 0.1);
      border-radius: 16px;
      backdrop-filter: blur(10px);
      box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
      color: white;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
      min-height: 200px;
    }

    .kontak-card:hover {
      transform: translateY(-8px);
      box-shadow: 0 12px 28px rgba(0, 0, 0, 0.3);
    }

    .kontak-card i {
      font-size: 3rem;
      display: block;
      margin-bottom: 10px;
    }

    /* Warna Icon Sosial Media */
    .icon-whatsapp { color: #25D366; }
    .icon-facebook { color: #1877F2; }
    .icon-instagram { 
      background: radial-gradient(circle at 30% 107%, #fdf497 0%, #fdf497 5%, #fd5949 45%, #d6249f 60%, #285AEB 90%);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
    }
    .icon-email { color: #EA4335; }
    .icon-location { color: #FF9800; }

    footer {
      background-color: #198754;
      color: white;
      padding: 20px;
      text-align: center;
    }
  </style>
</head>
<body data-bs-spy="scroll" data-bs-target="#navbarNav" data-bs-offset="70" tabindex="0">

  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg sticky-top">
    <div class="container">
      <a class="navbar-brand" href="#">Jastip</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
        <ul class="navbar-nav">
          <li class="nav-item">
            <a class="nav-link active" href="#beranda">Beranda</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#fitur">Fitur</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#kontak">Kontak</a>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Hero Section -->
  <section id="beranda" class="hero">
    <div class="container">
      <img src="assets/img/jastip.png" alt="Logo Jastip">
      <h1><i class="bi bi-graph-up-arrow me-2"></i>Monitoring Stok Barang</h1>
      <p>Solusi cerdas untuk melacak, mengelola, dan memantau stok barang secara real-time.</p>
      <a href="auth/login.php" class="btn btn-login"><i class="bi bi-box-arrow-in-right me-1"></i> Masuk Sekarang</a>
    </div>
  </section>

  <!-- Features Section -->
  <section id="fitur" class="features">
    <div class="container">
      <h2 class="text-center mb-5 fw-bold text-white">Kenapa Memilih Kami?</h2>
      <div class="row g-4">
        <div class="col-md-4">
          <div class="feature-box">
            <i class="bi bi-box-seam"></i>
            <h5 class="mt-3">Manajemen Barang</h5>
            <p>Kelola daftar stok barang masuk dan keluar dengan efisien.</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="feature-box">
            <i class="bi bi-bar-chart-line"></i>
            <h5 class="mt-3">Grafik Stok</h5>
            <p>Analisis stok dalam bentuk grafik untuk memudahkan pemantauan.</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="feature-box">
            <i class="bi bi-bell-fill"></i>
            <h5 class="mt-3">Notifikasi Stok</h5>
            <p>Dapatkan peringatan otomatis jika stok hampir habis.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Contact Section -->
  <section id="kontak" class="contact py-5">
    <div class="container">
      <h2 class="text-center text-white fw-bold mb-5">Kontak Kami</h2>
      <div class="row justify-content-center g-4">
        <!-- WhatsApp -->
        <div class="col-md-3 col-sm-6">
          <div class="kontak-card text-center p-4">
            <i class="bi bi-whatsapp icon-whatsapp"></i>
            <h5 class="mt-3 fw-bold">WhatsApp</h5>
            <p class="mb-0">
              <a href="https://wa.me/628570847635" target="_blank" class="text-white text-decoration-none">
                +62 8570847635
              </a>
            </p>
          </div>
        </div>
        <!-- Facebook -->
        <div class="col-md-3 col-sm-6">
          <div class="kontak-card text-center p-4">
            <i class="bi bi-facebook icon-facebook"></i>
            <h5 class="mt-3 fw-bold">Facebook</h5>
            <p class="mb-0">
              <a href="https://www.facebook.com/andalang.jastip.5" target="_blank" class="text-white text-decoration-none">
                Andalang Jastip
              </a>
            </p>
          </div>
        </div>
        <!-- Instagram -->
        <div class="col-md-3 col-sm-6">
          <div class="kontak-card text-center p-4">
            <i class="bi bi-instagram icon-instagram"></i>
            <h5 class="mt-3 fw-bold">Instagram</h5>
            <p class="mb-0">
              <a href="https://instagram.com/andalang_jastip" target="_blank" class="text-white text-decoration-none">
                @andalangjastip
              </a>
            </p>
          </div>
        </div>
        <!-- Email -->
        <div class="col-md-3 col-sm-6">
          <div class="kontak-card text-center p-4">
            <i class="bi bi-envelope-fill icon-email"></i>
            <h5 class="mt-3 fw-bold">Email</h5>
            <p class="mb-0">support@andalangjastip.com</p>
          </div>
        </div>
        <!-- Alamat -->
        <div class="col-md-5">
          <div class="kontak-card text-center p-4">
            <i class="bi bi-geo-alt-fill icon-location"></i>
            <h5 class="mt-3 fw-bold">Alamat</h5>
            <p class="mb-0">Jl. Limumir, Lorong Cengkeh No.153, <br>Bula SBT</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Footer -->
  <footer>
    &copy; Monitoring Stok Barang Andalang Jastip - All rights reserved <?= date('Y') ?> 
  </footer>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
