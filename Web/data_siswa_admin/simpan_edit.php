<?php
require_once '../db/config.php';

$nim = $_POST['nim'];
$nama = $_POST['nama_mahasiswa'];
$no_hp = $_POST['no_hp'];
$email = $_POST['email'];
$angkatan = $_POST['angkatan'];

$query = mysqli_query($conn, "UPDATE tb_mahasiswa SET 
                              nama = '$nama',
                              no_hp = '$no_hp',
                              email = '$email',
                              angkatan = '$angkatan'
                              WHERE nim = '$nim'") or die(mysqli_error($conn));

$query_pengguna = mysqli_query($conn,"UPDATE tb_pengguna SET nama = '$nama_mahasiswa' WHERE username = '$nim'") or die (mysqli_error($conn));
echo "<script>alert('Data berhasil disimpan'); window.location.href='../data_mahasiswa_admin';</script>";


?>

