<?php
session_start();
require_once "koneksi.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

  $id = (int) ($_POST["id"] ?? 0);
  $nama = trim($_POST["nama"] ?? "");
  $email = trim($_POST["email"] ?? "");
  $semester = (int) ($_POST["semester"] ?? 0);
  $tanggal = trim($_POST["tanggal"] ?? "");
  $jenisPesan = trim($_POST["jenis_pesan"] ?? "");
  $minat = trim($_POST["minat"] ?? "");
  $prodi = trim($_POST["prodi"] ?? "");
  $pesan = trim($_POST["pesan"] ?? "");

  if (
    $id <= 0 ||
    $nama === "" ||
    !filter_var($email, FILTER_VALIDATE_EMAIL) ||
    $semester < 1 ||
    $semester > 14 ||
    $tanggal === "" ||
    $jenisPesan === "" ||
    $prodi === "" ||
    $pesan === ""
  ) {
    $_SESSION["flash"] = "Data tidak valid!";
    header("Location: index.php#contact");
    exit;
  }

  $sql = "UPDATE tbl_pendaftaran_seminar
            SET nama=?, email=?, semester=?, tanggal=?,
            jenis_pesan=?, minat=?, prodi=?, pesan=?
            WHERE id=?";

  $stmt = $koneksi->prepare($sql);

  $stmt->bind_param(
    "ssisssssi",
    $nama,
    $email,
    $semester,
    $tanggal,
    $jenisPesan,
    $minat,
    $prodi,
    $pesan,
    $id
  );

  if ($stmt->execute()) {
    $_SESSION["flash"] = "Data berhasil diperbarui!";
  } else {
    $_SESSION["flash"] = "Data gagal diperbarui!";
  }

  $stmt->close();

  header("Location: index.php#contact");
  exit;
}
