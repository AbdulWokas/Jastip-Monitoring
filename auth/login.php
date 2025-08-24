<?php
$title = "Form Login";
session_start();
include '../config/koneksi.php';
include '../includes/header.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = htmlspecialchars($_POST['username']);
    $password = htmlspecialchars($_POST['password']);

    $query = "SELECT * FROM user WHERE username = '$username' AND password = '$password'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) == 1) {
        $_SESSION['login'] = true;
        $_SESSION['username'] = $username;
        header("Location: ../dashboard.php");
        exit;
    } else {
        $error = "Username atau password salah!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Login - Andalang Monitoring</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(135deg, #4e54c8, #8f94fb);
      min-height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      font-family: 'Segoe UI', sans-serif;
      animation: fadeIn 0.8s ease-in-out;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }

    .login-box {
      background-color: white;
      padding: 40px 30px;
      border-radius: 20px;
      box-shadow: 0 12px 30px rgba(0, 0, 0, 0.2);
      width: 90%;
      max-width: 325px;
      position: relative;
      text-align: center;
    }

    .login-box .icon-profile {
      font-size: 60px;
      color: #9a9aa1ff;
      margin-bottom: 10px;
      animation: fadeIn 1s;
    }

    .login-box h3 {
      font-weight: bold;
      color: #333;
      margin-bottom: 25px;
    }

    .form-control {
      padding-left: 40px;
      border-radius: 10px;
      transition: all 0.3s ease;
    }

    .form-control:focus {
      border-color: #4e54c8;
      box-shadow: 0 0 0 0.2rem rgba(78, 84, 200, 0.25);
    }

    .form-icon {
      position: absolute;
      top: 75%;
      left: 15px;
      transform: translateY(-50%);
      color: #6c757d;
    }

    .toggle-password {
      position: absolute;
      right: 15px;
      top: 75%;
      transform: translateY(-50%);
      cursor: pointer;
      color: #6c757d;
    }

    .btn-primary {
      background: #4e54c8;
      border: none;
      border-radius: 15px;
      font-weight: bold;
      transition: background 0.3s ease;
    }

    .btn-primary:hover {
      background: #3e41b2;
    }

    .position-relative {
      margin-bottom: 20px;
    }
  </style>
</head>
<body>

<div class="login-box">
  <div class="icon-profile mb-2">
    <i class="bi bi-person-circle"></i>
  </div>

  <h3>Login</h3>

  <?php if ($error): ?>
    <div class="alert alert-danger d-flex align-items-center" role="alert">
      <i class="bi bi-exclamation-circle-fill me-2"></i>
      <?= $error ?>
    </div>
  <?php endif; ?>

  <form method="POST" novalidate>
    <div class="position-relative text-start">
      <label for="username" class="form-label">Username</label>
      <i class="bi bi-person-fill form-icon"></i>
      <input type="text" name="username" id="username" class="form-control" required autofocus>
    </div>

    <div class="position-relative text-start">
      <label for="password" class="form-label">Password</label>
      <i class="bi bi-lock-fill form-icon"></i>
      <input type="password" name="password" id="password" class="form-control" required>
      <i class="bi bi-eye-slash toggle-password" id="togglePassword" title="Tampilkan/Sembunyikan Password"></i>
    </div>

    <button type="submit" class="btn btn-primary w-100">LogIn</button>
  </form>
</div>

<script>
  const togglePassword = document.getElementById('togglePassword');
  const password = document.getElementById('password');

  togglePassword.addEventListener('click', function () {
    const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
    password.setAttribute('type', type);
    this.classList.toggle('bi-eye');
    this.classList.toggle('bi-eye-slash');
  });
</script>

</body>
</html>
