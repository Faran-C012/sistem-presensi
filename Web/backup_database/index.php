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

// Handle backup request
if (isset($_POST['backup'])) {
  $result = backupDatabase($conn);
  if ($result['success']) {
    $message = $result['message'];
    $message_type = 'success';
  } else {
    $message = $result['message'];
    $message_type = 'error';
  }
}

// Handle restore request
if (isset($_POST['restore']) && isset($_FILES['backup_file'])) {
  $result = restoreDatabase($conn, $_FILES['backup_file']);
  if ($result['success']) {
    $message = $result['message'];
    $message_type = 'success';
  } else {
    $message = $result['message'];
    $message_type = 'error';
  }
}

function backupDatabase($conn)
{
  try {
    // Get all tables
    $tables = array();
    $result = $conn->query("SHOW TABLES");
    while ($row = $result->fetch_row()) {
      $tables[] = $row[0];
    }

    $sqlScript = "";
    $sqlScript .= "-- Database Backup\n";
    $sqlScript .= "-- Generated: " . date('Y-m-d H:i:s') . "\n";
    $sqlScript .= "-- Host: " . $conn->host_info . "\n";
    $sqlScript .= "-- Database: school_attendance\n\n";

    // Disable foreign key checks
    $sqlScript .= "SET FOREIGN_KEY_CHECKS=0;\n\n";

    foreach ($tables as $table) {
      // Drop table if exists
      $sqlScript .= "DROP TABLE IF EXISTS `$table`;\n";

      // Create table script
      $query = "SHOW CREATE TABLE `$table`";
      $result = $conn->query($query);
      $row = $result->fetch_row();
      $sqlScript .= "\n" . $row[1] . ";\n\n";

      // Data insert script
      $query = "SELECT * FROM `$table`";
      $result = $conn->query($query);
      $columnCount = $result->field_count;

      while ($row = $result->fetch_row()) {
        $sqlScript .= "INSERT INTO `$table` VALUES(";
        for ($j = 0; $j < $columnCount; $j++) {
          $row[$j] = $row[$j];

          if (isset($row[$j])) {
            $sqlScript .= "'" . $conn->real_escape_string($row[$j]) . "'";
          } else {
            $sqlScript .= "NULL";
          }
          if ($j < ($columnCount - 1)) {
            $sqlScript .= ", ";
          }
        }
        $sqlScript .= ");\n";
      }
      $sqlScript .= "\n";
    }

    // Enable foreign key checks
    $sqlScript .= "SET FOREIGN_KEY_CHECKS=1;\n";

    // Save to file
    $backup_file_name = 'backup_school_attendance_' . date('Y-m-d_H-i-s') . '.sql';
    $backup_path = '../backups/' . $backup_file_name;

    // Create backups directory if not exists
    if (!file_exists('../backups')) {
      mkdir('../backups', 0777, true);
    }

    file_put_contents($backup_path, $sqlScript);

    return [
      'success' => true,
      'message' => "Backup berhasil dibuat: " . $backup_file_name,
      'file_path' => $backup_path,
      'file_name' => $backup_file_name
    ];

  } catch (Exception $e) {
    return [
      'success' => false,
      'message' => 'Error creating backup: ' . $e->getMessage()
    ];
  }
}

function restoreDatabase($conn, $backup_file)
{
  try {
    // Check file type
    $file_type = pathinfo($backup_file['name'], PATHINFO_EXTENSION);
    if ($file_type !== 'sql') {
      return ['success' => false, 'message' => 'Hanya file SQL yang diizinkan'];
    }

    // Read SQL file
    $sql_content = file_get_contents($backup_file['tmp_name']);
    if (!$sql_content) {
      return ['success' => false, 'message' => 'Gagal membaca file backup'];
    }

    // Disable foreign key checks
    $conn->query("SET FOREIGN_KEY_CHECKS=0");

    // Split SQL content into individual queries
    $queries = explode(";\n", $sql_content);
    $success_count = 0;
    $error_count = 0;

    foreach ($queries as $query) {
      $query = trim($query);
      if (!empty($query) && substr($query, 0, 2) != '--') {
        if ($conn->query($query)) {
          $success_count++;
        } else {
          $error_count++;
          error_log("Restore Error: " . $conn->error . " in query: " . $query);
        }
      }
    }

    // Enable foreign key checks
    $conn->query("SET FOREIGN_KEY_CHECKS=1");

    if ($error_count > 0) {
      return [
        'success' => false,
        'message' => "Restore selesai dengan $error_count error. $success_count queries berhasil."
      ];
    }

    return [
      'success' => true,
      'message' => "Restore berhasil! $success_count queries dieksekusi."
    ];

  } catch (Exception $e) {
    return [
      'success' => false,
      'message' => 'Error during restore: ' . $e->getMessage()
    ];
  }
}

