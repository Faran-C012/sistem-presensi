<?php 
session_start();

$halaman = 'dashboard_dosen';
if ($_SESSION['peran'] != '1' ){
    session_destroy();
}else{
?>

<!DOCTYPE html>
  <html lang="en">

  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard | Admin</title>
    <?php include '../style.php'; ?>
  </head>

  <body class="hold-transition sidebar-mini ">
    <div class="wrapper">
      <!-- Navbar -->
      <?php include '../navbar.php'; ?>
      <!-- /.navbar -->
      
      <!-- Content Wrapper. Contains page content -->
      <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <div class="content-header">
          <div class="container-fluid">
            <!-- kosong untuk header -->
          </div>
        </div>
        <!-- /.content-header -->
        
        <!-- Main content -->

        <h1 class="text-center text-gradient"> Selamat Datang  <b><?php echo $_SESSION['nama'] ?></b></h1>

        
        
        <!-- /.content -->
      </div>
      <!-- /.content-wrapper -->
      
      <!-- Control Sidebar -->
      <aside class="control-sidebar control-sidebar-dark"></aside>
      <!-- /.control-sidebar -->
      
      <!-- Main Footer -->
      <?php
        include '../footer.php';
      ?>
    </div>
    <!-- ./wrapper -->
    
    <!-- REQUIRED SCRIPTS -->
    <?php include '../scritp.php'; ?>
  </body>
  </html>
<?php
}
?>
