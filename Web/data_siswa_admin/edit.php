<?php
session_start();
require_once '../db/config.php';

$halaman = 'data_mahasiswa_admin';
if ($_SESSION['peran'] != '0') {
  session_destroy();
  header("location: ../auth");
} else {

?>
  <!DOCTYPE html>
  <html lang="en">

  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard | Admin</title>
    <?php
    include '../style.php';
    ?>

  </head>
  <!--
`body` tag options:

  Apply one or more of the following classes to to the body tag
  to get the desired effect

  * sidebar-collapse
  * sidebar-mini
-->

  <body class="hold-transition sidebar-mini">
    <div class="wrapper">
      <!-- Navbar -->
      <nav class="main-header navbar navbar-expand navbar-white navbar-light">
        <!-- Left navbar links -->
        <ul class="navbar-nav">
          <li class="nav-item">
            <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
          </li>

        </ul>

        <!-- Right navbar links -->
        <ul class="navbar-nav ml-auto">
          <!-- Navbar Search -->


          <!-- Messages Dropdown Menu -->

          <!-- Notifications Dropdown Menu -->
          <li class="nav-item dropdown">
            <a class="nav-link" data-toggle="dropdown" href="#">
              <i class="far fa-user"></i>

            </a>
            <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">

              <div class="dropdown-divider"></div>
              <a href="#" class="dropdown-item">
                <i class="fas fa-lock mr-2"></i> Ganti Password
              </a>
              <div class="dropdown-divider"></div>
              <a href="/auth/" class="dropdown-item">
                <i class="fas fa-sign-out-alt mr-2"></i> Keluar

              </a>
              <div class="dropdown-divider"></div>

            </div>
          </li>


        </ul>
      </nav>
      <!-- /.navbar -->

      <!-- Main Sidebar Container -->
      <aside class="main-sidebar sidebar-dark-primary elevation-4">
        <!-- Brand Logo -->
        <a href="index3.html" class="brand-link">
          <img src="../assets_adminlte/dist/img/AdminLTELogo.png" alt="AdminLTE Logo" class="brand-image img-circle elevation-3" style="opacity: .8">
          <span class="brand-text font-weight-light">Project PKL</span>
        </a>

        <!-- Sidebar -->
        <div class="sidebar">
          <!-- Sidebar user panel (optional) -->




          <!-- Sidebar Menu -->
          <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
              <!-- Add icons to the links using the .nav-icon class
               with font-awesome or any other icon font library -->

              <?php
              include '../sidebar_admin.php';
              ?>


            </ul>
          </nav>
          <!-- /.sidebar-menu -->
        </div>
        <!-- /.sidebar -->
      </aside>

      <!-- Content Wrapper. Contains page content -->
      <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <div class="content-header">
          <div class="container-fluid">
            <!-- /.row -->
          </div><!-- /.container-fluid -->
        </div>
        <!-- /.content-header -->

        <!-- Main content -->
        <div class="content">
          <div class="container-fluid">
          <br>

            <div class="row">
              <div class="col-lg-6">

                <div class="card card-primary p-0 col-6">
                  <div class="card-header">
                    <h3 class="card-title"> <i class="fas fa-plus"></i> Tambah Data Mahasiswa</h3>
                  </div>
                  <!-- /.card-header -->
                  <!-- form start -->
                  <form action="simpan.php" method="POST">
                    <div class="card-body">

                      <div class="form-group">
                        <label for="exampleInputEmail1">Nim</label>
                        <input type="text" class="form-control" id="nim" name="nim" maxlength="10" placeholder="Nim" required>
                      </div>
                      <div class="form-group">
                        <label for="exampleInputEmail1">Nama Mahasiswa</label>
                        <input type="text" class="form-control" id="nama_mahasiswa" name="nama_mahasiswa" placeholder="Nama Mahasiswa" required>
                      </div>
                      <div class="form-group">
                        <label for="exampleInputPassword1">No.HP</label>
                        <input type="text" class="form-control" id="no_hp" name="no_hp" placeholder="No.HP" maxlength="12" required>
                      </div>
                      <div class="form-group">
                        <label for="exampleInputPassword1">email</label>
                        <input type="text" class="form-control" id="email" name="email" placeholder="Email" required>
                      </div>
                      <div class="form-group">
                        <label for="exampleInputPassword1">Angkatan</label>
                        <input type="text" class="form-control" id="angkatan" name="angkatan" maxlength="4" placeholder="Angkatan" required>
                      </div>
                    </div>
                    </div>
                    <!-- /.card-body -->

                    <div class="card-footer">
                      <button type="submit" class="btn btn-primary"> <i class="fas fa-edit"></i>Update Password</button>
                    </div>
                  </form>
                  <?php
                  if (isset($_POST['update'])) {
                    $id_pengguna =  trim(mysqli_real_escape_string($conn, $_POST['id_pengguna']));
                    $nama_pengguna =  trim(mysqli_real_escape_string($conn, $_POST['nama_pengguna']));
                    $password = sha1(trim(mysqli_real_escape_string($conn, $_POST['password_baru'])));

                    $query_update = mysqli_query($conn, "UPDATE tb_pengguna SET password = '$password_baru', nama = 'nama_pengguna' WHERE id_pengguna = '$id_pengguna'");
                    echo "<script> alert('password berhasil diubah');window.location.href='../auth/login.php';</script>";
                  }
                  ?>

                </div>
              </div>

              <!-- /.row -->
            </div>
            <!-- /.container-fluid -->
          </div>
          <!-- /.content -->
        </div>
        <!-- /.content-wrapper -->

        <!-- Control Sidebar -->
        <aside class="control-sidebar control-sidebar-dark">
          <!-- Control sidebar content goes here -->
        </aside>
        <!-- /.control-sidebar -->

        <!-- Main Footer -->
        <footer class="main-footer">
          <strong>Copyright &copy; 2014-2021 <a href="https://adminlte.io">AdminLTE.io</a>.</strong>
          All rights reserved.
          <div class="float-right d-none d-sm-inline-block">
            <b>Version</b> 3.2.0
          </div>
        </footer>
      </div>
      <!-- ./wrapper -->

      <!-- REQUIRED SCRIPTS -->

      <!-- jQuery -->
  </body>

  </html>

  <?php
  include '../scritp.php';
  ?>
<?php
}
?>