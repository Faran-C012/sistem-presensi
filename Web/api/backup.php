<?php
session_start();
require_once "../db/config.php";

if ($_SESSION['peran'] != '0') {
  die('Unauthorized access');
}

// Nama file backup
$filename = 'backup_database_' . date('Y-m-d_H-i-s') . '.sql';

// Header untuk download
header('Content-Type: application/octet-stream');
header('Content-Disposition: attachment; filename="' . $filename . '"');

// Dapatkan semua tabel
$tables = array();
$result = $conn->query('SHOW TABLES');
while ($row = $result->fetch_row()) {
  $tables[] = $row[0];
}

$output = '';
foreach ($tables as $table) {
  // Dapatkan struktur tabel
  $result = $conn->query("SHOW CREATE TABLE $table");
  $row = $result->fetch_row();
  $output .= "\n\n" . $row[1] . ";\n\n";

  // Dapatkan data tabel
  $result = $conn->query("SELECT * FROM $table");
  while ($row = $result->fetch_assoc()) {
    $output .= "INSERT INTO $table VALUES(";
    $first = true;
    foreach ($row as $value) {
      if (!$first)
        $output .= ', ';
      if (isset($value)) {
        $output .= '"' . mysqli_real_escape_string($conn, $value) . '"';
      } else {
        $output .= 'NULL';
      }
      $first = false;
    }
    $output .= ");\n";
  }
  $output .= "\n";
}

echo $output;
exit;
?>