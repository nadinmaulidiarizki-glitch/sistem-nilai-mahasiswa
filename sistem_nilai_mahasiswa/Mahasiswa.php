
<?php
require_once 'database.php';

class Mahasiswa {

    private $conn;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->koneksi();
    }

    // Menampilkan seluruh mahasiswa
    public function tampilkanMahasiswa() {
        return $this->conn->query(
            "SELECT * FROM mahasiswa ORDER BY id DESC"
        );
    }

    // Menampilkan mahasiswa beserta nilai
    public function tampilkanSemuaData() {
        $sql = "SELECT mahasiswa.*,
                nilai.nilai_tugas,
                nilai.nilai_uts,
                nilai.nilai_uas,
                nilai.nilai_akhir,
                nilai.nilai_huruf,
                nilai.keterangan
                FROM mahasiswa
                LEFT JOIN nilai
                ON mahasiswa.id = nilai.mahasiswa_id
                ORDER BY mahasiswa.id DESC";

        return $this->conn->query($sql);
    }

    // Mengambil detail mahasiswa
    public function detailMahasiswa($id) {
        $stmt = $this->conn->prepare(
            "SELECT * FROM mahasiswa WHERE id = ?"
        );

        $stmt->bind_param("i", $id);
        $stmt->execute();

        return $stmt->get_result()->fetch_assoc();
    }

    // Menambahkan mahasiswa
    public function tambahMahasiswa($nim, $nama, $prodi, $semester) {
        $stmt = $this->conn->prepare(
            "INSERT INTO mahasiswa
            (nim, nama, program_studi, semester)
            VALUES (?, ?, ?, ?)"
        );

        $stmt->bind_param("sssi", $nim, $nama, $prodi, $semester);
        return $stmt->execute();
    }

    // Mengubah mahasiswa
    public function editMahasiswa($id, $nim, $nama, $prodi, $semester) {
        $stmt = $this->conn->prepare(
            "UPDATE mahasiswa
            SET nim = ?, nama = ?, program_studi = ?, semester = ?
            WHERE id = ?"
        );

        $stmt->bind_param("sssii", $nim, $nama, $prodi, $semester, $id);
        return $stmt->execute();
    }

    // Menghitung jumlah mahasiswa
    public function jumlahMahasiswa() {
        $hasil = $this->conn->query(
            "SELECT COUNT(*) AS total FROM mahasiswa"
        );

        return $hasil->fetch_assoc()['total'];
    }

    // Menghapus mahasiswa
    public function hapusMahasiswa($id) {
        $stmt = $this->conn->prepare(
            "DELETE FROM mahasiswa WHERE id = ?"
        );

        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    // Mengambil nilai mahasiswa
    public function ambilNilai($id) {
        $stmt = $this->conn->prepare(
            "SELECT * FROM nilai WHERE mahasiswa_id = ?"
        );

        $stmt->bind_param("i", $id);
        $stmt->execute();

        return $stmt->get_result()->fetch_assoc();
    }

    // Menyimpan atau memperbarui nilai
    public function simpanNilai($id, $tugas, $uts, $uas, $akhir, $huruf, $keterangan) {

        $cek = $this->ambilNilai($id);

        if ($cek) {
            $stmt = $this->conn->prepare(
                "UPDATE nilai
                SET nilai_tugas = ?, nilai_uts = ?, nilai_uas = ?,
                    nilai_akhir = ?, nilai_huruf = ?, keterangan = ?
                WHERE mahasiswa_id = ?"
            );

            $stmt->bind_param(
                "ddddssi",
                $tugas, $uts, $uas, $akhir, $huruf, $keterangan, $id
            );

        } else {
            $stmt = $this->conn->prepare(
                "INSERT INTO nilai
                (mahasiswa_id, nilai_tugas, nilai_uts, nilai_uas,
                 nilai_akhir, nilai_huruf, keterangan)
                VALUES (?, ?, ?, ?, ?, ?, ?)"
            );

            $stmt->bind_param(
                "iddddss",
                $id, $tugas, $uts, $uas, $akhir, $huruf, $keterangan
            );
        }

        return $stmt->execute();
    }
}
?>
