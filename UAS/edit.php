<?php
session_start();
require_once "koneksi.php";

$id = (int) ($_GET["id"] ?? 0);

$stmt = $koneksi->prepare(
  "SELECT * FROM tbl_pendaftaran_seminar WHERE id = ?"
);

$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();
$data = $result->fetch_assoc();

if (!$data) {
  die("Data tidak ditemukan!");
}
?>

<h2>Edit Data Pendaftaran</h2>

<form action="update.php" method="POST">

  <input type="hidden" name="id"
    value="<?= (int) $data["id"] ?>">

  Nama:
  <input type="text" name="nama"
    value="<?= htmlspecialchars($data["nama"], ENT_QUOTES, "UTF-8") ?>"
    required>
  <br><br>

  Email:
  <input type="email" name="email"
    value="<?= htmlspecialchars($data["email"], ENT_QUOTES, "UTF-8") ?>"
    required>
  <br><br>

  Semester:
  <input type="number" name="semester"
    value="<?= (int) $data["semester"] ?>"
    min="1" max="14" required>
  <br><br>

  Tanggal:
  <input type="date" name="tanggal"
    value="<?= htmlspecialchars($data["tanggal"], ENT_QUOTES, "UTF-8") ?>"
    required>
  <br><br>

  Jenis Pesan:
  <select name="jenis_pesan">
    <option value="pertanyaan"
      <?= $data["jenis_pesan"] == "pertanyaan" ? "selected" : "" ?>>
      Pertanyaan
    </option>

    <option value="saran"
      <?= $data["jenis_pesan"] == "saran" ? "selected" : "" ?>>
      Saran
    </option>
  </select>
  <br><br>

  Minat:
  <input type="text" name="minat"
    value="<?= htmlspecialchars($data["minat"], ENT_QUOTES, "UTF-8") ?>">
  <br><br>

  Program Studi:
  <select name="prodi">
    <option value="SI" <?= $data["prodi"] == "SI" ? "selected" : "" ?>>
      Sistem Informasi
    </option>

    <option value="TI" <?= $data["prodi"] == "TI" ? "selected" : "" ?>>
      Teknik Informatika
    </option>
  </select>
  <br><br>

  Pesan:
  <textarea name="pesan" required><?= htmlspecialchars($data["pesan"], ENT_QUOTES, "UTF-8") ?></textarea>
  <br><br>

  <button type="submit">Simpan Perubahan</button>

</form>