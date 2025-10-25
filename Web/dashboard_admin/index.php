<?php
session_start();
require_once "../db/config.php";

if ($_SESSION['peran'] != '0') {
  session_destroy();
  header("location: ../auth");
  exit;
}

// Ambil statistik untuk dashboard
$stats = [];

// Total Siswa
$result = $conn->query("SELECT COUNT(*) as total FROM students");
$stats['total_students'] = $result->fetch_assoc()['total'];

// Total Guru
$result = $conn->query("SELECT COUNT(*) as total FROM teachers");
$stats['total_teachers'] = $result->fetch_assoc()['total'];

// Total Kelas
$result = $conn->query("SELECT COUNT(*) as total FROM classes");
$stats['total_classes'] = $result->fetch_assoc()['total'];

// Total Absensi Hari Ini
$today = date('Y-m-d');
$result = $conn->query("SELECT COUNT(*) as total FROM attendance_status WHERE date = '$today' AND status = 'hadir'");
$stats['attendance_today'] = $result->fetch_assoc()['total'];

// Persentase Kehadiran Hari Ini
$result = $conn->query("SELECT COUNT(*) as total FROM students");
$total_students = $result->fetch_assoc()['total'];
$stats['attendance_percentage'] = $total_students > 0 ? round(($stats['attendance_today'] / $total_students) * 100, 1) : 0;

