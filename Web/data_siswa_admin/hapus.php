<?php
require_once "../db/config.php";

if (isset($_GET['nim'])) {
    $nim = $_GET['nim'];

    // Query hapus
    $delete = mysqli_query($conn, "DELETE FROM tb_mahasiswa WHERE nim='$nim'");

    if ($delete) {
        // Redirect ke halaman data mahasiswa
        header("Location: index.php");
        exit;
    } else {
        echo "Gagal menghapus data: " . mysqli_error($conn);
    }
} else {
    header("Location: index.php");
    exit;
}
?>
