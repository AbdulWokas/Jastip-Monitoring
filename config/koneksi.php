<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_monitoring";

$conn = mysqli_connect($host, $user, $pass, $db);
$koneksi = $conn; // alias tambahan

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
function catat_log($koneksi, $username, $aktivitas) {
    $waktu = date('Y-m-d H:i:s');
    $query = "INSERT INTO log_aktivitas (username, aktivitas, waktu) 
              VALUES ('$username', '$aktivitas', '$waktu')";
    mysqli_query($koneksi, $query);
}


?>
