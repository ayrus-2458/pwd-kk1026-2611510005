<?php
session_start();
require_once "koneksi.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

  $id = (int) ($_POST["id"] ?? 0);

  if ($id <= 0) {
    $_SESSION["flash"] = "ID tidak valid!";
  } else {

    $stmt = $koneksi->prepare(
      "DELETE FROM tbl_pendaftaran_seminar WHERE id = ?"
    );

    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
      $_SESSION["flash"] = "Data berhasil dihapus!";
    } else {
      $_SESSION["flash"] = "Data gagal dihapus!";
    }

    $stmt->close();
  }

  header("Location: index.php#contact");
  exit;
}

header("Location: index.php");
exit;
