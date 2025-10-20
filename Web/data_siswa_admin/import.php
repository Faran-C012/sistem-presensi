<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();

require_once "../db/config.php";
require '../vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\IOFactory;

if (isset($_POST['import_mahasiswa'])) {


    // load file excel
    $file_excel = $_FILES['file_import']['tmp_name'];
    $spreadsheet = IOFactory::load($file_excel);
    $sheet = $spreadsheet->getActiveSheet();
    $rows = $sheet->toArray();

    // loop data (mulai dari baris ke-2, karena baris pertama biasanya header)
    for ($i = 1; $i < count($rows); $i++) {
        $nim = $rows[$i][0]; // ambil dari kolom pertama (A)
        $nama = $rows[$i][1];
        $no_hp = $rows[$i][2];
        $email = $rows[$i][3];
        $angkatan = $rows[$i][4];
        $password = SHA1($nim);
        $peran = 2;
        

        if (!empty($nim)) {
            $cek = mysqli_query($conn, "SELECT * FROM tb_mahasiswa
                                        WHERE nim ='$nim'") or die(mysqli_error($conn));

            if (mysqli_num_rows($cek) == 0) {
                mysqli_query($conn, "INSERT INTO tb_mahasiswa  (nim, nama, no_hp, email, angkatan) VALUES ('$nim', '$nama', '$no_hp', '$email', '$angkatan')")or die(mysqli_error($conn)) ;
                $query_mhs = mysqli_query($conn, "INSERT INTO tb_pengguna VALUES (NULL, '$nim', '$password', '$peran', '$nama')");

                echo '<script>window.location="../data_mahasiswa_admin"</script>';
            }
        }
    }
}
