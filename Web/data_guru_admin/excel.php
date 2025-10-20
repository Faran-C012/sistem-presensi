<?php 
require_once '../db/config.php';
require '../vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

$query_mahasiswa = mysqli_query($conn, "SELECT * FROM tbl_dosen") or die (mysqli_error($conn));
$rv = mysqli_num_rows($query_mahasiswa);
$no = 1;
$baris = 2; // mulai dari baris 2 karena baris 1 buat header

$spreadsheet = new Spreadsheet();
$activeWorksheet = $spreadsheet->getActiveSheet();

$activeWorksheet->setCellValue('A1', 'No.');
$activeWorksheet->setCellValue('B1', 'Nidn');
$activeWorksheet->setCellValue('C1', 'Nama Dosen');
$activeWorksheet->setCellValue('E1', 'Gelar');
$activeWorksheet->setCellValue('D1', 'No HP');
$activeWorksheet->getStyle('A1:F1')->getFont()->setBold(true);

foreach (range('A', 'F') as $columnID) {
    $activeWorksheet->getColumnDimension($columnID)->setAutoSize(true);

if ($rv > 0) {
    while ($row = mysqli_fetch_assoc($query_mahasiswa)) {
        $activeWorksheet->setCellValue('A'. $baris, $no++);
        $activeWorksheet->setCellValue('B'. $baris, $row['nidn_nik']);
        $activeWorksheet->setCellValue('C'. $baris, $row['nama_dosen']);
        $activeWorksheet->setCellValue('E'. $baris, $row['gelar']);
        $activeWorksheet->setCellValue('D'. $baris, $row['no_hp']);
        $baris++;
    }
}
}
$nama = 'Data_dosen'. date('d-m-y_H-i-s');
$filename = $nama. '.xlsx';

// header
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header("Content-Disposition: attachment; filename=\"$filename\"");
header('Cache-Control: max-age=0');

$writer = new Xlsx($spreadsheet);
$writer->save('php://output');
exit;
