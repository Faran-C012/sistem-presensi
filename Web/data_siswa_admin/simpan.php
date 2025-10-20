<?php
require_once '../db/config.php';

$nim = $_POST['nim'];
$nama_mahasiswa = $_POST['nama_mahasiswa'];
$no_hp = $_POST['no_hp'];
$email = $_POST['email'];
$angkatan = $_POST['angkatan'];
$peran = "2";
$password_mahasiswa = sha1($nim);

$query_cek = mysqli_query($conn, "SELECT nim FROM tb_mahasiswa WHERE nim = '$nim'") or die(mysqli_error($conn));
$return_value = mysqli_num_rows($query_cek);
if ($return_value > 0) {
    echo "<script>alert('NIM sudah terdaftar');window.location='index.php'</script>";
} else {
    $query = mysqli_query($conn, "INSERT INTO tb_mahasiswa (nim,
                                        nama,
                                        no_hp,
                                        email,
                                        angkatan
    )
    VALUES ('$nim',
            '$nama_mahasiswa',
            '$no_hp',
            '$email',
            '$angkatan')") or die(mysqli_error($conn));

    $query_pengguna = mysqli_query($conn, "INSERT INTO tb_pengguna 
            (username, password, peran, nama) 
            VALUES
            ('$nim', '$password_mahasiswa', '$peran', '$nama_mahasiswa')
            ") or die(mysqli_error($conn));

    echo "<script>alert('Data Berhasil Disimpan');window.location='../data_mahasiswa_admin'</script>";
}
