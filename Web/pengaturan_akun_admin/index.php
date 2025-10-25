<?php
session_start();
require_once "../db/config.php";

if ($_SESSION['peran'] != '0') {
  session_destroy();
  header("location: ../auth");
  exit;
}

$message = '';
$message_type = '';

// Handle change password
if (isset($_POST['change_password'])) {
  $current_password = sha1($_POST['current_password']);
  $new_password = sha1($_POST['new_password']);
  $confirm_password = sha1($_POST['confirm_password']);
  $user_id = $_SESSION['id_pengguna'];

  // Validate
  if ($new_password !== $confirm_password) {
    $message = 'Password baru dan konfirmasi password tidak sama';
    $message_type = 'error';
  } else {
    // Verify current password
    $stmt = $conn->prepare("SELECT id FROM users WHERE id = ? AND password = ?");
    $stmt->bind_param("is", $user_id, $current_password);
    $stmt->execute();

    if ($stmt->get_result()->num_rows > 0) {
      // Update password
      $stmt = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
      $stmt->bind_param("si", $new_password, $user_id);

      if ($stmt->execute()) {
        $message = 'Password berhasil diubah';
        $message_type = 'success';
      } else {
        $message = 'Gagal mengubah password';
        $message_type = 'error';
      }
    } else {
      $message = 'Password lama salah';
      $message_type = 'error';
    }
  }
}

// Handle update profile
if (isset($_POST['update_profile'])) {
  $nama = $_POST['nama'];
  $email = $_POST['email'];
  $user_id = $_SESSION['id_pengguna'];

  $stmt = $conn->prepare("UPDATE users SET nama = ?, email = ? WHERE id = ?");
  $stmt->bind_param("ssi", $nama, $email, $user_id);

  if ($stmt->execute()) {
    $_SESSION['nama'] = $nama;
    $message = 'Profil berhasil diperbarui';
    $message_type = 'success';
  } else {
    $message = 'Gagal memperbarui profil';
    $message_type = 'error';
  }
}

// Get current user data
$user_data = [];
$stmt = $conn->prepare("SELECT username, nama, email, peran, created_at FROM users WHERE id = ?");
$stmt->bind_param("i", $_SESSION['id_pengguna']);
$stmt->execute();
$result = $stmt->get_result();
$user_data = $result->fetch_assoc();

// Get system statistics for admin
$stats = [];
$result = $conn->query("SELECT COUNT(*) as total FROM students");
$stats['total_students'] = $result->fetch_assoc()['total'];

$result = $conn->query("SELECT COUNT(*) as total FROM teachers");
$stats['total_teachers'] = $result->fetch_assoc()['total'];

$result = $conn->query("SELECT COUNT(*) as total FROM classes");
$stats['total_classes'] = $result->fetch_assoc()['total'];

$today = date('Y-m-d');
$result = $conn->query("SELECT COUNT(*) as total FROM attendance_status WHERE date = '$today' AND status = 'hadir'");
$stats['attendance_today'] = $result->fetch_assoc()['total'];
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin | Pengaturan Akun</title>
  <?php include '../style.php'; ?>
  <style>
    .profile-card {
      border-left: 4px solid #007bff;
    }

    .password-card {
      border-left: 4px solid #28a745;
    }

    .user-info-card {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      color: white;
    }

    .stats-card {
      border-left: 4px solid #ffc107;
    }
  </style>
</head>

