
<?php
require_once 'Mahasiswa.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $id = isset($_POST['id']) ? (int) $_POST['id'] : 0;

    if ($id > 0) {
        $data = new Mahasiswa();
        $data->hapusMahasiswa($id);
    }
}

header("Location: index.php");
exit;
?>
