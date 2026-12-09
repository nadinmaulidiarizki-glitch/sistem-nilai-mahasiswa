
<?php

class Database {

    private $host = "localhost";
    private $user = "root";
    private $password = "";
    private $database = "db_nilai_mahasiswa1";

    public function koneksi() {

        $conn = new mysqli(
            $this->host,
            $this->user,
            $this->password,
            $this->database
        );

        if ($conn->connect_error) {
            die("Koneksi gagal: " . $conn->connect_error);
        }

        return $conn;
    }
}

?>
