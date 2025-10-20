<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require '../db/config.php';

if (isset($_POST['presensi'])) {
    $pertemuan   = $_POST['pertemuan'];
    $id_kelas_mk = $_POST['id_kelas_mk'];

    // Jika user pilih buat pertemuan baru
    if ($pertemuan == 'p') {
        $date = date('Y-m-d H:i:s');

        // Cari pertemuan terakhir
        $query_max = mysqli_query($conn, "
            SELECT MAX(pertemuan_ke) AS pertemuan 
            FROM tb_pertemuan 
            WHERE id_kelas_mk = '$id_kelas_mk'
        ") or die(mysqli_error($conn));

        $row_max = mysqli_fetch_array($query_max);
        $pertemuan_ke = $row_max['pertemuan'];

        if ($pertemuan_ke == NULL) {
            $pertemuan_ke = 1;
        } else {
            $pertemuan_ke = $pertemuan_ke + 1;
        }

        // Insert data pertemuan baru
        $query_insert = mysqli_query($conn, "
            INSERT INTO tb_pertemuan (id_kelas_mk, pertemuan_ke, tanggal, keterangan) 
            VALUES ('$id_kelas_mk', '$pertemuan_ke', '$date', '1')
        ") or die(mysqli_error($conn));

        if ($query_insert) {
            // Ambil id terakhir pertemuan
            $query_max_id = mysqli_query($conn, "
                SELECT MAX(id) AS id_pertemuan 
                FROM tb_pertemuan 
                WHERE id_kelas_mk = '$id_kelas_mk'
            ") or die(mysqli_error($conn));

            $row_id = mysqli_fetch_array($query_max_id);
            $id_pertemuan = $row_id['id_pertemuan'];

            $query_peserta = mysqli_query($conn, "SELECT nim FROM tb_peserta_kelas WHERE id_kelas = '$id_kelas_mk'") or die(mysqli_error($conn));

            if (mysqli_num_rows($query_peserta) > 0) {
                while ($data_peserta = mysqli_fetch_array($query_peserta)) {
                    $nim = $data_peserta['nim'];
                    mysqli_query($conn, "INSERT INTO tb_log_presensi (id_pertemuan, nim) 
VALUES ('$id_pertemuan', '$nim')") or die(mysqli_error($conn));
                }
            }
            echo '<script>window.location="presensi.php?id_pertemuan=' . $id_pertemuan . '"</script>';
        }
    } else {
    }
}
if (!empty($_GET['id_pertemuan'])) {

    $keterangan = 0;
    if (isset($_GET['ket'])) {
        $keterangan =  1;
    }
    mysqli_query($conn, "UPDATE tb_pertemuan SET keterangan = '$keterangan'") or die(mysqli_error($conn));
    echo '<script>window.location="presensi.php?id_pertemuan=' . $id_pertemuan . '"</script>';
}

if (!empty($_POST['edit_presensi'])) {
    $id_log = $_POST['id_log'];
    $status = $_POST['status'];
    $id_pertemuan = $_POST['id_pertemuan'];

    mysqli_query($conn, "UPDATE tb_log_presensi SET status = '$status' where id ='$id_log'") or die (mysqli_error($con));
     echo '<script>window.location="presensi.php?id_pertemuan=' . $id_pertemuan . '"</script>';
}   

?>

<?php
require_once '../db/config.php';

$id_kelas = $_GET['id_kelas'] ?? null;
$aksi = $_GET['aksi'] ?? null;

if ($id_kelas && in_array($aksi, ['buka', 'tutup'])) {
  mysqli_query($conn, "UPDATE tb_kelas_matkul SET status_absen='$aksi' WHERE id_kelas='$id_kelas'");
}

header("Location: kelas_matakuliah_guru.php");
exit;
?>