// Get list of existing backups
$backup_files = [];
if (file_exists('../backups')) {
  $files = scandir('../backups', SCANDIR_SORT_DESCENDING);
  foreach ($files as $file) {
    if (pathinfo($file, PATHINFO_EXTENSION) === 'sql') {
      $file_path = '../backups/' . $file;
      $backup_files[] = [
        'name' => $file,
        'path' => $file_path,
        'size' => filesize($file_path),
        'modified' => filemtime($file_path)
      ];
    }
  }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin | Backup Database</title>
  <?php include '../style.php'; ?>
  <style>
    .backup-card {
      border-left: 4px solid #007bff;
    }

    .restore-card {
      border-left: 4px solid #28a745;
    }

    .backup-file-list {
      max-height: 400px;
      overflow-y: auto;
    }

    .file-item {
      border: 1px solid #dee2e6;
      border-radius: 5px;
      padding: 10px;
      margin-bottom: 10px;
      transition: background-color 0.3s;
    }

    .file-item:hover {
      background-color: #f8f9fa;
    }
  </style>
</head>

<body class="hold-transition sidebar-mini">
  <div class="wrapper">
    <?php
    $halaman = 'backup_database';
    include '../navbar.php';
    ?>

    <div class="content-wrapper">
      <div class="content-header">
        <div class="container-fluid">
          <div class="row mb-2">
            <div class="col-sm-6">
              <h1 class="m-0">Backup & Restore Database</h1>
            </div>
            <div class="col-sm-6">
              <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="index.php">Dashboard</a></li>
                <li class="breadcrumb-item active">Backup Database</li>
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
            <!-- Backup Section -->
            <div class="col-md-6">
              <div class="card backup-card">
                <div class="card-header">
                  <h3 class="card-title">
                    <i class="fas fa-database mr-2"></i>
                    Backup Database
                  </h3>
                </div>
                <div class="card-body">
                  <p>Buat backup seluruh database sistem. File backup akan disimpan dalam format SQL.</p>

                  <form method="POST">
                    <div class="alert alert-info">
                      <i class="fas fa-info-circle"></i>
                      <strong>Informasi:</strong> Backup akan mencakup semua tabel:
                      users, students, teachers, classes, attendance, attendance_status, face_encodings
                    </div>

                    <button type="submit" name="backup" class="btn btn-primary btn-lg btn-block">
                      <i class="fas fa-download mr-2"></i> Buat Backup Sekarang
                    </button>
                  </form>
                </div>
              </div>

              <!-- Existing Backups -->
              <div class="card mt-4">
                <div class="card-header">
                  <h3 class="card-title">
                    <i class="fas fa-history mr-2"></i>
                    Backup Tersedia
                  </h3>
                </div>
                <div class="card-body backup-file-list">
                  <?php if (!empty($backup_files)): ?>
                    <?php foreach ($backup_files as $backup): ?>
                      <div class="file-item">
                        <div class="d-flex justify-content-between align-items-center">
                          <div>
                            <strong><?= $backup['name'] ?></strong><br>
                            <small class="text-muted">
                              Size: <?= round($backup['size'] / 1024, 2) ?> KB |
                              Modified: <?= date('d/m/Y H:i', $backup['modified']) ?>
                            </small>
                          </div>
                          <div>
                            <a href="<?= $backup['path'] ?>" download class="btn btn-sm btn-success">
                              <i class="fas fa-download"></i>
                            </a>
                            <button onclick="deleteBackup('<?= $backup['name'] ?>')" class="btn btn-sm btn-danger">
                              <i class="fas fa-trash"></i>
                            </button>
                          </div>
                        </div>
                      </div>
                    <?php endforeach; ?>
                  <?php else: ?>
                    <div class="text-center text-muted py-4">
                      <i class="fas fa-folder-open fa-3x mb-3"></i><br>
                      Belum ada backup yang tersedia
                    </div>
                  <?php endif; ?>
                </div>
              </div>
            </div>

            <!-- Restore Section -->
            <div class="col-md-6">
              <div class="card restore-card">
                <div class="card-header">
                  <h3 class="card-title">
                    <i class="fas fa-upload mr-2"></i>
                    Restore Database
                  </h3>
                </div>
                <div class="card-body">
                  <div class="alert alert-warning">
                    <i class="fas fa-exclamation-triangle"></i>
                    <strong>Peringatan:</strong> Restore akan mengganti semua data yang ada dengan data dari file
                    backup.
                    Pastikan Anda sudah membuat backup terbaru sebelum melakukan restore.
                  </div>

                  <form method="POST" enctype="multipart/form-data">
                    <div class="form-group">
                      <label for="backup_file">Pilih File Backup (.sql)</label>
                      <input type="file" name="backup_file" id="backup_file" accept=".sql" class="form-control-file"
                        required>
                      <small class="form-text text-muted">
                        Hanya file SQL yang dihasilkan oleh sistem ini
                      </small>
                    </div>

                    <div class="form-group form-check">
                      <input type="checkbox" name="confirm_restore" id="confirm_restore" class="form-check-input"
                        required>
                      <label class="form-check-label" for="confirm_restore">
                        Saya memahami bahwa semua data saat ini akan diganti
                      </label>
                    </div>

                    <button type="submit" name="restore" class="btn btn-warning btn-lg btn-block"
                      onclick="return confirmRestore()">
                      <i class="fas fa-upload mr-2"></i> Restore Database
                    </button>
                  </form>
                </div>
              </div>

              <!-- Database Information -->
              <div class="card mt-4">
                <div class="card-header">
                  <h3 class="card-title">
                    <i class="fas fa-info-circle mr-2"></i>
                    Informasi Database
                  </h3>
                </div>
                <div class="card-body">
                  <?php
                  // Get database info
                  $result = $conn->query("SELECT TABLE_NAME, TABLE_ROWS, DATA_LENGTH 
                                         FROM information_schema.TABLES 
                                         WHERE TABLE_SCHEMA = 'school_attendance'");
                  $total_size = 0;
                  $total_rows = 0;
                  ?>
                  <div class="table-responsive">
                    <table class="table table-sm">
                      <thead>
                        <tr>
                          <th>Tabel</th>
                          <th>Jumlah Data</th>
                          <th>Size</th>
                        </tr>
                      </thead>
                      <tbody>
                        <?php while ($table = $result->fetch_assoc()):
                          $total_size += $table['DATA_LENGTH'];
                          $total_rows += $table['TABLE_ROWS'];
                          ?>
                          <tr>
                            <td><?= $table['TABLE_NAME'] ?></td>
                            <td><?= number_format($table['TABLE_ROWS']) ?></td>
                            <td><?= round($table['DATA_LENGTH'] / 1024, 2) ?> KB</td>
                          </tr>
                        <?php endwhile; ?>
                        <tr class="table-secondary">
                          <td><strong>Total</strong></td>
                          <td><strong><?= number_format($total_rows) ?></strong></td>
                          <td><strong><?= round($total_size / 1024 / 1024, 2) ?> MB</strong></td>
                        </tr>
                      </tbody>
                    </table>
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
    function confirmRestore() {
      return confirm('APAKAH ANDA YAKIN?\n\nSemua data saat ini akan diganti dengan data dari file backup. Tindakan ini tidak dapat dibatalkan!');
    }

    function deleteBackup(filename) {
      if (confirm('Hapus backup ' + filename + '?')) {
        window.location.href = 'delete_backup.php?file=' + encodeURIComponent(filename);
      }
    }

    // Enable/disable restore button based on checkbox
    document.getElementById('confirm_restore').addEventListener('change', function () {
      document.querySelector('button[name="restore"]').disabled = !this.checked;
    });

    // Initialize - disable restore button
    document.querySelector('button[name="restore"]').disabled = true;
  </script>
</body>

</html>