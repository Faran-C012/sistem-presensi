<?php
if (session_status() == PHP_SESSION_NONE) {
  session_start();
}
if ($_SESSION['peran'] == 0) {
  ?>

  <li class="nav-item">
    <a href="../dashboard_admin" class="nav-link <?php if ($halaman == 'dashboard_admin') {
      echo 'active';
    } ?>">
      <i class="nav-icon fas fa-house-user  "></i>
      <p>
        Dashboard
      </p>
    </a>
  </li>


  <li class="nav-item">
    <a href="../data_siswa_admin" class="nav-link <?php if ($halaman == 'data_siswa_admin') {
      echo 'active';
    } ?>">
      <i class="nav-icon fas fa-user-graduate"></i>
      <p>
        Siswa
      </p>
    </a>
  </li>
  <li class="nav-item">
    <a href="../data_guru_admin" class="nav-link <?php if ($halaman == 'data_guru_admin') {
      echo 'active';
    } ?>">
      <i class="nav-icon fas fa-chalkboard-teacher"></i>
      <p>
        Guru
      </p>
    </a>
  </li>
  <li class="nav-item">
    <a href="../data_kelas_admin" class="nav-link <?php if ($halaman == 'data_kelas_admin') {
      echo 'active';
    } ?>">
      <i class="nav-icon fas fa-school"></i>
      <p>
        Kelas
      </p>
    </a>
  </li>

  </li>
  <li class="nav-item">
    <a href="../data_laporan_admin" class="nav-link <?php if ($halaman == 'data_laporan_admin') {
      echo 'active';
    } ?>">
      <i class="nav-icon fas fa-book"></i>
      <p>
        laporan
      </p>
    </a>
  </li>
  <li class="nav-item">
    <a href="../backup_database" class="nav-link <?php if ($halaman == 'backup_database') {
      echo 'active';
    } ?>">
      <i class="nav-icon fas fa-database"></i>
      <p>
        Backup Database
      </p>
    </a>
  </li>
  <li class="nav-item">
    <a href="../pengaturan_akun_admin/" class="nav-link <?= $halaman == 'pengaturan' ? 'active' : '' ?>">
      <i class="nav-icon fas fa-cogs"></i>
      <p>Pengaturan Akun</p>
    </a>
  </li>
  <li class="nav-item">
    <a href="../auth/logout.php" class="nav-link">
      <i class="nav-icon fas fa-sign-out-alt"></i>
      <p>
        Logout
      </p>
    </a>
  </li>

  <?php
} else if ($_SESSION['peran'] == 1) {
  ?>
    <li class="nav-item">
      <a href="../dashboard_guru" class="nav-link <?php if ($halaman == 'dashboard_guru') {
        echo 'active';
      } ?>">
        <i class="nav-icon fas fa-house-user  "></i>
        <p>
          Home
        </p>
      </a>
    </li>

    <li class="nav-item">
      <a href="../absensi_guru/" class="nav-link <?php if ($halaman == 'absensi_guru') {
        echo 'active';
      } ?>">
        <i class="nav-icon fas fa-user-check"></i>
        <p>
          Absensi
        </p>
      </a>
    </li>
    <li class="nav-item">
      <a href="../laporan_guru/" class="nav-link <?php if ($halaman == 'laporan_guru') {
        echo 'active';
      } ?>">
        <i class="nav-icon fas fa-book"></i>
        <p>
          laporan
        </p>
      </a>
    </li>
    <li class="nav-item">
      <a href="../pengaturan_akun_guru/" class="nav-link <?= $halaman == 'pengaturan' ? 'active' : '' ?>">
        <i class="nav-icon fas fa-cogs"></i>
        <p>Pengaturan Akun</p>
      </a>
    </li>
    <li class="nav-item">
      <a href="../auth/logout.php" class="nav-link">
        <i class="nav-icon fas fa-sign-out-alt"></i>
        <p>
          Logout
        </p>
      </a>

    <?php
}
?>