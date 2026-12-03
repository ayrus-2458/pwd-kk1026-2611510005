<?php
session_start();

require_once "koneksi.php";

// CREATE: Menyimpan data formulir ke database.
if ($_SERVER["REQUEST_METHOD"] === "POST") {

	$nama = trim($_POST["nama"] ?? "");
	$email = trim($_POST["email"] ?? "");
	$semesterForm = (int) ($_POST["semester"] ?? 0);
	$tanggal = trim($_POST["tanggal"] ?? "");
	$jenisPesan = trim($_POST["jenis_pesan"] ?? "");
	$minat = $_POST["minat"] ?? [];
	$prodi = trim($_POST["prodi"] ?? "");
	$pesan = trim($_POST["pesan"] ?? "");

	if (!is_array($minat)) {
		$minat = [];
	}

	// Validasi pilihan topik.
	$topikValid = ["HTML", "CSS"];

	if (
		empty($minat) ||
		count(array_diff($minat, $topikValid)) > 0
	) {
		$_SESSION["flash"] = "Pilih minimal satu topik yang valid!";
		header("Location: index.php#contact");
		exit;
	}

	$minat = implode(", ", $minat);

	// Validasi sederhana.
	if (
		$nama === "" ||
		!filter_var($email, FILTER_VALIDATE_EMAIL) ||
		$semesterForm < 1 ||
		$semesterForm > 14 ||
		$tanggal === "" ||
		$jenisPesan === "" ||
		$prodi === "" ||
		$pesan === ""
	) {
		$_SESSION["flash"] = "Data tidak valid!";
	} else {

		$sql = "INSERT INTO tbl_pendaftaran_seminar
                (nama, email, semester, tanggal,
                jenis_pesan, minat, prodi, pesan)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

		$stmt = $koneksi->prepare($sql);

		$stmt->bind_param(
			"ssisssss",
			$nama,
			$email,
			$semesterForm,
			$tanggal,
			$jenisPesan,
			$minat,
			$prodi,
			$pesan
		);

		if ($stmt->execute()) {
			$_SESSION["flash"] = "Data berhasil ditambahkan!";
		} else {
			$_SESSION["flash"] = "Data gagal ditambahkan!";
		}

		$stmt->close();
	}

	// PRG
	header("Location: index.php#contact");
	exit;
}

// READ: Mengambil seluruh data pendaftaran dari database.
$sqlRead = "SELECT * FROM tbl_pendaftaran_seminar ORDER BY id DESC";
$resultRead = $koneksi->query($sqlRead);

if (!$resultRead) {
	die("Gagal mengambil data: " . $koneksi->error);
}

// Mengamankan data sebelum ditampilkan kembali ke halaman HTML.
// P6: PHP dasar dan pemrograman sisi peladen
// Bagian 1: Variabel dan konstanta
$nim = "0344300002";
$namaMahasiswa = "Cantika Putih";
$programStudi = "SI";
$tahunAkademik = "2026/2027";
$semester = 4;
$ipk = 3.75;
$statusAktif = true;
$catatanTambahan = null;

const NAMA_MATA_KULIAH = "Pemrograman Web Dasar";
const PROFIL_GITHUB = "satpamal";

// Bagian 2: Operator
$batasSemester = 8;
$sisaSemester = $batasSemester - $semester;
$semesterValid = $semester >= 1 && $semester <= $batasSemester;
$statusSemester = ($semesterValid && $statusAktif) ? "Sesuai rentang" : "Perlu diperiksa";

// Bagian 3: Percabangan if-elseif-else
if ($semester < 3) {
	$keteranganSemester = "Semester awal";
} elseif ($semester <= 6) {
	$keteranganSemester = "Semester menengah";
} else {
	$keteranganSemester = "Semester akhir";
}

$namaProdi = ($programStudi == "SI") ? "Sistem Informasi" : (($programStudi == "TI") ? "Teknik Informatika" : "Lainnya");

// Bagian 4: Percabangan switch-case-default
switch ($programStudi) {
	case "SI":
		$fokusProgramStudi = "Sistem informasi dan proses bisnis";
		break;
	case "TI":
		$fokusProgramStudi = "Komputasi dan pengembangan perangkat lunak";
		break;
	default:
		$fokusProgramStudi = "Belum ditentukan";
}
?>
<!doctype html>
<html lang="id">

