
<?php
require_once 'Mahasiswa.php';

$data = new Mahasiswa();
$jumlah = $data->jumlahMahasiswa();
$mahasiswa = $data->tampilkanSemuaData();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sistem Pengelolaan Nilai Mahasiswa</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container mt-5">

    <div class="p-4 mb-4 bg-primary text-white rounded">
        <h2>Sistem Pengelolaan Nilai Mahasiswa</h2>
        <p>UAS Pemrograman Web 2</p>
    </div>

    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <h5>Jumlah Mahasiswa</h5>
            <h2><?= $jumlah; ?></h2>
        </div>
    </div>

    <a href="tambah.php" class="btn btn-primary mb-3">
        + Tambah Mahasiswa
    </a>

    <div class="card shadow-sm">
        <div class="card-header">
            Data Mahasiswa dan Nilai
        </div>

        <div class="card-body table-responsive">

            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>NIM</th>
                        <th>Nama</th>
                        <th>Program Studi</th>
                        <th>Semester</th>
                        <th>Tugas</th>
                        <th>UTS</th>
                        <th>UAS</th>
                        <th>Nilai Akhir</th>
                        <th>Huruf</th>
                        <th>Keterangan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    <?php
                    $no = 1;

                    if ($mahasiswa && $mahasiswa->num_rows > 0):
                        while ($row = $mahasiswa->fetch_assoc()):
                    ?>

                    <tr>
                        <td><?= $no++; ?></td>
                        <td><?= htmlspecialchars($row['nim']); ?></td>
                        <td><?= htmlspecialchars($row['nama']); ?></td>
                        <td><?= htmlspecialchars($row['program_studi']); ?></td>
                        <td><?= $row['semester']; ?></td>

                        <td><?= $row['nilai_tugas'] ?? '-'; ?></td>
                        <td><?= $row['nilai_uts'] ?? '-'; ?></td>
                        <td><?= $row['nilai_uas'] ?? '-'; ?></td>

                        <td>
                            <?= $row['nilai_akhir'] !== null
                                ? number_format($row['nilai_akhir'], 2)
                                : '-'; ?>
                        </td>

                        <td><?= htmlspecialchars($row['nilai_huruf'] ?? '-'); ?></td>

                        <td><?= htmlspecialchars($row['keterangan'] ?? 'Belum dinilai'); ?></td>

                        <td>
                            <a href="nilai.php?id=<?= $row['id']; ?>"
                               class="btn btn-success btn-sm mb-1">
                                Input Nilai
                            </a>

                            <a href="edit.php?id=<?= $row['id']; ?>"
                               class="btn btn-warning btn-sm mb-1">
                                Edit
                            </a>

                            <form action="hapus.php" method="POST"
                                  style="display:inline;"
                                  onsubmit="return confirm('Yakin ingin menghapus?')">

                                <input type="hidden" name="id"
                                       value="<?= $row['id']; ?>">

                                <button type="submit"
                                        class="btn btn-danger btn-sm mb-1">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>

                    <?php
                        endwhile;
                    else:
                    ?>

                    <tr>
                        <td colspan="12" class="text-center">
                            Belum ada data mahasiswa.
                        </td>
                    </tr>

                    <?php endif; ?>
                </tbody>
            </table>

        </div>
    </div>

</div>

</body>
</html>
