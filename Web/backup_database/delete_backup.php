<?php
session_start();
require_once "../db/config.php";

if ($_SESSION['peran'] != '0') {
  die('Unauthorized access');
}

$filename = $_GET['file'] ?? '';

if (empty($filename)) {
  header("location: backup_database.php?error=File tidak valid");
  exit;
}

// Security: prevent directory traversal
$filename = basename($filename);
$file_path = '../backups/' . $filename;

if (!file_exists($file_path)) {
  header("location: backup_database.php?error=File tidak ditemukan");
  exit;
}

// Delete file
if (unlink($file_path)) {
  header("location: backup_database.php?success=Backup berhasil dihapus");
} else {
  header("location: backup_database.php?error=Gagal menghapus backup");
}
exit;
?>