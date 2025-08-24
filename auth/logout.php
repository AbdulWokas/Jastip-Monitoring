<?php
session_start();
session_destroy();

// Arahkan ke halaman utama di root folder
header("Location: /andalang-monitoring/index.php");
exit;
