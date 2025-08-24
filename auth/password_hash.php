<?php
$password_plain = "Admin123";
$password_hash = password_hash($password_plain, PASSWORD_DEFAULT);

echo $password_hash; // Simpan ini di kolom 'password' database
?>
