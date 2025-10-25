<?php
session_start();
require_once "../db/config.php";

if ($_SESSION['peran'] != '0') {
  die(json_encode(['success' => false, 'message' => 'Unauthorized']));
}

if ($_POST['aksi'] == 'update_face_status') {
  $student_id = mysqli_real_escape_string($conn, $_POST['student_id']);

  // Update status bahwa siswa sudah memiliki encoding wajah
  // Ini hanya untuk menandai di UI bahwa wajah sudah terdaftar
  echo json_encode(['success' => true, 'message' => 'Status wajah diperbarui']);

  // Catatan: Encoding sebenarnya disimpan oleh API Python
  // di tabel face_encodings melalui endpoint /api/register_face
}
?>