<?php
session_start();
require_once '../db/config.php';

$halaman = 'kelas_matakuliah_guru';

// Validasi role
if ($_SESSION['peran'] != '1') {
  session_destroy();
  header("location:../auth");
  exit;
}

$nidn = $_SESSION['username'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Presensi | Admin Dashboard</title>
  <?php include '../style.php'; ?>
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">
  
  <!-- Navbar -->
  <?php include '../navbar.php'; ?>
  
  <!-- Sidebar -->
  <?php include '../sidebar.php'; ?>

  <!-- Content Wrapper -->
  <div class="content-wrapper">

    <!-- Content Header -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Kelas Mata Pelajaran</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Guru</a></li>
              <li class="breadcrumb-item active">Data Kelas</li>
            </ol>
          </div>
        </div>
      </div>
    </section>

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">

        <div class="card card-primary">
          <div class="card-header">
            <h3 class="card-title"><i class="fas fa-user-secret"></i> Daftar Kelas</h3>
          </div>

          <div class="card-body">
            <table id="example1" class="table table-bordered table-striped">
              <thead>
                <tr>
                  <th>No</th>
                  <th>Dosen</th>
                  <th>Mata Pelajaran</th>
                  <th>Kelas</th>
                  <th>Periode Akademik</th>
                  <th>Jumlah Siswa</th>
                  <th style="width: 20%;">Aksi</th>
                </tr>
              </thead>
              <tbody>
                <?php
                $query_dosen = mysqli_query($conn, "SELECT * FROM tb_kelas_matkul WHERE nind_dosen = '$nidn'") or die(mysqli_error($conn));
                $no_urut = 1;

                if (mysqli_num_rows($query_dosen) > 0) {
                  while ($row = mysqli_fetch_array($query_dosen)) {
                    $nidn_dosen = $row['nind_dosen'];
                    $kode_matkul = $row['kode_matkul'];
                    $kelas = $row['kelas'];
                    $id_kelas = $row['id_kelas'];
                    $id_periode = $row['id_periode_akademik'];
                    $status_absen = $row['status_absen'] ?? 'tutup';
                ?>
                    <tr>
                      <td><?= $no_urut++; ?></td>
                      <td>
                        <?php
                        $nind_dosen = $row['nind_dosen'] ?? '';
                        if (!empty($nind_dosen)) {
                          $nama_dosen_query = mysqli_query($conn, "SELECT nama_dosen, gelar FROM tbl_dosen WHERE nidn_nik = '$nind_dosen'");
                          if ($nama_dosen_query && mysqli_num_rows($nama_dosen_query) > 0) {
                            $row_dosen = mysqli_fetch_assoc($nama_dosen_query);
                            $dosen = $row_dosen['nama_dosen'] . ' ' . $row_dosen['gelar'];
                          } else {
                            $dosen = '-';
                          }
                        } else {
                          $dosen = '-';
                        }
                        echo htmlspecialchars($dosen);
                        ?>
                      </td>
                      <td>
                        <?php
                        $query_matkul = mysqli_query($conn, "SELECT nama_matkul FROM tb_matkul WHERE kode_matkul='$kode_matkul'");
                        $row_matkul = mysqli_fetch_array($query_matkul);
                        echo '<b>' . $kode_matkul . '</b><br>' . $row_matkul['nama_matkul'];
                        ?>
                      </td>
                      <td><?= $kelas; ?></td>
                      <td>
                        <?php
                        $query_perak = mysqli_query($conn, "SELECT periode_akademik FROM tb_akademik WHERE id_periode_akademik='$id_periode'");
                        $row_perak = mysqli_fetch_array($query_perak);
                        echo $row_perak['periode_akademik'];
                        ?>
                      </td>
                      <td>
                        <?php
                        $jml_mahasiswa = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM tb_peserta_kelas WHERE id_kelas = '$id_kelas'"));
                        echo $jml_mahasiswa;
                        ?>
                      </td>
                      <td>
                        <a href="list_mahasiswa.php?id_kelas=<?= $id_kelas; ?>" class="btn btn-primary btn-sm">
                          <i class="fas fa-qrcode"></i> Detail
                        </a>
                        
                        <!-- Tombol buka/tutup absen -->
                        <?php if ($status_absen == 'tutup'): ?>
                          <a href="aksi_absen.php?id_kelas=<?= $id_kelas; ?>&aksi=buka" class="btn btn-success btn-sm">
                            <i class="fas fa-door-open"></i> Buka Absen
                          </a>
                        <?php else: ?>
                          <a href="aksi_absen.php?id_kelas=<?= $id_kelas; ?>&aksi=tutup" class="btn btn-danger btn-sm">
                            <i class="fas fa-door-closed"></i> Tutup Absen
                          </a>
                        <?php endif; ?>
                      </td>
                    </tr>
                <?php
                  }
                }
                ?>
              </tbody>
            </table>
          </div><!-- /.card-body -->
        </div><!-- /.card -->

      </div><!-- /.container-fluid -->
    </section><!-- /.content -->

  </div><!-- /.content-wrapper -->

  <!-- Footer -->
  <?php include '../footer.php'; ?>

</div><!-- /.wrapper -->

<?php include '../scritp.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
