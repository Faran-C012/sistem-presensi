<?php
include '../db/config.php';

error_reporting(E_ALL);
ini_set('display_errors', 1);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $aksi = $_POST['aksi'];

  if ($aksi == 'tambah') {
    $nip = $_POST['nip'];
    $name = $_POST['name'];
    $gelar = $_POST['gelar'];
    $no_hp = $_POST['no_hp'];
    $email = $_POST['email'];
    $password = sha1($nip);
    $peran = 1;

    $cek = mysqli_query($conn, "SELECT nip FROM teachers WHERE nip='$nip'");
    if (mysqli_num_rows($cek) > 0) {
      header("Location: index.php?error=nip_sudah_ada");
      exit();
    }
    $query_penguna = mysqli_query($conn, "INSERT users (username, password, peran, name) VALUES ('$nip', '$password', '$peran', '$name')") or die(mysqli_error($conn));

    $sql = "INSERT INTO teachers (nip, name, gelar, no_hp, email) 
                VALUES ('$nip','$name','$gelar','$no_hp','$email')";
    mysqli_query($conn, $sql);

  } elseif ($aksi == 'edit') {
    $id = $_POST['id'];
    $nip = $_POST['nip'];
    $name = $_POST['name'];
    $gelar = $_POST['gelar'];
    $no_hp = $_POST['no_hp'];
    $email = $_POST['email'];

    $sql = "UPDATE teachers SET 
                    nip='$nip', 
                    name='$name', 
                    gelar='$gelar', 
                    no_hp='$no_hp', 
                    email='$email' 
                WHERE id='$id'";
    mysqli_query($conn, $sql);

  } elseif ($aksi == 'hapus') {
    $id = $_POST['id'];
    $sql = "DELETE FROM teachers WHERE id='$id'";
    mysqli_query($conn, $sql);

  }
}

// Balik ke halaman utama
header("Location: index.php");
exit();
