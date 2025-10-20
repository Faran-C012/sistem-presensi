<?php
session_start();

$halaman = 'dashboard_admin';
if ($_SESSION['peran'] != '0') {
  session_destroy();
  header("location: ../auth");
  exit;
} else {
  ?>
  <!DOCTYPE html>
  <html lang="en">

  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard | Admin</title>
    <?php include '../style.php'; ?>
  </head>

  <body class="hold-transition sidebar-mini">
    <div class="wrapper">
      <!-- Navbar -->
      <?php include '../navbar.php'; ?>
      <!-- /.navbar -->

      <!-- Content Wrapper -->
      <div class="content-wrapper">
        <!-- Content Header -->
        <div class="content-header">
          <div class="container-fluid">
            <h1 class="text-center font-weight-bold mb-4">
              Selamat Datang, <b><?php echo $_SESSION['nama']; ?></b>
            </h1>
          </div>
        </div>
        <!-- /.content-header -->

        <!-- Main content -->
        <section class="content">
          <div class="container-fluid">

            <div class="row">
              <!-- Card: Kelola Pengguna -->
              <div class="col-lg-4 col-md-6 col-12">
                <div class="card card-primary">
                  <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-users"></i> Kelola Pengguna</h3>
                  </div>
                  <div class="card-body">
                    <p>Admin dapat menambah, mengubah, dan menghapus akun <b>guru</b> maupun <b>siswa</b>.</p>
                    <a href="../data_guru_admin/" class="btn btn-primary btn-sm">Kelola Guru</a>
                    <a href="../data_siswa_admin/" class="btn btn-primary btn-sm">Kelola Siswa</a>
                  </div>
                </div>
              </div>

              <!-- Card: Kelola Kelas & Mapel -->
              <div class="col-lg-4 col-md-6 col-12">
                <div class="card card-info">
                  <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-school"></i> Kelas & Mata Pelajaran</h3>
                  </div>
                  <div class="card-body">
                    <p>Admin dapat mengatur data <b>kelas</b> dan <b>mata pelajaran</b> agar absensi sesuai jadwal.</p>
                    <a href="../data_kelas_admin/" class="btn btn-info btn-sm">Atur Sekarang</a>
                  </div>
                </div>
              </div>

              <!-- Card: Absensi Selfie -->
              <div class="col-lg-4 col-md-6 col-12">
                <div class="card card-success">
                  <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-camera"></i> Absensi Selfie</h3>
                  </div>
                  <div class="card-body">
                    <p>Admin dapat <b>mengaktifkan</b> atau <b>menonaktifkan</b> fitur absensi selfie untuk siswa.</p>
                    <a href="atur_absensi.php" class="btn btn-success btn-sm">Buka/Tutup Absensi</a>
                  </div>
                </div>
              </div>
            </div>

            <div class="row">
              <!-- Card: Laporan Absensi -->
              <div class="col-lg-6 col-md-6 col-12">
                <div class="card card-warning">
                  <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-file-alt"></i> Laporan Absensi</h3>
                  </div>
                  <div class="card-body">
                    <p>Admin dapat melihat, men-download, dan mencetak laporan kehadiran berdasarkan kelas, tanggal, atau
                      guru.</p>
                    <a href="../data_laporan_admin" class="btn btn-warning btn-sm">Lihat Laporan</a>
                  </div>
                </div>
              </div>

              <!-- Card: Pengaturan Sistem -->
              <div class="col-lg-6 col-md-6 col-12">
                <div class="card card-secondary">
                  <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-cog"></i> Pengaturan Sistem</h3>
                  </div>
                  <div class="card-body">
                    <p>Admin bisa mengatur <b>tahun ajaran</b>, <b>jadwal absensi</b>, dan konfigurasi sistem lainnya.</p>
                    <p><i class="fas fa-cog"> --dalam pengembangan--</i></p>
                    <a href="#" class="btn btn-secondary btn-sm">Atur Sistem</a>
                  </div>
                </div>
              </div>
            </div>

          </div><!-- /.container-fluid -->
        </section>
        <!-- /.content -->
      </div>
      <!-- /.content-wrapper -->

      <?php include '../footer.php'; ?>
    </div>
    <!-- ./wrapper -->

    <?php include '../scritp.php'; ?>
  </body>

  </html>
<?php } ?>