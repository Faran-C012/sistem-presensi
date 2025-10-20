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
      <i class="nav-icon fas fa-user"></i>
      <p>
        Siswa
      </p>
    </a>
  </li>
  <li class="nav-item">
    <a href="../data_kelas_admin" class="nav-link <?php if ($halaman == 'data_kelas_admin') {
                                                        echo 'active';
                                                      } ?>">
      <i class="nav-icon fas fa-users"></i>
      <p>
        Kelas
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
  </li>
  <li class="nav-item">
    <a href="../data_laporan_admin" class="nav-link <?php if ($halaman == 'laporan_absensi') {
                                                      echo 'active';
                                                    } ?>">
      <i class="nav-icon fas fa-users"></i>
      <p>
        laporan
      </p>
    </a>
  </li>

<?php
} else if ($_SESSION['peran'] == 1) {
?>
  <li class="nav-item">
    <a href="../dashboard_dosen" class="nav-link <?php if ($halaman == 'dashboard_dosen') {
                                                    echo 'active';
                                                  } ?>">
      <i class="nav-icon fas fa-house-user  "></i>
      <p>
        Home
      </p>
    </a>
  </li>

  <li class="nav-item">
    <a href="../kelas_matakuliah_guru/" class="nav-link <?php if ($halaman == 'kelas_matakuliah_guru') {
                                                            echo 'active';
                                                          } ?>">
      <i class="nav-icon fas fa-book"></i>
      <p>
        Kelas Mata Pelajaran
      </p>
    </a>
  </li>
  <li class="nav-item">
    <a href="../presensi" class="nav-link <?php if ($halaman == 'presensi') {
                                                            echo 'active';
                                                          } ?>">
      <i class="nav-icon fas fa-book"></i>
      <p>
        Presensi
      </p>
    </a>
  </li>

<?php
} else {
?>
  <li class="nav-item">
    <a href="../dashboard_mahasiswa" class="nav-link <?php if ($halaman == 'dashboard_mahasiswa') {
                                                        echo 'active';
                                                      } ?>">
      <i class="nav-icon fas fa-house-user  "></i>
      <p>
        Home
      </p>
    </a>
  </li>

  <li class="nav-item">
    <a href="../mahasiswa_presensi/" class="nav-link <?php if ($halaman == 'mahasiswa_presensi') {
                                                        echo 'active';
                                                      } ?>">
      <i class="nav-icon fas fa-book"></i>
      <p>
        Presensi
      </p>
    </a>
  </li>
                                                      
<?php
}
?>