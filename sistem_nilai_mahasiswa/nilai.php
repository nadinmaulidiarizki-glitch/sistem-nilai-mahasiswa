
<?php
require_once 'Mahasiswa.php';

$data = new Mahasiswa();

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$mahasiswa = $data->detailMahasiswa($id);

if (!$mahasiswa) {
    die("Data mahasiswa tidak ditemukan. <a href='index.php'>Kembali</a>");
}

$pesan = "";
$nilai = $data->ambilNilai($id);

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $tugas = $_POST['nilai_tugas'];
    $uts = $_POST['nilai_uts'];
    $uas = $_POST['nilai_uas'];

    if (
        $tugas === "" || $uts === "" || $uas === "" ||
        !is_numeric($tugas) || !is_numeric($uts) || !is_numeric($uas)
    ) {
        $pesan = "Semua nilai wajib diisi dengan angka!";
    } elseif (
        $tugas < 0 || $tugas > 100 ||
        $uts < 0 || $uts > 100 ||
        $uas < 0 || $uas > 100
    ) {
        $pesan = "Nilai harus berada di antara 0 sampai 100!";
    } else {

        $tugas = (float) $tugas;
        $uts = (float) $uts;
        $uas = (float) $uas;

        // Menghitung nilai akhir
        $akhir = ($tugas * 0.30) + ($uts * 0.30) + ($uas * 0.40);

        // Menentukan nilai huruf
        switch (true) {
            case ($akhir >= 85):
                $huruf = "A";
                break;
            case ($akhir >= 75):
                $huruf = "B";
                break;
            case ($akhir >= 65):
                $huruf = "C";
                break;
            case ($akhir >= 50):
                $huruf = "D";
                break;
            default:
                $huruf = "E";
                break;
        }

        // Menentukan keterangan kelulusan
        if ($akhir >= 60) {
            $keterangan = "Lulus";
        } else {
            $keterangan = "Tidak Lulus";
        }

        if ($data->simpanNilai(
            $id, $tugas, $uts, $uas, $akhir, $huruf, $keterangan
        )) {
            $pesan = "Nilai berhasil disimpan!";
            $nilai = $data->ambilNilai($id);
        } else {
            $pesan = "Gagal menyimpan nilai!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Input Nilai Mahasiswa</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container mt-5">

    <div class="card shadow p-4">
        <h3 class="mb-4">Input Nilai Mahasiswa</h3>

        <div class="alert alert-info">
            <strong>Nama:</strong>
            <?= htmlspecialchars($mahasiswa['nama']); ?><br>

            <strong>NIM:</strong>
            <?= htmlspecialchars($mahasiswa['nim']); ?><br>

            <strong>Program Studi:</strong>
            <?= htmlspecialchars($mahasiswa['program_studi']); ?>
        </div>

        <?php if ($pesan != ""): ?>
            <div class="alert alert-info">
                <?= htmlspecialchars($pesan); ?>
            </div>
        <?php endif; ?>

        <form method="POST">

            <div class="mb-3">
                <label class="form-label">Nilai Tugas (30%)</label>
                <input type="number" name="nilai_tugas"
                       class="form-control" min="0" max="100"
                       step="0.01" required
                       value="<?= htmlspecialchars($nilai['nilai_tugas'] ?? '') ?>">
            </div>

            <div class="mb-3">
                <label class="form-label">Nilai UTS (30%)</label>
                <input type="number" name="nilai_uts"
                       class="form-control" min="0" max="100"
                       step="0.01" required
                       value="<?= htmlspecialchars($nilai['nilai_uts'] ?? '') ?>">
            </div>

            <div class="mb-3">
                <label class="form-label">Nilai UAS (40%)</label>
                <input type="number" name="nilai_uas"
                       class="form-control" min="0" max="100"
                       step="0.01" required
                       value="<?= htmlspecialchars($nilai['nilai_uas'] ?? '') ?>">
            </div>

            <button type="submit" class="btn btn-success">
                Hitung dan Simpan Nilai
            </button>

            <a href="index.php" class="btn btn-secondary">
                Kembali
            </a>
        </form>

        <?php if ($nilai): ?>
            <hr>
            <h4 class="mt-3">Hasil Perhitungan Nilai</h4>

            <table class="table table-bordered">
                <tr>
                    <th>Nilai Akhir</th>
                    <td><?= number_format($nilai['nilai_akhir'], 2); ?></td>
                </tr>
                <tr>
                    <th>Nilai Huruf</th>
                    <td><?= htmlspecialchars($nilai['nilai_huruf']); ?></td>
                </tr>
                <tr>
                    <th>Keterangan</th>
                    <td><?= htmlspecialchars($nilai['keterangan']); ?></td>
                </tr>
            </table>
        <?php endif; ?>

    </div>
</div>

</body>
</html>
