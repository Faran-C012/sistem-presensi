<?php
include '../db/config.php';

error_reporting(E_ALL);
ini_set('display_errors', 1);

if (isset($_POST['aksi']) || isset($_GET['aksi'])) {

  // AMBIL AKSI DARI POST ATAU GET
  $aksi = $_POST['aksi'] ?? $_GET['aksi'];

  // =============================
  // 1️⃣ TAMBAH DATA SISWA
  // =============================
  if ($aksi == 'tambah') {
    $nisn = $_POST['nisn'];
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $class_id = $_POST['class_id'];

    // Cek duplikasi NISN
    $cek = mysqli_query($conn, "SELECT * FROM students WHERE nisn='$nisn'");
    if (mysqli_num_rows($cek) > 0) {
      echo "<script>alert('NISN sudah terdaftar!'); window.location='index.php';</script>";
      exit;
    }

    // Simpan data baru
    $query = "INSERT INTO students (nisn, name, class_id, email, phone)
                  VALUES ('$nisn', '$name', '$class_id', '$email', '$phone')";

    if (mysqli_query($conn, $query)) {
      echo "<script>alert('Data siswa berhasil ditambahkan!'); window.location='index.php';</script>";
    } else {
      echo "<script>alert('Gagal menambah data: " . mysqli_error($conn) . "'); window.location='index.php';</script>";
    }
  }

  // =============================
  // 2️⃣ EDIT DATA SISWA
  // =============================
  elseif ($aksi == 'edit') {
    $id = $_POST['id'];
    $nisn = $_POST['nisn'];
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $class_id = $_POST['class_id'];

    $query = "UPDATE students 
                  SET nisn='$nisn', name='$name', phone='$phone', email='$email', class_id='$class_id' 
                  WHERE id='$id'";

    if (mysqli_query($conn, $query)) {
      echo "<script>alert('Data siswa berhasil diperbarui!'); window.location='index.php';</script>";
    } else {
      echo "<script>alert('Gagal memperbarui data: " . mysqli_error($conn) . "'); window.location='index.php';</script>";
    }
  }

  // =============================
  // 3️⃣ HAPUS DATA SISWA
  // =============================
  elseif ($aksi == 'hapus') {
    $id = $_GET['id'];

    $query = "DELETE FROM students WHERE id='$id'";
    if (mysqli_query($conn, $query)) {
      echo "<script>alert('Data siswa berhasil dihapus!'); window.location='index.php';</script>";
    } else {
      echo "<script>alert('Gagal menghapus data: " . mysqli_error($conn) . "'); window.location='index.php';</script>";
    }
  }

} else {
  echo "<script>alert('Akses tidak sah!'); window.location='index.php';</script>";
}

// Balik ke halaman utama
header("Location: index.php");
exit();
