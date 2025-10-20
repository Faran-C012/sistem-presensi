<?php
include '../db/config.php';

error_reporting(E_ALL);
ini_set('display_errors', 1);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $aksi = $_POST['aksi'];

  if ($aksi == 'tambah') {
    $nidn_nik = $_POST['nidn'];
    $nama_dosen = $_POST['nama_dosen'];
    $gelar = $_POST['gelar'];
    $no_hp = $_POST['no_hp'];
    $email = $_POST['email'];
    $password = sha1($nidn_nik);
    $peran = 1;

    $cek = mysqli_query($conn, "SELECT nidn FROM tb_dosen WHERE nidn='$nidn_nik'");
    if (mysqli_num_rows($cek) > 0) {
      header("Location: index.php?error=nidn_sudah_ada");
      exit();
    }
    $query_penguna = mysqli_query($conn,"INSERT tb_pengguna (username, password, peran, nama) VALUES ('$nidn_nik', '$password', '$peran', '$nama_dosen')") or die (mysqli_error($conn));

    $sql = "INSERT INTO tb_dosen (nidn, nama_dosen, gelar, no_hp, email) 
                VALUES ('$nidn_nik','$nama_dosen','$gelar','$no_hp','$email')";
    mysqli_query($conn, $sql);

  } elseif ($aksi == 'edit') {
    $nidn_nik = $_POST['nidn'];
    $nama_dosen = $_POST['nama_dosen'];
    $gelar = $_POST['gelar'];
    $no_hp = $_POST['no_hp'];
    $email = $_POST['email'];
    $peran = "1";
    

    $sql = "UPDATE tb_dosen SET 
                    nidn='$nidn_nik', 
                    nama_dosen='$nama_dosen', 
                    gelar='$gelar', 
                    no_hp='$no_hp', 
                    email='$email' 
                WHERE nidn=$nidn_nik";
    mysqli_query($conn, $sql);

  } elseif ($aksi == 'hapus') {
    $nidn_nik = $_POST['nidn'];
    $sql = "DELETE FROM tb_dosen WHERE nidn='$nidn_nik'";
    mysqli_query($conn, $sql);

  }
}

// Balik ke halaman utama
header("Location: index.php");
exit();