<body class="hold-transition sidebar-mini">
  <div class="wrapper">
    <?php
    $halaman = 'pengaturan';
    include '../navbar.php';
    ?>

    <div class="content-wrapper">
      <div class="content-header">
        <div class="container-fluid">
          <div class="row mb-2">
            <div class="col-sm-6">
              <h1 class="m-0">Pengaturan Akun</h1>
            </div>
            <div class="col-sm-6">
              <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="index.php">Dashboard</a></li>
                <li class="breadcrumb-item active">Pengaturan Akun</li>
              </ol>
            </div>
          </div>
        </div>
      </div>

      <div class="content">
        <div class="container-fluid">
          <?php if ($message): ?>
            <div class="alert alert-<?= $message_type == 'success' ? 'success' : 'danger' ?>">
              <?= $message ?>
            </div>
          <?php endif; ?>

          <div class="row">
            <!-- User Info Card -->
            <div class="col-md-4">
              <div class="card user-info-card">
                <div class="card-body text-center">
                  <div class="mb-4">
                    <i class="fas fa-user-circle fa-5x"></i>
                  </div>
                  <h3><?= htmlspecialchars($user_data['nama']) ?></h3>
                  <p class="mb-1">
                    <i class="fas fa-user-tag mr-2"></i>
                    Administrator
                  </p>
                  <p class="mb-1">
                    <i class="fas fa-user mr-2"></i>
                    <?= htmlspecialchars($user_data['username']) ?>
                  </p>
                  <p class="mb-1">
                    <i class="fas fa-envelope mr-2"></i>
                    <?= htmlspecialchars($user_data['email'] ?? 'Tidak ada email') ?>
                  </p>
                  <p class="mb-0">
                    <i class="fas fa-calendar-alt mr-2"></i>
                    Bergabung: <?= date('d/m/Y', strtotime($user_data['created_at'])) ?>
                  </p>
                </div>
              </div>

              <!-- System Statistics -->
              <div class="card stats-card mt-4">
                <div class="card-header">
                  <h3 class="card-title">Statistik Sistem</h3>
                </div>
                <div class="card-body">
                  <div class="row text-center">
                    <div class="col-6 mb-3">
                      <div class="border rounded p-2">
                        <i class="fas fa-users fa-2x text-primary mb-2"></i>
                        <h6>Siswa</h6>
                        <h4><?= number_format($stats['total_students']) ?></h4>
                      </div>
                    </div>
                    <div class="col-6 mb-3">
                      <div class="border rounded p-2">
                        <i class="fas fa-chalkboard-teacher fa-2x text-info mb-2"></i>
                        <h6>Guru</h6>
                        <h4><?= number_format($stats['total_teachers']) ?></h4>
                      </div>
                    </div>
                    <div class="col-6">
                      <div class="border rounded p-2">
                        <i class="fas fa-school fa-2x text-warning mb-2"></i>
                        <h6>Kelas</h6>
                        <h4><?= number_format($stats['total_classes']) ?></h4>
                      </div>
                    </div>
                    <div class="col-6">
                      <div class="border rounded p-2">
                        <i class="fas fa-user-check fa-2x text-success mb-2"></i>
                        <h6>Hadir Hari Ini</h6>
                        <h4><?= number_format($stats['attendance_today']) ?></h4>
                      </div>
                    </div>
                  </div>
                </div>
              </div>

              <!-- Quick Actions -->
              <div class="card mt-4">
                <div class="card-header">
                  <h3 class="card-title">Aksi Cepat</h3>
                </div>
                <div class="card-body p-0">
                  <div class="list-group list-group-flush">
                    <a href="backup_database.php" class="list-group-item list-group-item-action">
                      <i class="fas fa-database mr-2 text-primary"></i>
                      Backup Database
                    </a>
                    <a href="../data_siswa_admin/" class="list-group-item list-group-item-action">
                      <i class="fas fa-user-graduate mr-2 text-info"></i>
                      Siswa
                    </a>
                    <a href="../data_guru_admin/" class="list-group-item list-group-item-action">
                      <i class="fas fa-chalkboard-teacher mr-2 text-info"></i>
                      Guru
                    </a>
                    <a href="../data_kelas_admin/" class="list-group-item list-group-item-action">
                      <i class="fas fa-school mr-2 text-info"></i>
                      Kelas
                    </a>
                    <a href="laporan_admin.php" class="list-group-item list-group-item-action">
                      <i class="fas fa-chart-bar mr-2 text-success"></i>
                      Lihat Laporan
                    </a>
                  </div>
                </div>
              </div>
            </div>

            <!-- Profile Settings -->
            <div class="col-md-8">
              <div class="card profile-card">
                <div class="card-header">
                  <h3 class="card-title">
                    <i class="fas fa-user-edit mr-2"></i>
                    Edit Profil
                  </h3>
                </div>
                <div class="card-body">
                  <form method="POST">
                    <div class="form-group">
                      <label for="username">Username</label>
                      <input type="text" class="form-control" id="username"
                        value="<?= htmlspecialchars($user_data['username']) ?>" readonly>
                      <small class="form-text text-muted">Username tidak dapat diubah</small>
                    </div>

                    <div class="form-group">
                      <label for="nama">Nama Lengkap</label>
                      <input type="text" class="form-control" id="nama" name="nama"
                        value="<?= htmlspecialchars($user_data['nama']) ?>" required>
                    </div>

                    <div class="form-group">
                      <label for="email">Email</label>
                      <input type="email" class="form-control" id="email" name="email"
                        value="<?= htmlspecialchars($user_data['email'] ?? '') ?>">
                    </div>

                    <div class="form-group">
                      <label for="peran">Role</label>
                      <input type="text" class="form-control" value="Administrator" readonly>
                    </div>

                    <button type="submit" name="update_profile" class="btn btn-primary">
                      <i class="fas fa-save mr-2"></i> Simpan Perubahan
                    </button>
                  </form>
                </div>
              </div>

              <!-- Change Password -->
              <div class="card password-card mt-4">
                <div class="card-header">
                  <h3 class="card-title">
                    <i class="fas fa-lock mr-2"></i>
                    Ubah Password
                  </h3>
                </div>
                <div class="card-body">
                  <form method="POST">
                    <div class="form-group">
                      <label for="current_password">Password Saat Ini</label>
                      <input type="password" class="form-control" id="current_password" name="current_password"
                        required>
                    </div>

                    <div class="form-group">
                      <label for="new_password">Password Baru</label>
                      <input type="password" class="form-control" id="new_password" name="new_password" required
                        minlength="6">
                      <small class="form-text text-muted">Minimal 6 karakter</small>
                    </div>

                    <div class="form-group">
                      <label for="confirm_password">Konfirmasi Password Baru</label>
                      <input type="password" class="form-control" id="confirm_password" name="confirm_password"
                        required>
                    </div>

                    <button type="submit" name="change_password" class="btn btn-success">
                      <i class="fas fa-key mr-2"></i> Ubah Password
                    </button>
                  </form>
                </div>
              </div>

              <!-- Security Info -->
              <div class="card mt-4">
                <div class="card-header">
                  <h3 class="card-title">
                    <i class="fas fa-shield-alt mr-2"></i>
                    Keamanan Akun
                  </h3>
                </div>
                <div class="card-body">
                  <div class="alert alert-info">
                    <h6><i class="fas fa-lightbulb mr-2"></i>Tips Keamanan:</h6>
                    <ul class="mb-0">
                      <li>Gunakan password yang kuat dan unik</li>
                      <li>Jangan bagikan password dengan siapapun</li>
                      <li>Selalu logout setelah menggunakan sistem</li>
                      <li>Lakukan backup database secara berkala</li>
                      <li>Periksa aktivitas mencurigakan pada sistem</li>
                    </ul>
                  </div>

                  <div class="row text-center">
                    <div class="col-4">
                      <div class="border rounded p-3">
                        <i class="fas fa-user-check fa-2x text-success mb-2"></i>
                        <h6>Status Akun</h6>
                        <span class="badge badge-success">Aktif</span>
                      </div>
                    </div>
                    <div class="col-4">
                      <div class="border rounded p-3">
                        <i class="fas fa-clock fa-2x text-warning mb-2"></i>
                        <h6>Login Saat Ini</h6>
                        <small><?= date('d/m/Y H:i') ?></small>
                      </div>
                    </div>
                    <div class="col-4">
                      <div class="border rounded p-3">
                        <i class="fas fa-network-wired fa-2x text-info mb-2"></i>
                        <h6>IP Address</h6>
                        <small><?= $_SERVER['REMOTE_ADDR'] ?></small>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <?php include '../footer.php'; ?>
  </div>
  <?php include '../scritp.php'; ?>

  <script>
    // Password confirmation validation
    document.getElementById('new_password').addEventListener('input', validatePassword);
    document.getElementById('confirm_password').addEventListener('input', validatePassword);

    function validatePassword() {
      const newPassword = document.getElementById('new_password');
      const confirmPassword = document.getElementById('confirm_password');
      const submitBtn = document.querySelector('button[name="change_password"]');

      if (newPassword.value !== confirmPassword.value) {
        confirmPassword.setCustomValidity('Password tidak sama');
        submitBtn.disabled = true;
      } else {
        confirmPassword.setCustomValidity('');
        submitBtn.disabled = false;
      }
    }

    // Initialize password validation
    validatePassword();
  </script>
</body>

</html>