<?php
session_start();
include '../config/koneksi.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $query = "DELETE FROM barang WHERE id_barang = '$id'";
    $result = mysqli_query($conn, $query);

    if ($result) {
        $_SESSION['hapus_sukses'] = true;
    }
}

header("Location: index.php");
exit;
?>
