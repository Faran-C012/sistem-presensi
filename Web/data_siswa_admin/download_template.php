<?php
session_start();
require_once "../db/config.php";

if ($_SESSION['peran'] != '0') {
  session_destroy();
  header("location: ../auth");
  exit;
}

// Create PHPExcel instance (if using PhpSpreadsheet)
require_once '../vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

// Create new Spreadsheet
$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();

// Set headers
$headers = ['nisn', 'nama', 'kelas', 'email', 'telepon'];
$sheet->fromArray($headers, NULL, 'A1');

// Set example data
$example_data = [
  ['1234567890', 'Andi Wijaya', 'Kelas 10A', 'andi@email.com', '081234567890'],
  ['1234567891', 'Budi Santoso', 'Kelas 10B', 'budi@email.com', '081234567891'],
  ['1234567892', 'Citra Dewi', 'Kelas 10A', 'citra@email.com', '081234567892'],
];

$sheet->fromArray($example_data, NULL, 'A2');

// Style the header
$header_style = [
  'font' => ['bold' => true],
  'fill' => [
    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
    'startColor' => ['argb' => 'FFE6E6FA']
  ]
];

$sheet->getStyle('A1:E1')->applyFromArray($header_style);

// Auto size columns
foreach (range('A', 'E') as $col) {
  $sheet->getColumnDimension($col)->setAutoSize(true);
}

// Set file name
$filename = 'template_import_siswa_' . date('Y-m-d') . '.xlsx';

// Redirect output to a client's web browser (Excel2007)
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment;filename="' . $filename . '"');
header('Cache-Control: max-age=0');

$writer = new Xlsx($spreadsheet);
$writer->save('php://output');
exit;