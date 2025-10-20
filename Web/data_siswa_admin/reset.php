<?php
session_start();
require_once '../db/config.php';

$pass = $_POST['password'];
$passenc = sha1($pass);

$id_pengguna = $_SESSION['id_pengguna'] ?? null;
if (!$id_pengguna) {
    echo "<script>alert('Session tidak valid');window.location='../login.php'</script>";
    exit;
}

// cek password admin
$query_cek = mysqli_query($conn, "SELECT password FROM tb_pengguna WHERE id_pengguna = '$id_pengguna'") 
    or die(mysqli_error($conn));

if (mysqli_num_rows($query_cek) > 0) {
    $arr = mysqli_fetch_assoc($query_cek);
    $pass_asli = $arr['password'];

    if ($pass_asli === $passenc) {
        // ✅ kalau password benar → reset data mahasiswa
        $reset = mysqli_query($conn, "TRUNCATE TABLE tb_mahasiswa");

        if ($reset) {
            echo "<script>alert('Data mahasiswa berhasil direset');window.location='../data_mahasiswa_admin'</script>";
        } else {
            echo "<script>alert('Gagal mereset data mahasiswa');window.location='../data_mahasiswa_admin'</script>";
        }

    } else {
        echo "<script>alert('Password salah');window.location='../data_mahasiswa_admin'</script>";
    }
} else {
    echo "<script>alert('Pengguna tidak ditemukan');window.location='../login.php'</script>";
}
?>