<head>
	<meta charset="UTF-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0" />
	<title>Profil Mahasiswa</title>
	<link rel="stylesheet" href="style.css" />
</head>

<body>
	<header>
		<div class="header-top">
			<h1>Profil Mahasiswa</h1>

			<button
				class="nav-toggle"
				id="navToggle"
				type="button"
				aria-label="Buka navigasi"
				aria-controls="navMenu"
				aria-expanded="false">
				&#9776;
			</button>
		</div>

		<nav>
			<ul id="navMenu">
				<li><a href="#home">Beranda</a></li>
				<li><a href="#about">Tentang</a></li>
				<li><a href="#contact">Kontak</a></li>
			</ul>
		</nav>
	</header>

	<main>
		<section id="home">
			<h2>Selamat Datang</h2>
			<p>Halo, saya <strong><?php echo $namaMahasiswa; ?></strong>. Saya sedang mempelajari matakuliah <strong><?php print NAMA_MATA_KULIAH; ?></strong> pada tahun akademik <?php echo $tahunAkademik; ?>.</p>

			<img src="img/foto-profil.jpg" alt="Foto profil Nama Mahasiswa" />
		</section>

		<section id="about">
			<h2>Tentang Saya</h2>

			<article>
				<h3>Profil Singkat</h3>
				<p>Program Studi: <?php echo $namaProdi . " (" . $programStudi . ")"; ?></p>
				<p>Fokus program studi: <?php echo $fokusProgramStudi; ?></p>
				<p>Status mahasiswa: <?php echo $statusAktif ? "Aktif" : "Tidak aktif"; ?></p>
				<p>Semester: <?php echo $semester . " (" . $keteranganSemester . ")"; ?></p>
				<p>Sisa semester hingga batas: <?php echo $sisaSemester; ?></p>
				<p>Pemeriksaan rentang semester: <?php echo $statusSemester; ?></p>
				<p>IPK: <?php echo number_format($ipk, 2, ',', '.'); ?></p>
				<p>Catatan tambahan: <?php echo $catatanTambahan === null ? "Belum ada" : $catatanTambahan; ?></p>

				<h3>Target Belajar (Perulangan for)</h3>
				<ol>
					<?php
					// Perulangan for tanpa array; materi larik dibahas pada P9.
					for ($i = 1; $i <= 5; $i++) {
						echo "<li>Target belajar ke-" . $i . ": ";
						switch ($i) {
							case 1:
								echo "Memahami sintaks dasar PHP.";
								break;
							case 2:
								echo "Menggunakan variabel dan konstanta.";
								break;
							case 3:
								echo "Menerapkan operator dan percabangan.";
								break;
							case 4:
								echo "Menggunakan perulangan for dan while.";
								break;
							default:
								echo "Belum dipetakan";
								break;
						}
						echo "</li>";
					}
					?>
				</ol>

				<h3>Semester (Perulangan while):</h3>
				<ol>
					<?php
					$nomorSemester = 1;
					while ($nomorSemester <= 3) {
						echo "<li>Semester " . $nomorSemester . "</li>";
						$nomorSemester++; // operator penugasan
					}
					?>
				</ol>
			</article>
		</section>

		<section id="contact">
			<h2>Kontak</h2>

			<?php if (isset($_SESSION["flash"])): ?>

				<p class="form-feedback">
					<?= htmlspecialchars($_SESSION["flash"], ENT_QUOTES, "UTF-8") ?>
				</p>

				<?php unset($_SESSION["flash"]); ?>

			<?php endif; ?>

			<p>
				Kunjungi
				<a target="_blank" href="https://github.com/<?= PROFIL_GITHUB ?>">profil GitHub saya</a>.
			</p>

			<form id="contactForm" class="js-contact-form" data-validation="contact" action="index.php" method="post" novalidate>
				<div class="form-group">
					<label for="nama">Nama Lengkap</label><br />

					<input
						class="input-form"
						type="text"
						id="nama"
						name="nama"
						placeholder="Masukkan nama lengkap"
						minlength="3"
						maxlength="50"
						required />
				</div>

				<div class="form-group">
					<label for="email">Email</label><br />

					<input class="input-form" type="email" id="email" name="email" placeholder="nama@email.com" required />
				</div>

				<div class="form-group">
					<label for="semester">Semester</label><br />

					<input class="input-form" type="number" id="semester" name="semester" min="1" max="14" required />
				</div>

				<div class="form-group">
					<label for="tanggal">Tanggal Kunjungan</label><br />

					<input class="input-form" type="date" id="tanggal" name="tanggal" required />
				</div>

				<div class="form-group">
					<p>Jenis Pesan</p>

					<input type="radio" id="pertanyaan" name="jenis_pesan" value="pertanyaan" required />
					<label for="pertanyaan">Pertanyaan</label>

					<input type="radio" id="saran" name="jenis_pesan" value="saran" />
					<label for="saran">Saran</label>
				</div>

				<div class="form-group">
					<p>Topik yang Diminati</p>

					<input type="checkbox" id="minat-html" name="minat[]" value="HTML" />
					<label for="minat-html">HTML</label>

					<input type="checkbox" id="minat-css" name="minat[]" value="CSS" />
					<label for="minat-css">CSS</label>
				</div>

				<div class="form-group">
					<label for="prodi">Program Studi</label><br />

					<select class="input-form" id="prodi" name="prodi" required>
						<option value="">-- Pilih Program Studi --</option>
						<option value="SI">Sistem Informasi</option>
						<option value="TI">Teknik Informatika</option>
					</select>
				</div>

				<div class="form-group">
					<label for="pesan">Pesan</label><br />

					<textarea
						class="input-form"
						id="pesan"
						name="pesan"
						maxlength="300"
						placeholder="Tulis pesan Anda"
						required></textarea>
				</div>

				<button type="submit">Kirim</button>
				<button type="reset">Batal</button>
				<p class="form-feedback" data-form-feedback aria-live="polite"></p>
			</form>

			<!-- READ: Menampilkan seluruh data pendaftaran -->
			<h3>Data Pendaftaran Seminar Teknologi</h3>

			<table border="1" cellpadding="8" cellspacing="0">

				<thead>
					<tr>
						<th>ID</th>
						<th>Nama</th>
						<th>Email</th>
						<th>Semester</th>
						<th>Tanggal</th>
						<th>Jenis Pesan</th>
						<th>Minat</th>
						<th>Program Studi</th>
						<th>Pesan</th>
						<th>Aksi</th>
					</tr>
				</thead>

				<tbody>

					<?php while ($row = $resultRead->fetch_assoc()): ?>

						<tr>

							<td>
								<?= (int) $row["id"] ?>
							</td>

							<td>
								<?= htmlspecialchars($row["nama"], ENT_QUOTES, "UTF-8") ?>
							</td>

							<td>
								<?= htmlspecialchars($row["email"], ENT_QUOTES, "UTF-8") ?>
							</td>

							<td>
								<?= (int) $row["semester"] ?>
							</td>

							<td>
								<?= htmlspecialchars($row["tanggal"], ENT_QUOTES, "UTF-8") ?>
							</td>

							<td>
								<?= htmlspecialchars($row["jenis_pesan"], ENT_QUOTES, "UTF-8") ?>
							</td>

							<td>
								<?= htmlspecialchars($row["minat"] ?? "", ENT_QUOTES, "UTF-8") ?>
							</td>

							<td>
								<?= htmlspecialchars($row["prodi"], ENT_QUOTES, "UTF-8") ?>
							</td>

							<td>
								<?= nl2br(htmlspecialchars($row["pesan"], ENT_QUOTES, "UTF-8")) ?>
							</td>

							<td>

								<!-- UPDATE: Tombol Edit -->
								<a href="edit.php?id=<?= (int) $row["id"] ?>">
									Edit
								</a>

								<br><br>

								<!-- DELETE: Tombol Hapus -->
								<form action="hapus.php" method="POST"
									onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?');">

									<input type="hidden" name="id"
										value="<?= (int) $row["id"] ?>">

									<button type="submit">
										Hapus
									</button>

								</form>

							</td>

						</tr>

					<?php endwhile; ?>

				</tbody>

			</table>

		</section>
	</main>

	<footer>
		<p>&copy; <?= date("Y") ?> <?php echo $namaMahasiswa; ?> [<?= $nim ?>]</p>
	</footer>
	<script src="script.js"></script>
</body>

</html>