
<?php
require_once 'Mahasiswa.php';

$mahasiswa = new Mahasiswa();
$pesan = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nim = trim($_POST["nim"]);
    $nama = trim($_POST["nama"]);
    $program_studi = trim($_POST["program_studi"]);
    $semester = (int) $_POST["semester"];

    if (empty($nim) || empty($nama) || empty($program_studi)) {
        $pesan = "Semua data wajib diisi!";
    } elseif (!preg_match("/^[0-9]+$/", $nim)) {
        $pesan = "NIM harus berupa angka!";
    } elseif ($semester < 1 || $semester > 14) {
        $pesan = "Semester harus antara 1 sampai 14!";
    } else {
        if ($mahasiswa->tambahMahasiswa($nim, $nama, $program_studi, $semester)) {
            header("Location: index.php");
            exit;
        } else {
            $pesan = "Gagal menambahkan mahasiswa. Periksa apakah NIM sudah digunakan.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tambah Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container mt-5">
    <div class="card shadow p-4">
        <h3 class="mb-4">Tambah Data Mahasiswa</h3>

        <?php if ($pesan != ""): ?>
            <div class="alert alert-danger">
                <?= htmlspecialchars($pesan) ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <div class="mb-3">
                <label class="form-label">NIM</label>
                <input type="text" name="nim" class="form-control"
                       placeholder="Masukkan NIM" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Nama Mahasiswa</label>
                <input type="text" name="nama" class="form-control"
                       placeholder="Masukkan nama mahasiswa" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Program Studi</label>
                <input type="text" name="program_studi" class="form-control"
                       placeholder="Masukkan program studi" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Semester</label>
                <input type="number" name="semester" class="form-control"
                       min="1" max="14" placeholder="Masukkan semester" required>
            </div>

            <button type="submit" class="btn btn-success">Simpan</button>
            <a href="index.php" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>

</body>
</html>
