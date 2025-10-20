<?php 
require_once "../db/config.php";

// Proses Tambah
if (isset($_POST['nim'])) {
  $nim      = $_POST['nim'];
  $nama     = $_POST['nama'];
  $no_hp    = $_POST['no_hp'];
  $email    = $_POST['email'];
  $angkatan = $_POST['angkatan'];

  // Query INSERT
  $insert = mysqli_query($conn, "INSERT INTO tb_mahasiswa (nim, nama_mahasiswa, no_hp, email, angkatan)
                                 VALUES ('$nim', '$nama', '$no_hp', '$email', '$angkatan')");

  if ($insert) {
    header("Location: index.php");
    exit;
  } else {
    echo "Gagal tambah data: " . mysqli_error($conn);
  }
}
?>
