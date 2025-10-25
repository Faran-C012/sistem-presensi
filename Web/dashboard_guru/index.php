<?php
session_start();
require_once "../db/config.php";

$halaman = 'dashboard_guru';
if ($_SESSION['peran'] != '1') {
  session_destroy();
  header("location: ../auth");
  exit;
}

$teacher_id = $_SESSION['teacher_id'] ?? null;

// Ambil statistik
$today = date('Y-m-d');
$stats = [
  'total_classes' => 0,
  'total_students' => 0,
  'present_today' => 0,
  'absent_today' => 0
];

if ($teacher_id) {
  // Total kelas yang diajar
  $stmt = $conn->prepare("SELECT COUNT(*) as total FROM classes WHERE teacher_id = ?");
  $stmt->bind_param("i", $teacher_id);
  $stmt->execute();
  $result = $stmt->get_result();
  $stats['total_classes'] = $result->fetch_assoc()['total'];

  // Total siswa di semua kelas yang diajar
  $stmt = $conn->prepare("SELECT COUNT(*) as total FROM students s JOIN classes c ON s.class_id = c.id WHERE c.teacher_id = ?");
  $stmt->bind_param("i", $teacher_id);
  $stmt->execute();
  $result = $stmt->get_result();
  $stats['total_students'] = $result->fetch_assoc()['total'];

  // Siswa hadir hari ini
  $stmt = $conn->prepare("SELECT COUNT(DISTINCT s.id) as total 
                           FROM students s 
                           JOIN classes c ON s.class_id = c.id 
                           JOIN attendance_status a ON s.id = a.student_id 
                           WHERE c.teacher_id = ? AND a.date = ? AND a.status = 'hadir'");
  $stmt->bind_param("is", $teacher_id, $today);
  $stmt->execute();
  $result = $stmt->get_result();
  $stats['present_today'] = $result->fetch_assoc()['total'];

  $stats['absent_today'] = $stats['total_students'] - $stats['present_today'];
}
?>
<!DOCTYPE html>
<html lang="en" class="dark mode">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Guru | Dashboard</title>
  <?php include '../style.php'; ?>
</head>

<body class="hold-transition sidebar-mini">
  <div class="wrapper">
    <?php include '../navbar.php'; ?>

    <div class="content-wrapper">
      <div class="content-header">
        <div class="container-fluid">
          <div class="row mb-2">
            <div class="col-sm-6">
              <h1 class="m-0">Dashboard Guru</h1>
            </div>
          </div>
        </div>
      </div>

      <div class="content">
        <div class="container-fluid">
          <!-- Statistik -->
          <div class="row">
            <div class="col-lg-3 col-6">
              <div class="small-box bg-info">
                <div class="inner">
                  <h3><?= $stats['total_classes'] ?></h3>
                  <p>Total Kelas</p>
                </div>
                <div class="icon">
                  <i class="fas fa-chalkboard-teacher"></i>
                </div>
                <a href="absensi_guru.php" class="small-box-footer">Lihat Detail <i
                    class="fas fa-arrow-circle-right"></i></a>
              </div>
            </div>
            <div class="col-lg-3 col-6">
              <div class="small-box bg-success">
                <div class="inner">
                  <h3><?= $stats['total_students'] ?></h3>
                  <p>Total Siswa</p>
                </div>
                <div class="icon">
                  <i class="fas fa-users"></i>
                </div>
                <a href="absensi_guru.php" class="small-box-footer">Lihat Detail <i
                    class="fas fa-arrow-circle-right"></i></a>
              </div>
            </div>
            <div class="col-lg-3 col-6">
              <div class="small-box bg-warning">
                <div class="inner">
                  <h3><?= $stats['present_today'] ?></h3>
                  <p>Hadir Hari Ini</p>
                </div>
                <div class="icon">
                  <i class="fas fa-user-check"></i>
                </div>
                <a href="absensi_guru.php" class="small-box-footer">Lihat Detail <i
                    class="fas fa-arrow-circle-right"></i></a>
              </div>
            </div>
            <div class="col-lg-3 col-6">
              <div class="small-box bg-danger">
                <div class="inner">
                  <h3><?= $stats['absent_today'] ?></h3>
                  <p>Alpha Hari Ini</p>
                </div>
                <div class="icon">
                  <i class="fas fa-user-times"></i>
                </div>
                <a href="absensi_guru.php" class="small-box-footer">Lihat Detail <i
                    class="fas fa-arrow-circle-right"></i></a>
              </div>
            </div>
          </div>

          <!-- Riwayat Absensi Terbaru -->
          <div class="row">
            <div class="col-12">
              <div class="card">
                <div class="card-header">
                  <h3 class="card-title">Riwayat Absensi Hari Ini</h3>
                </div>
                <div class="card-body">
                  <div class="table-responsive">
                    <table class="table table-bordered table-striped">
                      <thead>
                        <tr>
                          <th>Kelas</th>
                          <th>Siswa</th>
                          <th>Status</th>
                          <th>Waktu</th>
                        </tr>
                      </thead>
                      <tbody>
                        <?php
                        if ($teacher_id) {
                          $stmt = $conn->prepare("
                                SELECT c.name as class_name, s.name as student_name, a.status, a.created_at
                                FROM attendance_status a
                                JOIN students s ON a.student_id = s.id
                                JOIN classes c ON s.class_id = c.id
                                WHERE c.teacher_id = ? AND a.date = ?
                                ORDER BY a.created_at DESC
                                LIMIT 10
                            ");
                          $stmt->bind_param("is", $teacher_id, $today);
                          $stmt->execute();
                          $result = $stmt->get_result();

                          while ($row = $result->fetch_assoc()) {
                            $badge_color = [
                              'hadir' => 'success',
                              'sakit' => 'info',
                              'izin' => 'warning',
                              'alpha' => 'danger'
                            ][$row['status']];

                            echo "
                                <tr>
                                  <td>{$row['class_name']}</td>
                                  <td>{$row['student_name']}</td>
                                  <td><span class='badge bg-{$badge_color}'>" . ucfirst($row['status']) . "</span></td>
                                  <td>" . date('H:i', strtotime($row['created_at'])) . "</td>
                                </tr>";
                          }
                        }
                        ?>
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
</body>

</html>