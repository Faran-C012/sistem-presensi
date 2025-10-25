<nav class="main-header navbar navbar-expand">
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
    <!-- Dark Mode Toggle -->
    <li class="nav-item">
      <a class="nav-link" id="darkModeToggle">
        <i class="fas fa-moon"></i>
      </a>
    </li>
    <!-- Notifications Dropdown Menu -->
    <li class="nav-item dropdown">
      <a class="nav-link" data-toggle="dropdown" href="#">
        <i class="far fa-user"></i>

      </a>
      <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">

        <div class="dropdown-divider"></div>
        <?php if ($_SESSION['peran'] == '0'): ?>
          <a href="../pengaturan_akun_admin/" class="dropdown-item">
            <i class="fas fa-lock mr-2"></i> Akun Saya
          </a>
        <?php endif; ?>
        <?php if ($_SESSION['peran'] == '1'): ?>
          <a href="../pengaturan_akun_guru/" class="dropdown-item">
            <i class="fas fa-lock mr-2"></i> Akun Saya
          </a>
        <?php endif; ?>
        <div class="dropdown-divider"></div>
        <a href="../auth" class="dropdown-item">
          <i class="fas fa-sign-out-alt mr-2"></i> Keluar

        </a>
        <div class="dropdown-divider"></div>

      </div>
    </li>
  </ul>
</nav>
<aside class="main-sidebar sidebar-primary elevation-4">
  <!-- Brand Logo -->
  <a href="#" class="brand-link">
    <img src="../src/img/logo.png" alt="Mts Logo" class="brand-image img-circle elevation-3" style="opacity: .8">
    <span class="brand-text font-weight-light"><b>MTs Muhammadiyah</b></span>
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
        include '../sidebar_admin.php'
          ?>

      </ul>
    </nav>
    <!-- /.sidebar-menu -->
  </div>
  <!-- /.sidebar -->
</aside>