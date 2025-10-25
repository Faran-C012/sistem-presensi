<?php
include '../db/config.php';

error_reporting(E_ALL);
ini_set('display_errors', 1);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $aksi = $_POST['aksi'];

  if ($aksi == 'edit') {
    $id = $_POST['id'];
    $teacher_id = $_POST['teacher_id'];


    $sql = "UPDATE classes SET 
                    id='$id', 
                    teacher_id='$teacher_id'
                WHERE id=$id";
    mysqli_query($conn, $sql);

  }
}

// Balik ke halaman utama
header("Location: index.php");
exit();