// Data untuk chart (7 hari terakhir)
$attendance_chart = [];
for ($i = 6; $i >= 0; $i--) {
  $date = date('Y-m-d', strtotime("-$i days"));
  $day_name = date('D', strtotime($date));

  $result = $conn->query("
        SELECT COUNT(*) as total 
        FROM attendance_status 
        WHERE date = '$date' AND status = 'hadir'
    ");
  $present = $result->fetch_assoc()['total'];

  $result = $conn->query("
        SELECT COUNT(DISTINCT student_id) as total 
        FROM attendance_status 
        WHERE date = '$date' AND status != 'hadir'
    ");
  $absent = $result->fetch_assoc()['total'];

  $attendance_chart[] = [
    'date' => $date,
    'day' => $day_name,
    'present' => $present,
    'absent' => $absent
  ];
}

// Riwayat Absensi Terbaru
$recent_attendance = [];
$result = $conn->query("
    SELECT a.*, s.name as student_name, c.name as class_name, a.status
    FROM attendance_status a
    JOIN students s ON a.student_id = s.id
    JOIN classes c ON s.class_id = c.id
    ORDER BY a.created_at DESC
    LIMIT 10
");
if ($result) {
  $recent_attendance = $result->fetch_all(MYSQLI_ASSOC);
}

// Kelas dengan kehadiran terendah
$low_attendance_classes = [];
$result = $conn->query("
    SELECT 
        c.name as class_name,
        COUNT(s.id) as total_students,
        COUNT(CASE WHEN a.status = 'hadir' AND a.date = '$today' THEN 1 END) as present_today,
        ROUND((COUNT(CASE WHEN a.status = 'hadir' AND a.date = '$today' THEN 1 END) / COUNT(s.id)) * 100, 1) as percentage
    FROM classes c
    LEFT JOIN students s ON c.id = s.class_id
    LEFT JOIN attendance_status a ON s.id = a.student_id AND a.date = '$today'
    GROUP BY c.id, c.name
    HAVING total_students > 0
    ORDER BY percentage ASC
    LIMIT 5
");
if ($result) {
  $low_attendance_classes = $result->fetch_all(MYSQLI_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin | Dashboard</title>
  <?php include '../style.php'; ?>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <style>
    .info-box {
      cursor: pointer;
      transition: transform 0.2s;
    }

    .info-box:hover {
      transform: translateY(-5px);
    }

    .attendance-badge {
      font-size: 0.8em;
    }

    .progress {
      height: 10px;
    }
  </style>
</head>

<body class="hold-transition sidebar-mini">
  <div class="wrapper">
    <?php
    $halaman = 'dashboard_admin';
    include '../navbar.php';
    ?>

    <div class="content-wrapper">
      <div class="content-header">
        <div class="container-fluid">
          <div class="row mb-2">
            <div class="col-sm-6">
              <h1 class="m-0">Dashboard Admin</h1>
            </div>
            <div class="col-sm-6">
              <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item active">Dashboard</li>
              </ol>
            </div>
          </div>
        </div>
      </div>

      <div class="content">
        <div class="container-fluid">
          <!-- Statistik Utama -->
          <div class="row">
            <div class="col-lg-3 col-6">
              <div class="small-box bg-info">
                <div class="inner">
                  <h3><?= number_format($stats['total_students']) ?></h3>
                  <p>Total Siswa</p>
                </div>
                <div class="icon">
                  <i class="fas fa-users"></i>
                </div>
                <a href="master_data.php?tab=siswa" class="small-box-footer">Lihat Detail <i
                    class="fas fa-arrow-circle-right"></i></a>
              </div>
            </div>
            <div class="col-lg-3 col-6">
              <div class="small-box bg-success">
                <div class="inner">
                  <h3><?= number_format($stats['total_teachers']) ?></h3>
                  <p>Total Guru</p>
                </div>
                <div class="icon">
                  <i class="fas fa-chalkboard-teacher"></i>
                </div>
                <a href="master_data.php?tab=guru" class="small-box-footer">Lihat Detail <i
                    class="fas fa-arrow-circle-right"></i></a>
              </div>
            </div>
            <div class="col-lg-3 col-6">
              <div class="small-box bg-warning">
                <div class="inner">
                  <h3><?= number_format($stats['total_classes']) ?></h3>
                  <p>Total Kelas</p>
                </div>
                <div class="icon">
                  <i class="fas fa-school"></i>
                </div>
                <a href="master_data.php?tab=kelas" class="small-box-footer">Lihat Detail <i
                    class="fas fa-arrow-circle-right"></i></a>
              </div>
            </div>
            <div class="col-lg-3 col-6">
              <div class="small-box bg-danger">
                <div class="inner">
                  <h3><?= number_format($stats['attendance_today']) ?></h3>
                  <p>Hadir Hari Ini</p>
                </div>
                <div class="icon">
                  <i class="fas fa-user-check"></i>
                </div>
                <a href="laporan_admin.php" class="small-box-footer">Lihat Detail <i
                    class="fas fa-arrow-circle-right"></i></a>
              </div>
            </div>
          </div>

          <!-- Baris Kedua: Chart dan Informasi -->
          <div class="row">
            <!-- Chart Kehadiran -->
            <div class="col-md-8">
              <div class="card">
                <div class="card-header">
                  <h3 class="card-title">Statistik Kehadiran 7 Hari Terakhir</h3>
                </div>
                <div class="card-body">
                  <canvas id="attendanceChart" height="250"></canvas>
                </div>
              </div>
            </div>

            <!-- Informasi Cepat -->
            <div class="col-md-4">
              <!-- Persentase Kehadiran Hari Ini -->
              <div class="card">
                <div class="card-header">
                  <h3 class="card-title">Kehadiran Hari Ini</h3>
                </div>
                <div class="card-body">
                  <div class="text-center">
                    <h2
                      class="display-4 text-<?= $stats['attendance_percentage'] >= 80 ? 'success' : ($stats['attendance_percentage'] >= 60 ? 'warning' : 'danger') ?>">
                      <?= $stats['attendance_percentage'] ?>%
                    </h2>
                    <p class="text-muted"><?= $stats['attendance_today'] ?> dari <?= $stats['total_students'] ?> siswa
                    </p>
                  </div>
                  <div class="progress mt-3">
                    <div
                      class="progress-bar bg-<?= $stats['attendance_percentage'] >= 80 ? 'success' : ($stats['attendance_percentage'] >= 60 ? 'warning' : 'danger') ?>"
                      role="progressbar" style="width: <?= $stats['attendance_percentage'] ?>%"
                      aria-valuenow="<?= $stats['attendance_percentage'] ?>" aria-valuemin="0" aria-valuemax="100">
                    </div>
                  </div>
                </div>
              </div>

              <!-- Kelas dengan Kehadiran Terendah -->
              <div class="card mt-3">
                <div class="card-header">
                  <h3 class="card-title">Kelas Perlu Perhatian</h3>
                </div>
                <div class="card-body p-0">
                  <ul class="list-group list-group-flush">
                    <?php if (!empty($low_attendance_classes)): ?>
                      <?php foreach ($low_attendance_classes as $class): ?>
                        <li class="list-group-item">
                          <div class="d-flex justify-content-between align-items-center">
                            <span class="font-weight-bold"><?= $class['class_name'] ?></span>
                            <span
                              class="badge badge-<?= $class['percentage'] >= 80 ? 'success' : ($class['percentage'] >= 60 ? 'warning' : 'danger') ?>">
                              <?= $class['percentage'] ?>%
                            </span>
                          </div>
                          <small class="text-muted">
                            <?= $class['present_today'] ?> dari <?= $class['total_students'] ?> siswa
                          </small>
                        </li>
                      <?php endforeach; ?>
                    <?php else: ?>
                      <li class="list-group-item text-center text-muted">
                        Tidak ada data
                      </li>
                    <?php endif; ?>
                  </ul>
                </div>
              </div>
            </div>
          </div>

          <!-- Baris Ketiga: Tabel dan Informasi -->
          <div class="row">
            <!-- Riwayat Absensi Terbaru -->
            <div class="col-md-8">
              <div class="card">
                <div class="card-header">
                  <h3 class="card-title">Riwayat Absensi Terbaru</h3>
                  <div class="card-tools">
                    <a href="laporan_admin.php" class="btn btn-sm btn-primary">
                      Lihat Semua
                    </a>
                  </div>
                </div>
                <div class="card-body">
                  <div class="table-responsive">
                    <table class="table table-bordered table-striped">
                      <thead>
                        <tr>
                          <th>Tanggal</th>
                          <th>Siswa</th>
                          <th>Kelas</th>
                          <th>Status</th>
                          <th>Waktu</th>
                        </tr>
                      </thead>
                      <tbody>
                        <?php if (!empty($recent_attendance)): ?>
                          <?php foreach ($recent_attendance as $attendance):
                            $badge_color = [
                              'hadir' => 'success',
                              'sakit' => 'info',
                              'izin' => 'warning',
                              'alpha' => 'danger'
                            ][$attendance['status']];
                            ?>
                            <tr>
                              <td><?= date('d/m/Y', strtotime($attendance['date'])) ?></td>
                              <td><?= $attendance['student_name'] ?></td>
                              <td><?= $attendance['class_name'] ?></td>
                              <td>
                                <span class="badge bg-<?= $badge_color ?> attendance-badge">
                                  <?= ucfirst($attendance['status']) ?>
                                </span>
                              </td>
                              <td><?= date('H:i', strtotime($attendance['created_at'])) ?></td>
                            </tr>
                          <?php endforeach; ?>
                        <?php else: ?>
                          <tr>
                            <td colspan="5" class="text-center text-muted">
                              Tidak ada data absensi
                            </td>
                          </tr>
                        <?php endif; ?>
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>
            </div>

            <!-- Quick Actions -->
            <div class="col-md-4">
              <div class="card">
                <div class="card-header">
                  <h3 class="card-title">Quick Actions</h3>
                </div>
                <div class="card-body p-0">
                  <div class="list-group list-group-flush">
                    <a href="master_data.php?tab=siswa" class="list-group-item list-group-item-action">
                      <i class="fas fa-user-plus mr-2 text-success"></i>
                      Tambah Siswa Baru
                    </a>
                    <a href="master_data.php?tab=guru" class="list-group-item list-group-item-action">
                      <i class="fas fa-chalkboard-teacher mr-2 text-info"></i>
                      Kelola Data Guru
                    </a>
                    <a href="master_data.php?tab=kelas" class="list-group-item list-group-item-action">
                      <i class="fas fa-school mr-2 text-warning"></i>
                      Atur Kelas
                    </a>
                    <a href="laporan_admin.php" class="list-group-item list-group-item-action">
                      <i class="fas fa-chart-bar mr-2 text-primary"></i>
                      Lihat Laporan
                    </a>
                    <a href="../api/backup.php" class="list-group-item list-group-item-action">
                      <i class="fas fa-download mr-2 text-secondary"></i>
                      Backup Database
                    </a>
                  </div>
                </div>
              </div>

              <!-- System Info -->
              <div class="card mt-3">
                <div class="card-header">
                  <h3 class="card-title">Informasi Sistem</h3>
                </div>
                <div class="card-body">
                  <div class="row">
                    <div class="col-6">
                      <small class="text-muted">Server Time</small><br>
                      <strong><?= date('d/m/Y H:i:s') ?></strong>
                    </div>
                    <div class="col-6">
                      <small class="text-muted">PHP Version</small><br>
                      <strong><?= phpversion() ?></strong>
                    </div>
                  </div>
                  <hr>
                  <div class="row">
                    <div class="col-12">
                      <small class="text-muted">Last Login</small><br>
                      <strong><?= $_SESSION['nama'] ?? 'Admin' ?></strong><br>
                      <small class="text-muted"><?= date('d/m/Y H:i') ?></small>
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
    // Chart Kehadiran
    const ctx = document.getElementById('attendanceChart').getContext('2d');
    const attendanceChart = new Chart(ctx, {
      type: 'bar',
      data: {
        labels: [<?= implode(',', array_map(function ($item) {
          return "'" . $item['day'] . "'";
        }, $attendance_chart)) ?>],
        datasets: [
          {
            label: 'Hadir',
            data: [<?= implode(',', array_column($attendance_chart, 'present')) ?>],
            backgroundColor: 'rgba(40, 167, 69, 0.8)',
            borderColor: 'rgba(40, 167, 69, 1)',
            borderWidth: 1
          },
          {
            label: 'Tidak Hadir',
            data: [<?= implode(',', array_column($attendance_chart, 'absent')) ?>],
            backgroundColor: 'rgba(220, 53, 69, 0.8)',
            borderColor: 'rgba(220, 53, 69, 1)',
            borderWidth: 1
          }
        ]
      },
      options: {
        responsive: true,
        scales: {
          y: {
            beginAtZero: true,
            title: {
              display: true,
              text: 'Jumlah Siswa'
            }
          },
          x: {
            title: {
              display: true,
              text: 'Hari'
            }
          }
        },
        plugins: {
          legend: {
            position: 'top',
          },
          title: {
            display: true,
            text: 'Trend Kehadiran 7 Hari Terakhir'
          }
        }
      }
    });

    // Auto refresh setiap 30 detik untuk update real-time
    setTimeout(() => {
      window.location.reload();
    }, 30000);

    // Animasi untuk info boxes
    document.querySelectorAll('.small-box').forEach(box => {
      box.addEventListener('mouseenter', function () {
        this.style.transform = 'scale(1.05)';
      });
      box.addEventListener('mouseleave', function () {
        this.style.transform = 'scale(1)';
      });
    });
  </script>
</body>

</html>