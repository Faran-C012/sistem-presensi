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
        $this->Cell(30, 10, 'Universitas Peradaban', 0, 1, 'C');
        $this->SetFont('Arial', '', 12);
        $this->Cell(80);
        $this->Cell(30, 10, 'Jl. Dr. Slamet Kupling', 0, 1, 'C');
        $this->Cell(45);
        $this->Cell(40, 8, 'Telp: (0723) 726354', 0, 0, 'C');
        $this->Cell(55, 8, 'Email: joko@gmail.com', 0, 1, 'C');
        $this->SetLineWidth(0.6);
        $this->Line(10, 40, 200, 40);
        $this->Ln(15);
    }

    function Footer()
    {
        $this->SetY(-15);
        $this->SetFont('Arial', 'I', 8);
        $this->Cell(0, 10, 'Page ' . $this->PageNo() . '/{nb}', 0, 0, 'C');
    }
}

$query = mysqli_query($conn, "SELECT * FROM tb_dosen") or die(mysqli_error($conn));

$pdf = new PDF();
$pdf->AliasNbPages();
$pdf->AddPage();
$pdf->SetFont('Times', 'B', 14);
$pdf->Cell(0, 10, 'Laporan Data Dosen', 0, 1, 'C');
$pdf->Ln(5);

// Header tabel
$pdf->SetFont('Times', 'B', 11);
$pdf->Cell(10, 10, 'NO', 1, 0, 'C');
$pdf->Cell(25, 10, 'NIDN', 1, 0, 'C');
$pdf->Cell(55, 10, 'NAMA DOSEN', 1, 0, 'C');
$pdf->Cell(25, 10, 'GELAR', 1, 0, 'C');
$pdf->Cell(35, 10, 'NO HP', 1, 0, 'C');
$pdf->Cell(40, 10, 'EMAIL', 1, 1, 'C');

// Isi tabel
$pdf->SetFont('Times', '', 11);
$no = 1;
while ($row = mysqli_fetch_array($query)) {
    $pdf->Cell(10, 10, $no++, 1, 0, 'C');
    $pdf->Cell(25, 10, $row['nidn'], 1, 0, 'C');
    $pdf->Cell(55, 10, $row['nama_dosen'], 1, 0, 'L');
    $pdf->Cell(25, 10, $row['gelar'], 1, 0, 'C');
    $pdf->Cell(35, 10, $row['no_hp'], 1, 0, 'C');
    $pdf->Cell(40, 10, $row['email'], 1, 1, 'C');
}

$pdf->Output();
