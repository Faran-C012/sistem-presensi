<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
require('../assets_adminlte/dist/fpdf/fpdf.php');
require_once '../db/config.php';

class PDF extends FPDF
{
    function Header()
    {
        $this->Image('../src/img/1.png', 15, 10, 25);
        $this->SetFont('Arial', 'B', 15);
        $this->Cell(80);
        $this->Cell(30, 10, 'Tanjung Mulia Informatika', 0, 1, 'C');
        $this->SetFont('Arial', '', 12);
        $this->Cell(80);
        $this->Cell(30, 6, 'Jl. Bong Muntang,Pengasinan, Kedungwringin, Kec. Patikraja', 0, 1, 'C');
        $this->Cell(45);
        $this->Cell(55, 6, 'Telp: (0723) 726354', 0, 0, 'C');
        $this->Cell(35, 6, 'Email: joko@gmail.com', 0, 1, 'C');
        $this->SetLineWidth(0.6);
        $this->Line(10, 40, 200, 40);
        $this->Ln(20);
    }

    function Footer()
    {
        $this->SetY(-15);
        $this->SetFont('Arial', 'I', 8);
        $this->Cell(0, 10, 'Page ' . $this->PageNo() . '/{nb}', 0, 0, 'C');
    }
}

$query = mysqli_query($conn, "SELECT * FROM tb_mahasiswa") or die(mysqli_error($conn));

$pdf = new PDF();
$pdf->AliasNbPages();
$pdf->AddPage();
$pdf->SetFont('Times', 'B', 12);
$pdf->Cell(80);
$pdf->Cell(30, 10, 'Laporan Data Mahasiswa', 0, 1, 'C');

$pdf->SetFont('Times', 'B', 10);
$pdf->Cell(10, 10, 'NO', 1, 0, 'C');
$pdf->Cell(30, 10, 'NIM', 1, 0, 'C');
$pdf->Cell(50, 10, 'NAMA MAHASISWA', 1, 0, 'C');
$pdf->Cell(30, 10, 'NO HP', 1, 0, 'C');
$pdf->Cell(40, 10, 'EMAIL', 1, 0, 'C');
$pdf->Cell(30, 10, 'ANGKATAN', 1, 1, 'C');

$no = 1;
while ($row = mysqli_fetch_array($query)) {
    $pdf->Cell(10, 10, $no++, 1, 0, 'C');
    $pdf->Cell(30, 10, $row['nim'], 1, 0, 'C');
    $pdf->Cell(50, 10, $row['nama_mahasiswa'], 1, 0, 'L');
    $pdf->Cell(30, 10, $row['no_hp'], 1, 0, 'C');
    $pdf->Cell(40, 10, $row['email'], 1, 0, 'C');
    $pdf->Cell(30, 10, $row['angkatan'], 1, 1, 'C');
}

$pdf->Output();
