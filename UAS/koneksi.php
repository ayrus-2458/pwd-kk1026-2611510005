<?php
// koneksi.php

$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_pendaftaran_seminar";

mysqli_report(MYSQLI_REPORT_OFF);

$koneksi = new mysqli($host, $user, $pass, $db);

if ($koneksi->connect_errno) {
  die("Koneksi database gagal (kode " . $koneksi->connect_errno . "): "
    . $koneksi->connect_error
    . "<br>Pastikan MySQL di Laragon sudah berjalan dan database '"
    . htmlspecialchars($db, ENT_QUOTES, "UTF-8")
    . "' sudah dibuat.");
}

$koneksi->set_charset("utf8mb4");
